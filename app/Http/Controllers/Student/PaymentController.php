<?php

namespace App\Http\Controllers\Student;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Services\RazorpayGateway;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $bookings = $request->user()->bookings()
            ->whereIn('mode', ['home', 'online'])
            ->where(function ($query): void {
                $query->whereHas('payment')
                    ->orWhere(function ($payable): void {
                        $payable->whereIn('status', ['scheduled', 'awaiting_payment'])
                            ->whereNotNull('starts_at')
                            ->where(fn ($future) => $future->where('starts_at', '>', now())->orWhere('schedule_ends_at', '>', now()))
                            ->where('quoted_fee', '>', 0);
                    });
            })
            ->with(['tutor.user', 'enquiry.subject', 'payment.refundRequest'])
            ->orderByDesc('starts_at')
            ->paginate(10);

        return view('student.payments.index', compact('bookings'));
    }

    public function requestRefund(Request $request, Payment $payment): RedirectResponse
    {
        abort_unless((int) $payment->student_id === (int) $request->user()->id, 404);
        $data = $request->validate(['reason' => ['required', 'string', 'min:10', 'max:500']]);
        abort_unless($payment->status === 'paid', 422, 'Only a confirmed payment can be reviewed for a refund.');
        DB::transaction(function () use ($payment, $request, $data): void {
            $locked = Payment::query()->whereKey($payment->id)->lockForUpdate()->firstOrFail();
            abort_unless($locked->status === 'paid', 422, 'Only a confirmed payment can be reviewed for a refund.');
            abort_unless(! $locked->refundRequest()->exists(), 409, 'A refund request already exists for this payment.');
            RefundRequest::create(['payment_id' => $locked->id, 'student_id' => $request->user()->id, 'reason' => $data['reason']]);
        });

        return back()->with('status', 'Refund request sent to iDelta for review.');
    }

    public function start(Request $request, Booking $booking, RazorpayGateway $gateway): RedirectResponse
    {
        $this->ensurePayableBooking($request, $booking);
        if (! $gateway->ready()) {
            return back()->withErrors(['payment' => 'Payments are not configured yet. Please contact iDelta support.']);
        }

        try {
            DB::transaction(function () use ($request, $booking, $gateway): void {
                $locked = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
                $this->ensurePayableBooking($request, $locked);
                $amountMinor = (int) $locked->quoted_fee * 100;
                $payment = Payment::query()->where('booking_id', $locked->id)->lockForUpdate()->first();

                if (! $payment) {
                    $payment = Payment::create([
                        'booking_id' => $locked->id,
                        'student_id' => $locked->student_id,
                        'tutor_profile_id' => $locked->tutor_profile_id,
                        'amount_minor' => $amountMinor,
                        'currency' => 'INR',
                        'status' => 'created',
                        'provider' => 'razorpay',
                        'receipt' => 'idelta-booking-'.$locked->id,
                    ]);
                }

                if ($payment->status === 'paid') return;
                if ((int) $payment->amount_minor !== $amountMinor) {
                    throw new RuntimeException('The booking fee changed after payment setup. Contact iDelta support.');
                }

                if (! $payment->provider_order_id) {
                    $order = $gateway->createOrder($payment->amount_minor, $payment->receipt, [
                        'booking_id' => (string) $locked->id,
                        'student_id' => (string) $locked->student_id,
                    ]);
                    $payment->update(['provider_order_id' => $order['id']]);
                }
            });
        } catch (RuntimeException|ConnectionException) {
            return back()->withErrors(['payment' => 'Razorpay could not start checkout. Please try again shortly.']);
        }

        return redirect()->route('student.payments.show', $booking);
    }

    public function show(Request $request, Booking $booking): View
    {
        $this->ensurePayableBooking($request, $booking);
        $payment = $booking->payment()->where('student_id', $request->user()->id)->firstOrFail();

        return view('student.payments.checkout', [
            'booking' => $booking->load(['tutor.user', 'enquiry.subject']),
            'payment' => $payment,
            'keyId' => config('razorpay.key_id'),
        ]);
    }

    public function verify(Request $request, Booking $booking, RazorpayGateway $gateway): RedirectResponse
    {
        $this->ensurePayableBooking($request, $booking);
        $data = $request->validate([
            'razorpay_payment_id' => ['required', 'string', 'max:80'],
            'razorpay_order_id' => ['required', 'string', 'max:80'],
            'razorpay_signature' => ['required', 'string', 'size:64'],
        ]);
        $payment = $booking->payment()->where('student_id', $request->user()->id)
            ->where('provider_order_id', $data['razorpay_order_id'])->firstOrFail();

        if (! $gateway->verifyCheckoutSignature($payment->provider_order_id, $data['razorpay_payment_id'], $data['razorpay_signature'])) {
            abort(400, 'Payment verification failed.');
        }

        try {
            $remote = $gateway->fetchPayment($data['razorpay_payment_id']);
        } catch (RuntimeException|ConnectionException) {
            return redirect()->route('student.payments.show', $booking)
                ->withErrors(['payment' => 'Payment was received by Razorpay, but its status could not be checked. Refresh this page shortly.']);
        }

        abort_unless(
            ($remote['order_id'] ?? null) === $payment->provider_order_id
            && (int) ($remote['amount'] ?? 0) === $payment->amount_minor
            && ($remote['currency'] ?? null) === $payment->currency,
            403,
            'Payment details did not match this booking.',
        );

        if (($remote['status'] ?? null) === 'captured') {
            $confirmedNow = false;
            DB::transaction(function () use ($payment, $booking, $data, &$confirmedNow): void {
                $payment->forceFill([
                    'status' => 'paid',
                    'provider_payment_id' => $data['razorpay_payment_id'],
                    'paid_at' => now(),
                ])->save();
                $lockedBooking = Booking::query()->whereKey($booking->id)->lockForUpdate()->firstOrFail();
                if ($lockedBooking->status === 'awaiting_payment') {
                    $lockedBooking->update(['status' => 'scheduled']);
                    $lockedBooking->statusLogs()->create(['from_status' => 'awaiting_payment', 'to_status' => 'scheduled', 'actor_id' => auth()->id(), 'note' => 'Payment captured. Session confirmed.']);
                    $confirmedNow = true;
                }
            });
            if ($confirmedNow) {
                $booking->tutor?->user?->notify(new \App\Notifications\PanelNotice('Session payment received', 'The student paid. Your online session is confirmed.', route('tutor.sessions'), 'booking_updates'));
            }

            return redirect()->route('student.sessions.index', ['tab' => 'upcoming'])
                ->with('status', 'Payment confirmed. Your session is ready.');
        }

        if (($remote['status'] ?? null) === 'authorized') {
            $payment->forceFill(['status' => 'authorized', 'provider_payment_id' => $data['razorpay_payment_id']])->save();
            return redirect()->route('student.payments.show', $booking)
                ->with('status', 'Your payment is authorized and awaiting capture confirmation.');
        }

        return redirect()->route('student.payments.show', $booking)
            ->withErrors(['payment' => 'Razorpay did not confirm a captured payment. You can try again.']);
    }

    private function ensurePayableBooking(Request $request, Booking $booking): void
    {
        abort_unless((int) $booking->student_id === (int) $request->user()->id, 404);
        abort_unless(in_array($booking->mode?->value, ['home', 'online'], true) && in_array($booking->status, ['scheduled', 'awaiting_payment'], true), 404);
        abort_unless($booking->quoted_fee !== null && $booking->quoted_fee > 0, 404);
        abort_unless(($booking->starts_at && $booking->starts_at->isFuture()) || ($booking->schedule_ends_at && $booking->schedule_ends_at->isFuture()), 404);
    }
}

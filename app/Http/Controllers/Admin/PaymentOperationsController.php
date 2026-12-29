<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\MentorPayout;
use App\Models\Payment;
use App\Models\RefundRequest;
use App\Notifications\PanelNotice;
use App\Support\TransactionalNotifier;
use App\Support\SessionEvidence;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class PaymentOperationsController extends Controller
{
    public function index(): View
    {
        $payments = Payment::query()->with(['student', 'tutor.user', 'booking.enquiry.subject', 'payout', 'refundRequest'])
            ->where('status', 'paid')->latest('paid_at')->paginate(20);

        return view('panels.admin.payments', compact('payments'));
    }

    public function recordPayout(Request $request, Payment $payment): RedirectResponse
    {
        $data = $request->validate([
            'amount_rupees' => ['required', 'numeric', 'min:0.01', 'max:1000000'],
            'reference' => ['required', 'string', 'max:120'],
            'note' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($request, $payment, $data): void {
            $locked = Payment::query()->whereKey($payment->id)->lockForUpdate()->with(['refundRequest', 'booking.tutor'])->firstOrFail();
            if ($locked->status !== 'paid' || $locked->payout()->exists()) {
                throw ValidationException::withMessages(['payout' => 'This payment is not available for a new payout record.']);
            }
            if ($locked->refundRequest && in_array($locked->refundRequest->status, ['pending', 'approved', 'refunded'], true)) {
                throw ValidationException::withMessages(['payout' => 'Resolve the refund request before recording a mentor payout.']);
            }
            if (! $locked->booking || ! SessionEvidence::payoutReady($locked->booking)) {
                throw ValidationException::withMessages(['payout' => 'A mentor payout can be recorded only after the session is mutually confirmed or resolved by an admin.']);
            }
            $amountMinor = (int) round((float) $data['amount_rupees'] * 100);
            if ($amountMinor > $locked->amount_minor) {
                throw ValidationException::withMessages(['amount_rupees' => 'The payout cannot exceed the amount collected.']);
            }

            MentorPayout::create([
                'payment_id' => $locked->id,
                'tutor_profile_id' => $locked->tutor_profile_id,
                'recorded_by' => $request->user()->id,
                'amount_minor' => $amountMinor,
                'reference' => $data['reference'],
                'note' => $data['note'] ?? null,
                'paid_at' => now(),
            ]);
        });

        return back()->with('status', 'Mentor payout recorded.');
    }

    public function refunds(): View
    {
        $refunds = RefundRequest::query()->with(['payment.booking.enquiry.subject', 'payment.tutor.user', 'student', 'reviewer'])
            ->latest()->paginate(20);

        return view('panels.admin.refunds', compact('refunds'));
    }

    public function reviewRefund(Request $request, RefundRequest $refundRequest): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', 'in:approved,declined,refunded'],
            'admin_note' => ['required_if:status,declined', 'nullable', 'string', 'max:1000'],
            'provider_refund_id' => ['required_if:status,refunded', 'nullable', 'string', 'max:120'],
        ]);

        DB::transaction(function () use ($request, $refundRequest, $data): void {
            $locked = RefundRequest::query()->whereKey($refundRequest->id)->lockForUpdate()->firstOrFail();
            if ($locked->status === 'refunded' || ($locked->status === 'declined' && $data['status'] !== 'approved')) {
                throw ValidationException::withMessages(['refund' => 'This refund request has already been closed.']);
            }
            if ($data['status'] === 'refunded' && $locked->status !== 'approved') {
                throw ValidationException::withMessages(['status' => 'Approve this request before recording the completed Razorpay refund.']);
            }

            $locked->update([
                'status' => $data['status'],
                'reviewed_by' => $request->user()->id,
                'reviewed_at' => now(),
                'admin_note' => $data['admin_note'] ?? null,
                'provider_refund_id' => $data['provider_refund_id'] ?? null,
            ]);
        });

        $refundRequest->load('student');
        if ($refundRequest->student) {
            $message = match ($data['status']) {
                'approved' => 'Your refund request was approved. iDelta will process it manually and update you when it is complete.',
                'refunded' => 'Your refund was marked complete by iDelta.',
                default => 'Your refund request was declined. Note: '.($data['admin_note'] ?? 'Please contact iDelta support for details.'),
            };
            TransactionalNotifier::send($refundRequest->student, new PanelNotice(
                'Refund request update', $message, route('student.payments.index'), 'account_updates',
            ));
        }

        return back()->with('status', $data['status'] === 'refunded' ? 'Refund marked complete.' : 'Refund request updated.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Booking;
use App\Models\User;
use App\Services\RazorpayGateway;
use App\Notifications\PanelNotice;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class RazorpayWebhookController extends Controller
{
    public function handle(Request $request, RazorpayGateway $gateway): JsonResponse
    {
        $signature = (string) $request->header('X-Razorpay-Signature', '');
        $eventId = (string) $request->header('x-razorpay-event-id', '');
        $raw = $request->getContent();
        if ($eventId === '' || ! $gateway->verifyWebhookSignature($raw, $signature)) {
            return response()->json(['message' => 'Invalid webhook signature.'], 400);
        }

        $payload = json_decode($raw, true);
        if (! is_array($payload)) return response()->json(['message' => 'Invalid event payload.'], 400);

        $confirmedBookingId = null;
        $tutorUserId = null;
        DB::transaction(function () use ($eventId, $payload, &$confirmedBookingId, &$tutorUserId): void {
            $inserted = DB::table('payment_webhook_events')->insertOrIgnore([
                'provider_event_id' => $eventId,
                'event_type' => (string) ($payload['event'] ?? 'unknown'),
                'processed_at' => now(),
            ]);
            if (! $inserted) return;

            $entity = $payload['payload']['payment']['entity'] ?? null;
            if (! is_array($entity) || ! filled($entity['order_id'] ?? null)) return;

            $payment = Payment::query()->where('provider_order_id', $entity['order_id'])->lockForUpdate()->first();
            if (! $payment || (int) ($entity['amount'] ?? 0) !== $payment->amount_minor || ($entity['currency'] ?? null) !== $payment->currency) return;

            if (in_array($payload['event'] ?? '', ['payment.captured', 'order.paid'], true)) {
                $payment->forceFill([
                    'status' => 'paid',
                    'provider_payment_id' => $entity['id'] ?? $payment->provider_payment_id,
                    'paid_at' => $payment->paid_at ?? now(),
                ])->save();
                $booking = Booking::query()->whereKey($payment->booking_id)->lockForUpdate()->first();
                if ($booking?->status === 'awaiting_payment') {
                    $booking->update(['status' => 'scheduled']);
                    $booking->statusLogs()->create([
                        'from_status' => 'awaiting_payment',
                        'to_status' => 'scheduled',
                        'note' => 'Payment captured by Razorpay webhook. Session confirmed.',
                    ]);
                    $confirmedBookingId = $booking->id;
                    $tutorUserId = $booking->tutor?->user_id;
                }
            } elseif (($payload['event'] ?? '') === 'payment.failed' && $payment->status !== 'paid') {
                $payment->forceFill(['status' => 'failed', 'provider_payment_id' => $entity['id'] ?? null])->save();
            }
        });

        if ($confirmedBookingId && $tutorUserId) {
            User::query()->find($tutorUserId)?->notify(new PanelNotice(
                'Session payment received',
                'The student paid. Your online session is confirmed.',
                route('tutor.sessions'),
                'booking_updates',
            ));
        }

        return response()->json(['ok' => true]);
    }
}

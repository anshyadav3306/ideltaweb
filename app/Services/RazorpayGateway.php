<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use RuntimeException;

class RazorpayGateway
{
    public function ready(): bool
    {
        return filled(config('razorpay.key_id')) && filled(config('razorpay.key_secret'));
    }

    public function createOrder(int $amountMinor, string $receipt, array $notes): array
    {
        if ($amountMinor < 100) {
            throw new RuntimeException('Razorpay orders must be at least 100 paise.');
        }

        $response = Http::withBasicAuth(config('razorpay.key_id'), config('razorpay.key_secret'))
            ->acceptJson()->asJson()->timeout(15)
            ->post(rtrim(config('razorpay.base_url'), '/').'/orders', [
                'amount' => $amountMinor,
                'currency' => 'INR',
                'receipt' => $receipt,
                'notes' => $notes,
            ]);

        if (! $response->successful() || ! filled($response->json('id'))) {
            throw new RuntimeException('Razorpay could not create the payment order.');
        }

        return $response->json();
    }

    public function fetchPayment(string $paymentId): array
    {
        $response = Http::withBasicAuth(config('razorpay.key_id'), config('razorpay.key_secret'))
            ->acceptJson()->timeout(15)
            ->get(rtrim(config('razorpay.base_url'), '/').'/payments/'.rawurlencode($paymentId));

        if (! $response->successful()) {
            throw new RuntimeException('Razorpay payment status could not be verified.');
        }

        return $response->json();
    }

    public function verifyCheckoutSignature(string $orderId, string $paymentId, string $signature): bool
    {
        $expected = hash_hmac('sha256', $orderId.'|'.$paymentId, config('razorpay.key_secret'));

        return hash_equals($expected, $signature);
    }

    public function verifyWebhookSignature(string $rawBody, string $signature): bool
    {
        $secret = config('razorpay.webhook_secret');
        if (! filled($secret)) return false;

        return hash_equals(hash_hmac('sha256', $rawBody, $secret), $signature);
    }
}

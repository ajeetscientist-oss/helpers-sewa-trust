<?php

namespace App\Services\Donation;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class RazorpayPaymentGateway implements PaymentGatewayInterface
{
    /**
     * Initialize a payment session by creating an order with Razorpay.
     */
    public function createOrder(float $amount, string $currency, array $metadata = []): array
    {
        $keyId = config('services.razorpay.key_id');
        $keySecret = config('services.razorpay.key_secret');

        if (empty($keyId) || empty($keySecret)) {
            Log::error('Razorpay credentials are not configured.');
            throw new \Exception('Razorpay integration error: Credentials not set.');
        }

        // Razorpay expects amount in paise (1 INR = 100 Paise)
        $amountInPaise = (int) round($amount * 100);

        $payload = [
            'amount' => $amountInPaise,
            'currency' => $currency,
            'receipt' => $metadata['donation_uuid'] ?? Str::random(12),
            'notes' => [
                'donation_uuid' => $metadata['donation_uuid'] ?? '',
            ]
        ];

        $response = Http::withBasicAuth($keyId, $keySecret)
            ->timeout(10)
            ->post('https://api.razorpay.com/v1/orders', $payload);

        if ($response->failed()) {
            Log::error('Razorpay Order API Failed: ' . $response->body());
            throw new \Exception('भुगतान आर्डर जनरेट करने में विफलता। कृपया पुनः प्रयास करें।');
        }

        $orderData = $response->json();

        return [
            'order_id' => $orderData['id'],
            'amount' => $amount,
            'currency' => $currency,
            'key_id' => $keyId,
        ];
    }

    /**
     * Verify the payment signature.
     */
    public function verifyPayment(array $paymentData): bool
    {
        $keySecret = config('services.razorpay.key_secret');

        if (empty($keySecret)) {
            Log::error('Razorpay key secret is not configured.');
            return false;
        }

        $orderId = $paymentData['razorpay_order_id'] ?? null;
        $paymentId = $paymentData['razorpay_payment_id'] ?? null;
        $signature = $paymentData['razorpay_signature'] ?? null;

        if (!$orderId || !$paymentId || !$signature) {
            Log::warning('Razorpay verification failed: Missing required parameters.', $paymentData);
            return false;
        }

        // Generate expected signature
        $message = $orderId . '|' . $paymentId;
        $generatedSignature = hash_hmac('sha256', $message, $keySecret);

        if (hash_equals($generatedSignature, $signature)) {
            return true;
        }

        Log::warning('Razorpay verification failed: Signature mismatch.', [
            'order_id' => $orderId,
            'payment_id' => $paymentId,
        ]);

        return false;
    }
}

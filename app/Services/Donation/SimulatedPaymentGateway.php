<?php

namespace App\Services\Donation;

use Illuminate\Support\Str;

class SimulatedPaymentGateway implements PaymentGatewayInterface
{
    public function createOrder(float $amount, string $currency, array $metadata = []): array
    {
        // Simulate order creation
        $orderId = 'sim_order_' . Str::random(10);
        
        return [
            'order_id' => $orderId,
            'amount' => $amount,
            'currency' => $currency,
            // In a real gateway, this would be a URL to redirect the user to
            'payment_url' => null, 
        ];
    }

    public function verifyPayment(array $paymentData): bool
    {
        // For simulation, if the status is 'success', we consider it verified.
        // In real gateways like Razorpay, we verify the HMAC signature here.
        return isset($paymentData['status']) && $paymentData['status'] === 'success';
    }
}

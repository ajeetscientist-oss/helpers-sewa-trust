<?php

namespace App\Services\Donation;

use App\Models\Campaign;
use App\Models\Donation;
use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\DB;
use Exception;

class DonationService
{
    public function __construct(
        protected PaymentGatewayInterface $gateway
    ) {}

    /**
     * Initiate a new donation and create an order with the payment gateway.
     */
    public function initiateDonation(array $data): array
    {
        // Generate a unique receipt number
        $receiptNumber = 'HST-' . date('Ymd') . '-' . strtoupper(Str::random(6));

        $donation = Donation::create([
            'donor_id' => auth()->id(),
            'campaign_id' => $data['campaign_id'] ?? null,
            'amount' => $data['amount'],
            'currency' => 'INR', // Default to INR
            'payment_method' => PaymentMethod::ONLINE,
            'status' => DonationStatus::PENDING,
            'receipt_number' => $receiptNumber,
            'is_anonymous' => $data['is_anonymous'] ?? false,
            'donor_name' => $data['donor_name'],
            'donor_email' => $data['donor_email'] ?? null,
            'donor_phone' => $data['donor_phone'] ?? null,
            'donor_pan' => $data['donor_pan'] ?? null,
            'notes' => $data['notes'] ?? null,
            'donated_at' => now(),
        ]);

        $orderData = $this->gateway->createOrder($donation->amount, $donation->currency, [
            'donation_uuid' => $donation->uuid,
        ]);

        if (isset($orderData['order_id'])) {
            $donation->update([
                'gateway_response' => [
                    'order_id' => $orderData['order_id'],
                ]
            ]);
        }

        return [
            'donation' => $donation,
            'order' => $orderData,
        ];
    }

    /**
     * Verify payment and mark the donation as successful.
     */
    public function verifyPayment(Donation $donation, array $paymentData): bool
    {
        if ($donation->status === DonationStatus::SUCCESS) {
            return true; // Already verified
        }

        if ($this->gateway->verifyPayment($paymentData)) {
            return $this->confirmPayment(
                $donation,
                $paymentData['transaction_id'] ?? \Illuminate\Support\Str::random(12),
                $paymentData
            );
        }

        $this->markAsFailed($donation, $paymentData);
        return false;
    }

    /**
     * Confirm the payment and update database state.
     */
    public function confirmPayment(Donation $donation, string $transactionId, array $gatewayResponse): bool
    {
        if ($donation->status === DonationStatus::SUCCESS) {
            return true;
        }

        DB::beginTransaction();
        try {
            $donation->update([
                'status' => DonationStatus::SUCCESS,
                'transaction_id' => $transactionId,
                'gateway_response' => array_merge($donation->gateway_response ?? [], $gatewayResponse),
                'payment_method' => PaymentMethod::ONLINE,
            ]);

            if ($donation->campaign_id) {
                $campaign = $donation->campaign;
                $campaign->increment('raised_amount', $donation->amount);
                $campaign->increment('donor_count');
            }

            // TODO: Generate 80G Certificate PDF if donor_pan is provided
            
            DB::commit();
            return true;
        } catch (Exception $e) {
            DB::rollBack();
            report($e);
            return false;
        }
    }

    /**
     * Mark a donation as failed.
     */
    public function markAsFailed(Donation $donation, array $gatewayResponse = []): void
    {
        $donation->update([
            'status' => DonationStatus::FAILED,
            'gateway_response' => $gatewayResponse,
        ]);
    }
}

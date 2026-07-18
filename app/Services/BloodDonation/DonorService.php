<?php

namespace App\Services\BloodDonation;

use App\Models\BloodDonor;
use App\Models\User;
use App\Enums\BloodGroup;
use App\Enums\HealthStatus;
use Illuminate\Support\Facades\DB;

class DonorService
{
    public function registerDonor(User $user, array $data): BloodDonor
    {
        return DB::transaction(function () use ($user, $data) {
            // Update user profile fields
            $user->update([
                'date_of_birth' => $data['date_of_birth'] ?? $user->date_of_birth,
                'city' => $data['city'] ?? $user->city,
                'district' => $data['district'] ?? $user->district,
                'state' => $data['state'] ?? $user->state,
                'pincode' => $data['pincode'] ?? $user->pincode,
            ]);

            $donor = BloodDonor::updateOrCreate(
                ['user_id' => $user->id],
                [
                    'blood_group' => $data['blood_group'],
                    'weight_kg' => $data['weight'] ?? null,
                    'health_status' => HealthStatus::ELIGIBLE,
                    'is_available' => true,
                    'latitude' => $data['latitude'] ?? null,
                    'longitude' => $data['longitude'] ?? null,
                ]
            );

            if (! $user->hasRole('Blood Donor')) {
                $user->assignRole('Blood Donor');
            }

            return $donor;
        });
    }

    public function updateAvailability(BloodDonor $donor, bool $available): BloodDonor
    {
        $donor->update(['is_available' => $available]);
        return $donor;
    }

    public function updateHealthStatus(BloodDonor $donor, HealthStatus $status): BloodDonor
    {
        $donor->update(['health_status' => $status]);
        return $donor;
    }

    public function recordDonation(BloodDonor $donor): BloodDonor
    {
        $donor->update([
            'last_donation_date' => now(),
            'total_donations' => $donor->total_donations + 1,
        ]);
        
        \App\Events\DonationCompleted::dispatch($donor);
        
        return $donor;
    }

    public function getDonorStats(): array
    {
        return [
            'total_donors' => BloodDonor::count(),
            'available_donors' => BloodDonor::where('is_available', true)->count(),
            'by_blood_group' => BloodDonor::select('blood_group', DB::raw('count(*) as count'))
                ->where('is_available', true)
                ->groupBy('blood_group')
                ->pluck('count', 'blood_group')
                ->toArray(),
        ];
    }
}

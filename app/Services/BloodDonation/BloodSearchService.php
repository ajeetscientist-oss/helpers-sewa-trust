<?php

namespace App\Services\BloodDonation;

use App\Models\BloodDonor;
use App\Enums\BloodGroup;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Pagination\LengthAwarePaginator;

class BloodSearchService
{
    public function search(array $filters): LengthAwarePaginator
    {
        $query = BloodDonor::query()
            ->with('user:id,first_name,last_name,phone')
            ->where('is_available', true)
            ->where('health_status', 'eligible');

        if (! empty($filters['blood_group'])) {
            $bloodGroup = BloodGroup::from($filters['blood_group']);

            if (! empty($filters['include_compatible'])) {
                $compatible = $bloodGroup->canReceiveFrom();
                $query->whereIn('blood_group', array_map(fn ($bg) => $bg->value, $compatible));
            } else {
                $query->where('blood_group', $bloodGroup->value);
            }
        }

        if (! empty($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }

        if (! empty($filters['district'])) {
            $query->where('district', $filters['district']);
        }

        if (! empty($filters['state'])) {
            $query->where('state', $filters['state']);
        }

        if (! empty($filters['pincode'])) {
            $query->where('pincode', $filters['pincode']);
        }

        return $query->orderBy('last_donation_date', 'asc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function findNearby(float $lat, float $lng, float $radiusKm = 10, ?BloodGroup $bloodGroup = null): Collection
    {
        $query = BloodDonor::query()
            ->with('user:id,first_name,last_name,phone')
            ->where('is_available', true)
            ->where('health_status', 'eligible')
            ->whereNotNull('latitude')
            ->whereNotNull('longitude');

        if ($bloodGroup) {
            $compatible = $bloodGroup->canReceiveFrom();
            $query->whereIn('blood_group', array_map(fn ($bg) => $bg->value, $compatible));
        }

        // Haversine formula for distance
        $query->selectRaw("*, (
            6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            )
        ) AS distance", [$lat, $lng, $lat])
            ->having('distance', '<=', $radiusKm)
            ->orderBy('distance');

        return $query->get();
    }
}

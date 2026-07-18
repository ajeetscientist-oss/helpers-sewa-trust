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

        if (!empty($filters['city']) || !empty($filters['district']) || !empty($filters['state']) || !empty($filters['pincode'])) {
            $query->whereHas('user', function ($q) use ($filters) {
                if (!empty($filters['city'])) {
                    $q->where('city', 'like', '%' . $filters['city'] . '%');
                }
                if (!empty($filters['district'])) {
                    $q->where('district', $filters['district']);
                }
                if (!empty($filters['state'])) {
                    $q->where('state', $filters['state']);
                }
                if (!empty($filters['pincode'])) {
                    $q->where('pincode', $filters['pincode']);
                }
            });
        }

        if (!empty($filters['latitude']) && !empty($filters['longitude'])) {
            $lat = (float) $filters['latitude'];
            $lng = (float) $filters['longitude'];
            $radius = !empty($filters['radius']) ? (float) $filters['radius'] : 50; // default 50km
            
            $query->closeTo($lat, $lng, $radius);
            
            // closeTo already selects distance, so we can order by it
            $query->orderBy('distance', 'asc');
        } else {
            $query->orderBy('last_donation_date', 'asc');
        }

        return $query->paginate($filters['per_page'] ?? 15);
    }

    public function findNearby(float $lat, float $lng, float $radiusKm = 10, ?BloodGroup $bloodGroup = null): Collection
    {
        $query = BloodDonor::query()
            ->with('user:id,first_name,last_name,phone')
            ->where('is_available', true)
            ->where('health_status', 'eligible')
            ->closeTo($lat, $lng, $radiusKm);

        if ($bloodGroup) {
            $compatible = $bloodGroup->canReceiveFrom();
            $query->whereIn('blood_group', array_map(fn ($bg) => $bg->value, $compatible));
        }

        return $query->get();
    }
}

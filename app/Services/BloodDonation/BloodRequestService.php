<?php

namespace App\Services\BloodDonation;

use App\Models\BloodRequest;
use App\Models\User;
use App\Enums\BloodRequestStatus;
use App\Enums\Urgency;
use Illuminate\Support\Facades\DB;

class BloodRequestService
{
    public function createRequest(User $user, array $data): BloodRequest
    {
        return DB::transaction(function () use ($user, $data) {
            return BloodRequest::create([
                'user_id' => $user->id,
                'patient_name' => $data['patient_name'],
                'blood_group' => $data['blood_group'],
                'units_required' => $data['units_required'],
                'urgency' => $data['urgency'] ?? Urgency::NORMAL->value,
                'hospital_name' => $data['hospital_name'],
                'hospital_address' => $data['hospital_address'] ?? null,
                'city' => $data['city'],
                'district' => $data['district'] ?? null,
                'state' => $data['state'] ?? null,
                'contact_name' => $data['contact_name'],
                'contact_phone' => $data['contact_phone'],
                'notes' => $data['notes'] ?? null,
                'required_by' => $data['required_by'] ?? null,
                'status' => BloodRequestStatus::PENDING,
            ]);
        });
    }

    public function updateStatus(BloodRequest $request, BloodRequestStatus $status): BloodRequest
    {
        $request->update(['status' => $status]);
        return $request;
    }

    public function fulfillRequest(BloodRequest $request, int $unitsFulfilled): BloodRequest
    {
        $request->update([
            'units_fulfilled' => $request->units_fulfilled + $unitsFulfilled,
            'status' => ($request->units_fulfilled + $unitsFulfilled) >= $request->units_required
                ? BloodRequestStatus::FULFILLED
                : BloodRequestStatus::PARTIALLY_FULFILLED,
        ]);
        return $request;
    }

    public function getActiveRequests(array $filters = [])
    {
        $query = BloodRequest::query()
            ->with('user:id,first_name,last_name')
            ->whereIn('status', [
                BloodRequestStatus::PENDING,
                BloodRequestStatus::PARTIALLY_FULFILLED,
            ]);

        if (! empty($filters['blood_group'])) {
            $query->where('blood_group', $filters['blood_group']);
        }

        if (! empty($filters['city'])) {
            $query->where('city', 'like', '%' . $filters['city'] . '%');
        }

        if (! empty($filters['urgency'])) {
            $query->where('urgency', $filters['urgency']);
        }

        return $query->orderByRaw("CASE urgency WHEN 'critical' THEN 1 WHEN 'urgent' THEN 2 ELSE 3 END")
            ->orderBy('created_at', 'desc')
            ->paginate($filters['per_page'] ?? 15);
    }

    public function getRequestStats(): array
    {
        return [
            'total_requests' => BloodRequest::count(),
            'active' => BloodRequest::whereIn('status', [
                BloodRequestStatus::PENDING,
                BloodRequestStatus::PARTIALLY_FULFILLED,
            ])->count(),
            'fulfilled' => BloodRequest::where('status', BloodRequestStatus::FULFILLED)->count(),
            'critical' => BloodRequest::where('urgency', Urgency::CRITICAL)
                ->where('status', BloodRequestStatus::PENDING)
                ->count(),
        ];
    }
}

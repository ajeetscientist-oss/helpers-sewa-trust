<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class DonorResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'user' => [
                'name' => $this->user->first_name . ' ' . $this->user->last_name,
                'phone' => $this->when(
                    $request->user()?->id === $this->user_id || $request->user()?->hasRole('Admin'),
                    $this->user->phone
                ),
            ],
            'blood_group' => $this->blood_group,
            'blood_group_label' => $this->blood_group ? \App\Enums\BloodGroup::from($this->blood_group)->hindiLabel() : null,
            'health_status' => $this->health_status,
            'is_available' => $this->is_available,
            'city' => $this->city,
            'district' => $this->district,
            'state' => $this->state,
            'total_donations' => $this->total_donations,
            'last_donation_date' => $this->last_donation_date?->format('d M Y'),
            'can_donate_after' => $this->can_donate_after?->format('Y-m-d'),
            'is_eligible' => $this->canDonate(),
            'latitude' => $this->latitude ? (float) $this->latitude + (mt_rand(-20, 20) / 10000) : null,
            'longitude' => $this->longitude ? (float) $this->longitude + (mt_rand(-20, 20) / 10000) : null,
            'distance' => $this->when(isset($this->distance), fn () => round($this->distance, 1) . ' km'),
            'created_at' => $this->created_at?->format('d M Y'),
            'badges' => $this->whenLoaded('user', function () {
                return $this->user->badges->map(fn($b) => [
                    'id' => $b->id,
                    'name' => $b->name,
                    'icon' => $b->icon,
                    'description' => $b->description
                ]);
            }),
        ];
    }
}

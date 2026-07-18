<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class VolunteerResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'user' => [
                'name' => $this->user->name,
                'email' => $this->user->email,
                'phone' => $this->user->phone,
                'city' => $this->user->city,
            ],
            'skills' => $this->skills,
            'availability' => [
                'value' => $this->availability,
                'label' => $this->availabilityLabel(),
            ],
            'status' => [
                'value' => $this->status,
                'label' => $this->statusLabel(),
            ],
            'total_hours' => $this->total_hours,
            'total_tasks' => $this->total_tasks,
            'bio' => $this->bio,
            'joined_at' => $this->joined_at?->format('Y-m-d'),
        ];
    }

    protected function availabilityLabel(): string
    {
        return match ($this->availability?->value) {
            'weekdays' => 'सप्ताह के दिन (Weekdays)',
            'weekends' => 'सप्ताहांत (Weekends)',
            'anytime' => 'कभी भी (Anytime)',
            'on_call' => 'बुलाने पर (On Call)',
            default => $this->availability?->value ?? '',
        };
    }

    protected function statusLabel(): string
    {
        return match ($this->status?->value) {
            'pending' => 'प्रतीक्षारत (Pending)',
            'active' => 'सक्रिय (Active)',
            'inactive' => 'निष्क्रिय (Inactive)',
            'suspended' => 'निलंबित (Suspended)',
            default => $this->status?->value ?? '',
        };
    }
}

<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class BloodRequestResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->uuid,
            'patient_name' => $this->patient_name,
            'blood_group' => $this->blood_group,
            'blood_group_label' => $this->blood_group ? \App\Enums\BloodGroup::from($this->blood_group)->hindiLabel() : null,
            'units_required' => $this->units_required,
            'units_fulfilled' => $this->units_fulfilled,
            'urgency' => $this->urgency?->value,
            'urgency_label' => match ($this->urgency?->value) {
                'critical' => '🔴 अत्यावश्यक',
                'urgent' => '🟠 ज़रूरी',
                default => '🟢 सामान्य',
            },
            'hospital_name' => $this->hospital_name,
            'hospital_address' => $this->hospital_address,
            'city' => $this->city,
            'district' => $this->district,
            'state' => $this->state,
            'contact_name' => $this->contact_name,
            'contact_phone' => $this->contact_phone,
            'notes' => $this->notes,
            'status' => $this->status?->value,
            'status_label' => match ($this->status?->value) {
                'pending' => 'प्रतीक्षारत',
                'partially_fulfilled' => 'आंशिक पूर्ण',
                'fulfilled' => 'पूर्ण',
                'cancelled' => 'रद्द',
                'expired' => 'समाप्त',
                default => $this->status?->value ?? '',
            },
            'required_by' => $this->required_by?->format('d M Y'),
            'requester' => $this->when($this->relationLoaded('user'), fn () => [
                'name' => $this->user->first_name . ' ' . $this->user->last_name,
            ]),
            'created_at' => $this->created_at?->format('d M Y, h:i A'),
            'time_ago' => $this->created_at?->diffForHumans(),
        ];
    }
}

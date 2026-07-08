<?php

namespace App\Filament\Widgets;

use App\Models\BloodRequest;
use Filament\Widgets\Widget;

class LiveEmergencyMapWidget extends Widget
{
    protected static string $view = 'filament.widgets.live-emergency-map';

    protected static ?int $sort = 5;

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $emergencyRequests = BloodRequest::whereIn('status', ['pending', 'partially_fulfilled'])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->select('id', 'blood_group', 'units_required', 'urgency', 'hospital_name', 'latitude', 'longitude', 'contact_person')
            ->latest()
            ->take(50)
            ->get()
            ->map(fn ($req) => [
                'id' => $req->id,
                'blood_group' => $req->blood_group instanceof \BackedEnum ? $req->blood_group->value : $req->blood_group,
                'units' => $req->units_required,
                'urgency' => $req->urgency instanceof \BackedEnum ? $req->urgency->value : $req->urgency,
                'hospital' => $req->hospital_name,
                'lat' => (float) $req->latitude,
                'lng' => (float) $req->longitude,
                'contact' => $req->contact_person,
            ]);

        return [
            'requests' => $emergencyRequests->toJson(),
            'requestCount' => $emergencyRequests->count(),
        ];
    }
}

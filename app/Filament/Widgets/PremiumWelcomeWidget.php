<?php

namespace App\Filament\Widgets;

use App\Models\BloodRequest;
use App\Models\Donation;
use App\Models\Volunteer;
use Carbon\Carbon;
use Filament\Widgets\Widget;
use Illuminate\Support\Facades\Auth;

class PremiumWelcomeWidget extends Widget
{
    protected static string $view = 'filament.widgets.premium-welcome-widget';

    protected static ?int $sort = 0;

    protected int | string | array $columnSpan = 'full';

    protected function getViewData(): array
    {
        $user = Auth::user();
        $hour = Carbon::now()->hour;

        if ($hour >= 5 && $hour < 12) {
            $greeting = 'शुभ प्रभात (Good Morning)';
        } elseif ($hour >= 12 && $hour < 17) {
            $greeting = 'शुभ दोपहर (Good Afternoon)';
        } elseif ($hour >= 17 && $hour < 22) {
            $greeting = 'शुभ संध्या (Good Evening)';
        } else {
            $greeting = 'नमस्ते (Namaste)';
        }

        // Quick statistics for the banner
        $pendingBloodRequests = BloodRequest::whereIn('status', ['pending', 'partially_fulfilled'])->count();
        $totalActiveVolunteers = Volunteer::where('is_active', true)->count();
        $todayDonations = Donation::whereDate('created_at', Carbon::today())->sum('amount');

        // Quick URLs
        $newBloodRequestUrl = \App\Filament\Resources\BloodRequestResource::getUrl('create');
        $newDonationUrl = \App\Filament\Resources\DonationResource::getUrl('create');
        $newVolunteerUrl = \App\Filament\Resources\VolunteerResource::getUrl('create');

        return [
            'user' => $user,
            'greeting' => $greeting,
            'pendingBloodRequests' => $pendingBloodRequests,
            'totalActiveVolunteers' => $totalActiveVolunteers,
            'todayDonations' => $todayDonations,
            'newBloodRequestUrl' => $newBloodRequestUrl,
            'newDonationUrl' => $newDonationUrl,
            'newVolunteerUrl' => $newVolunteerUrl,
        ];
    }
}

<?php

namespace App\Listeners;

use App\Events\DonationCompleted;
use App\Models\Badge;

class AwardDonorBadge
{
    public function handle(DonationCompleted $event): void
    {
        $donor = $event->donor;
        $totalDonations = $donor->total_donations;

        // Find badges that match the exact required donations and haven't been awarded yet
        $badgesToAward = Badge::where('required_donations', '<=', $totalDonations)
            ->whereNotIn('id', $donor->user->badges()->pluck('badges.id'))
            ->get();

        foreach ($badgesToAward as $badge) {
            $donor->user->badges()->attach($badge->id);
            // Optional: send a notification to the user about their new badge
        }
    }
}

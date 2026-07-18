<?php

namespace App\Jobs;

use App\Models\BloodRequest;
use App\Models\BloodDonor;
use App\Notifications\UrgentBloodRequestNotification;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class NotifyNearestDonorsJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(
        public BloodRequest $bloodRequest
    ) {}

    public function handle(): void
    {
        $compatibleBloodGroups = $this->bloodRequest->blood_group->canReceiveFrom();
        
        // Find donors in the same city, who are available, fit, and have a compatible blood type
        $donors = BloodDonor::query()
            ->with('user')
            ->available()
            ->whereIn('blood_group', array_map(fn ($bg) => $bg->value, $compatibleBloodGroups))
            ->whereHas('user', function ($q) {
                $q->where('city', $this->bloodRequest->city);
            })
            ->get();

        foreach ($donors as $donor) {
            if ($donor->user) {
                $donor->user->notify(new UrgentBloodRequestNotification($this->bloodRequest));
            }
        }
    }
}

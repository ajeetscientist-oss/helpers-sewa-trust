<?php

namespace App\Observers;

use App\Models\BloodRequest;
use App\Enums\BloodRequestStatus;
use App\Enums\Urgency;
use App\Jobs\NotifyNearestDonorsJob;

class BloodRequestObserver
{
    public function updated(BloodRequest $bloodRequest): void
    {
        // When a request is verified (status changes to OPEN) and is CRITICAL/HIGH, notify nearby donors
        if ($bloodRequest->wasChanged('status') && $bloodRequest->status === BloodRequestStatus::OPEN) {
            if (in_array($bloodRequest->urgency, [Urgency::CRITICAL, Urgency::HIGH])) {
                dispatch(new NotifyNearestDonorsJob($bloodRequest));
            }
        }
    }
    
    public function created(BloodRequest $bloodRequest): void
    {
        // If created as OPEN (e.g. by admin)
        if ($bloodRequest->status === BloodRequestStatus::OPEN) {
            if (in_array($bloodRequest->urgency, [Urgency::CRITICAL, Urgency::HIGH])) {
                dispatch(new NotifyNearestDonorsJob($bloodRequest));
            }
        }
    }
}

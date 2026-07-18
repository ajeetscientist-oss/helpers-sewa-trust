<?php

namespace App\Events;

use App\Models\BloodDonor;
use Illuminate\Foundation\Events\Dispatchable;
use Illuminate\Queue\SerializesModels;

class DonationCompleted
{
    use Dispatchable, SerializesModels;

    public function __construct(
        public BloodDonor $donor
    ) {}
}

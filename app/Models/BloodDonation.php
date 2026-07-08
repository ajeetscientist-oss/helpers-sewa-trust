<?php

namespace App\Models;

use App\Enums\BloodComponent;
use App\Enums\BloodGroup;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloodDonation extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'donor_id',
        'blood_camp_id',
        'blood_request_id',
        'blood_group',
        'component',
        'units',
        'donation_date',
        'donation_center',
        'certificate_number',
        'notes',
    ];

    protected $casts = [
        'blood_group' => BloodGroup::class,
        'component' => BloodComponent::class,
        'donation_date' => 'date',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(BloodDonor::class, 'donor_id');
    }

    public function camp(): BelongsTo
    {
        return $this->belongsTo(BloodCamp::class, 'blood_camp_id');
    }

    public function request(): BelongsTo
    {
        return $this->belongsTo(BloodRequest::class, 'blood_request_id');
    }
}

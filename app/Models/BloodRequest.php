<?php

namespace App\Models;

use App\Enums\BloodComponent;
use App\Enums\BloodGroup;
use App\Enums\BloodRequestStatus;
use App\Enums\Urgency;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class BloodRequest extends Model
{
    use HasFactory, HasUuid, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['status', 'units_required', 'urgency'])
            ->logOnlyDirty();
    }

    protected $fillable = [
        'requested_by',
        'patient_name',
        'patient_age',
        'blood_group',
        'component',
        'units_required',
        'hospital_name',
        'hospital_address',
        'city',
        'district',
        'state',
        'contact_name',
        'contact_phone',
        'required_before',
        'urgency',
        'status',
        'verified_by',
        'verified_at',
        'notes',
    ];

    protected $casts = [
        'blood_group' => BloodGroup::class,
        'component' => BloodComponent::class,
        'urgency' => Urgency::class,
        'status' => BloodRequestStatus::class,
        'required_before' => 'datetime',
        'verified_at' => 'datetime',
    ];

    public function requestedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'requested_by');
    }

    public function verifiedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isActive(): bool
    {
        return $this->status === BloodRequestStatus::OPEN
            && $this->required_before->isFuture();
    }

    public function scopeActive($query)
    {
        return $query->where('status', BloodRequestStatus::OPEN)
            ->where('required_before', '>', now());
    }

    public function scopeByCity($query, string $city)
    {
        return $query->where('city', $city);
    }

    public function scopeByBloodGroup($query, BloodGroup $bloodGroup)
    {
        return $query->where('blood_group', $bloodGroup);
    }

    public function scopeEmergency($query)
    {
        return $query->where('urgency', Urgency::CRITICAL);
    }
}

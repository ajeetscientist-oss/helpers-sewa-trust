<?php

namespace App\Models;

use App\Enums\BloodGroup;
use App\Enums\HealthStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class BloodDonor extends Model
{
    use HasFactory, HasUuid, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['blood_group', 'is_available', 'health_status', 'total_donations'])
            ->logOnlyDirty();
    }

    protected $fillable = [
        'user_id',
        'blood_group',
        'last_donation_date',
        'total_donations',
        'weight_kg',
        'is_available',
        'health_status',
        'health_notes',
        'latitude',
        'longitude',
        'can_donate_after',
    ];

    protected $casts = [
        'blood_group' => BloodGroup::class,
        'health_status' => HealthStatus::class,
        'last_donation_date' => 'date',
        'can_donate_after' => 'date',
        'is_available' => 'boolean',
        'weight_kg' => 'decimal:2',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(BloodDonation::class, 'donor_id');
    }

    public function canDonate(): bool
    {
        return $this->is_available
            && $this->health_status->canDonate()
            && ($this->can_donate_after === null || $this->can_donate_after->isPast());
    }

    public function scopeAvailable($query)
    {
        return $query->where('is_available', true)
            ->where('health_status', HealthStatus::FIT)
            ->where(function ($q) {
                $q->whereNull('can_donate_after')
                    ->orWhere('can_donate_after', '<=', now());
            });
    }

    public function scopeByBloodGroup($query, BloodGroup $bloodGroup)
    {
        return $query->where('blood_group', $bloodGroup);
    }

    public function scopeByCity($query, string $city)
    {
        return $query->whereHas('user', fn ($q) => $q->where('city', $city));
    }

    public function scopeByDistrict($query, string $district)
    {
        return $query->whereHas('user', fn ($q) => $q->where('district', $district));
    }

    /**
     * Scope a query to find donors within a specified radius using the Haversine formula.
     *
     * @param  \Illuminate\Database\Eloquent\Builder  $query
     * @param  float  $latitude
     * @param  float  $longitude
     * @param  float  $radiusKm
     * @return \Illuminate\Database\Eloquent\Builder
     */
    public function scopeCloseTo($query, float $latitude, float $longitude, float $radiusKm = 15)
    {
        return $query->selectRaw("*, (
            6371 * acos(
                cos(radians(?)) * cos(radians(latitude)) *
                cos(radians(longitude) - radians(?)) +
                sin(radians(?)) * sin(radians(latitude))
            )
        ) AS distance", [$latitude, $longitude, $latitude])
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->having('distance', '<=', $radiusKm)
            ->orderBy('distance');
    }
}

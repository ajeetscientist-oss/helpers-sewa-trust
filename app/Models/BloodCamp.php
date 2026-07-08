<?php

namespace App\Models;

use App\Enums\CampStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class BloodCamp extends Model
{
    use HasFactory, HasUuid, HasSlug, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'organizer',
        'venue',
        'address',
        'city',
        'district',
        'state',
        'date',
        'start_time',
        'end_time',
        'max_donors',
        'registered_count',
        'actual_donors',
        'status',
        'contact_name',
        'contact_phone',
        'featured_image',
        'created_by',
    ];

    protected $casts = [
        'status' => CampStatus::class,
        'date' => 'date',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(BloodCampRegistration::class);
    }

    public function donations(): HasMany
    {
        return $this->hasMany(BloodDonation::class);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', CampStatus::UPCOMING)
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date');
    }

    public function scopeByCity($query, string $city)
    {
        return $query->where('city', $city);
    }

    public function isFull(): bool
    {
        return $this->max_donors !== null
            && $this->registered_count >= $this->max_donors;
    }
}

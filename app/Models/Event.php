<?php

namespace App\Models;

use App\Enums\EventType;
use App\Enums\Pillar;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Event extends Model
{
    use HasFactory, HasUuid, HasSlug, SoftDeletes;

    protected $fillable = [
        'title',
        'slug',
        'description',
        'venue',
        'address',
        'city',
        'date',
        'start_time',
        'end_time',
        'type',
        'pillar',
        'max_participants',
        'registered_count',
        'status',
        'featured_image',
        'created_by',
    ];

    protected $casts = [
        'type' => EventType::class,
        'pillar' => Pillar::class,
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

    public function galleryAlbums(): HasMany
    {
        return $this->hasMany(GalleryAlbum::class);
    }

    public function scopeUpcoming($query)
    {
        return $query->where('status', 'upcoming')
            ->where('date', '>=', now()->toDateString())
            ->orderBy('date');
    }

    public function scopeByPillar($query, Pillar $pillar)
    {
        return $query->where('pillar', $pillar);
    }

    public function scopeByType($query, EventType $type)
    {
        return $query->where('type', $type);
    }

    public function scopeByCity($query, string $city)
    {
        return $query->where('city', $city);
    }

    public function isFull(): bool
    {
        return $this->max_participants !== null
            && $this->registered_count >= $this->max_participants;
    }
}

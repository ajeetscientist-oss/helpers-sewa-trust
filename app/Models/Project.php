<?php

namespace App\Models;

use App\Enums\Pillar;
use App\Enums\ProjectCategory;
use App\Enums\ProjectStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Project extends Model
{
    use HasFactory, HasUuid, HasSlug, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'status', 'budget', 'raised_amount'])
            ->logOnlyDirty();
    }

    protected $fillable = [
        'title',
        'slug',
        'pillar',
        'category',
        'description',
        'budget',
        'spent',
        'beneficiaries_count',
        'start_date',
        'end_date',
        'status',
        'location',
        'coordinator_id',
        'featured_image',
        'created_by',
    ];

    protected $casts = [
        'pillar' => Pillar::class,
        'category' => ProjectCategory::class,
        'status' => ProjectStatus::class,
        'budget' => 'decimal:2',
        'spent' => 'decimal:2',
        'start_date' => 'date',
        'end_date' => 'date',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function coordinator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'coordinator_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function updates(): HasMany
    {
        return $this->hasMany(ProjectUpdate::class)->latest();
    }

    public function galleryAlbums(): HasMany
    {
        return $this->hasMany(GalleryAlbum::class);
    }

    public function testimonials(): HasMany
    {
        return $this->hasMany(Testimonial::class);
    }

    public function getBudgetUsedPercentAttribute(): float
    {
        if (!$this->budget || $this->budget <= 0) {
            return 0;
        }

        return min(100, round(($this->spent / $this->budget) * 100, 1));
    }

    public function scopeActive($query)
    {
        return $query->where('status', ProjectStatus::ACTIVE);
    }

    public function scopeByPillar($query, Pillar $pillar)
    {
        return $query->where('pillar', $pillar);
    }

    public function scopeByCategory($query, ProjectCategory $category)
    {
        return $query->where('category', $category);
    }

    public function scopeFeatured($query)
    {
        return $query->active()->orderByDesc('beneficiaries_count')->limit(6);
    }
}

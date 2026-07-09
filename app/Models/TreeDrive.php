<?php

namespace App\Models;

use App\Enums\TreeDriveStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class TreeDrive extends Model
{
    use HasFactory, HasUuid, HasSlug, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['title', 'status', 'planted_count'])
            ->logOnlyDirty();
    }

    protected $fillable = [
        'title',
        'slug',
        'description',
        'location',
        'date',
        'target_trees',
        'planted_count',
        'status',
        'banner_image',
    ];

    protected $casts = [
        'status' => TreeDriveStatus::class,
        'date' => 'date',
        'target_trees' => 'integer',
        'planted_count' => 'integer',
    ];

    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('title')
            ->saveSlugsTo('slug');
    }

    public function plantedTrees(): HasMany
    {
        return $this->hasMany(PlantedTree::class);
    }

    public function getPlantedPercentAttribute(): float
    {
        if ($this->target_trees <= 0) {
            return 0;
        }

        return min(100, round(($this->planted_count / $this->target_trees) * 100, 1));
    }
}

<?php

namespace App\Models;

use App\Enums\TreeStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class PlantedTree extends Model
{
    use HasFactory, HasUuid, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['species', 'status', 'sponsored_by_id'])
            ->logOnlyDirty();
    }

    protected $fillable = [
        'tree_drive_id',
        'sponsored_by_id',
        'species',
        'latitude',
        'longitude',
        'status',
        'planted_date',
    ];

    protected $casts = [
        'status' => TreeStatus::class,
        'planted_date' => 'date',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function treeDrive(): BelongsTo
    {
        return $this->belongsTo(TreeDrive::class);
    }

    public function sponsor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'sponsored_by_id');
    }
}

<?php

namespace App\Models;

use App\Enums\VolunteerAvailability;
use App\Enums\VolunteerStatus;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Volunteer extends Model
{
    use HasFactory, HasUuid, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['skills', 'availability', 'total_hours', 'status'])
            ->logOnlyDirty();
    }

    protected $fillable = [
        'user_id',
        'skills',
        'availability',
        'total_hours',
        'total_tasks',
        'status',
        'joined_at',
        'bio',
    ];

    protected $casts = [
        'skills' => 'array',
        'availability' => VolunteerAvailability::class,
        'status' => VolunteerStatus::class,
        'joined_at' => 'date',
        'total_hours' => 'decimal:2',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function tasks(): HasMany
    {
        return $this->hasMany(VolunteerTask::class);
    }

    public function attendance(): HasMany
    {
        return $this->hasMany(VolunteerAttendance::class);
    }

    public function scopeActive($query)
    {
        return $query->where('status', VolunteerStatus::ACTIVE);
    }

    public function scopeBySkill($query, string $skill)
    {
        return $query->whereJsonContains('skills', $skill);
    }

    public function isActive(): bool
    {
        return $this->status === VolunteerStatus::ACTIVE;
    }
}

<?php

namespace App\Models;

use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerTask extends Model
{
    use HasFactory, HasUuid;

    protected $fillable = [
        'title',
        'description',
        'volunteer_id',
        'assigned_by',
        'project_id',
        'event_id',
        'start_date',
        'end_date',
        'hours_logged',
        'status',
        'rating',
        'feedback',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'hours_logged' => 'decimal:2',
    ];

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function assignedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function scopePending($query)
    {
        return $query->whereIn('status', ['assigned', 'in_progress']);
    }

    public function scopeCompleted($query)
    {
        return $query->where('status', 'completed');
    }
}

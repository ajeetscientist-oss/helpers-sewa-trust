<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VolunteerAttendance extends Model
{
    use HasFactory;

    protected $table = 'volunteer_attendance';

    protected $fillable = [
        'volunteer_id',
        'event_id',
        'check_in',
        'check_out',
        'hours',
        'location',
    ];

    protected $casts = [
        'check_in' => 'datetime',
        'check_out' => 'datetime',
        'hours' => 'decimal:2',
    ];

    public function volunteer(): BelongsTo
    {
        return $this->belongsTo(Volunteer::class);
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    public function calculateHours(): float
    {
        if ($this->check_out === null) {
            return 0;
        }

        return round($this->check_in->diffInMinutes($this->check_out) / 60, 2);
    }
}

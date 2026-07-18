<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class BloodCamp extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    protected $fillable = [
        'name',
        'organizer_name',
        'description',
        'camp_date',
        'start_time',
        'end_time',
        'venue_name',
        'address',
        'city',
        'district',
        'state',
        'pincode',
        'latitude',
        'longitude',
        'contact_name',
        'contact_phone',
        'contact_email',
        'status',
        'target_donors',
        'actual_donors',
        'units_collected',
        'created_by',
    ];

    protected $casts = [
        'camp_date' => 'date',
        'start_time' => 'datetime:H:i',
        'end_time' => 'datetime:H:i',
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function attendees(): BelongsToMany
    {
        return $this->belongsToMany(BloodDonor::class, 'blood_camp_donor')
            ->withPivot('checked_in_at', 'units_donated')
            ->withTimestamps();
    }
}

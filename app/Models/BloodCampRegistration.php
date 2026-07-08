<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BloodCampRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'blood_camp_id',
        'user_id',
        'blood_group',
        'status',
        'donated_at',
    ];

    protected $casts = [
        'donated_at' => 'datetime',
    ];

    public function camp(): BelongsTo
    {
        return $this->belongsTo(BloodCamp::class, 'blood_camp_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}

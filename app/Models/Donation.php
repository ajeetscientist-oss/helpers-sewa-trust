<?php

namespace App\Models;

use App\Enums\DonationStatus;
use App\Enums\PaymentMethod;
use App\Traits\HasUuid;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Models\Concerns\LogsActivity;
use Spatie\Activitylog\Support\LogOptions;

class Donation extends Model
{
    use HasFactory, HasUuid, SoftDeletes, LogsActivity;

    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly(['amount', 'status', 'payment_method'])
            ->logOnlyDirty();
    }

    protected $fillable = [
        'donor_id',
        'campaign_id',
        'amount',
        'currency',
        'payment_method',
        'transaction_id',
        'gateway_response',
        'status',
        'receipt_number',
        'is_anonymous',
        'donor_name',
        'donor_email',
        'donor_phone',
        'donor_pan',
        'certificate_80g',
        'notes',
        'donated_at',
    ];

    protected $casts = [
        'payment_method' => PaymentMethod::class,
        'status' => DonationStatus::class,
        'gateway_response' => 'array',
        'amount' => 'decimal:2',
        'is_anonymous' => 'boolean',
        'donated_at' => 'datetime',
    ];

    public function donor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'donor_id');
    }

    public function campaign(): BelongsTo
    {
        return $this->belongsTo(Campaign::class);
    }

    public function scopeSuccessful($query)
    {
        return $query->where('status', DonationStatus::SUCCESS);
    }

    public function scopeRecent($query, int $days = 30)
    {
        return $query->where('donated_at', '>=', now()->subDays($days));
    }

    public function isSuccessful(): bool
    {
        return $this->status === DonationStatus::SUCCESS;
    }

    public function getDisplayNameAttribute(): string
    {
        return $this->is_anonymous ? 'गुमनाम दानकर्ता' : $this->donor_name;
    }
}

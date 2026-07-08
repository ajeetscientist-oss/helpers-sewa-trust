<?php

namespace App\Enums;

enum BloodRequestStatus: string
{
    case PENDING = 'pending';
    case PARTIALLY_FULFILLED = 'partially_fulfilled';
    case FULFILLED = 'fulfilled';
    case EXPIRED = 'expired';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'प्रतीक्षारत (Pending)',
            self::PARTIALLY_FULFILLED => 'आंशिक पूर्ण (Partially Fulfilled)',
            self::FULFILLED => 'पूर्ण (Fulfilled)',
            self::EXPIRED => 'समाप्त (Expired)',
            self::CANCELLED => 'रद्द (Cancelled)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'yellow',
            self::PARTIALLY_FULFILLED => 'blue',
            self::FULFILLED => 'green',
            self::EXPIRED => 'gray',
            self::CANCELLED => 'red',
        };
    }
}

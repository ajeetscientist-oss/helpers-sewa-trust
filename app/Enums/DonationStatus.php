<?php

namespace App\Enums;

enum DonationStatus: string
{
    case PENDING = 'pending';
    case SUCCESS = 'success';
    case FAILED = 'failed';
    case REFUNDED = 'refunded';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'प्रक्रियाधीन (Pending)',
            self::SUCCESS => 'सफल (Success)',
            self::FAILED => 'असफल (Failed)',
            self::REFUNDED => 'वापसी (Refunded)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'yellow',
            self::SUCCESS => 'green',
            self::FAILED => 'red',
            self::REFUNDED => 'blue',
        };
    }
}

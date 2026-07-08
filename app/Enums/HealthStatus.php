<?php

namespace App\Enums;

enum HealthStatus: string
{
    case FIT = 'fit';
    case UNFIT = 'unfit';
    case TEMPORARY_UNFIT = 'temporary_unfit';

    public function label(): string
    {
        return match ($this) {
            self::FIT => 'स्वस्थ (Fit)',
            self::UNFIT => 'अयोग्य (Unfit)',
            self::TEMPORARY_UNFIT => 'अस्थायी अयोग्य (Temporary Unfit)',
        };
    }

    public function canDonate(): bool
    {
        return $this === self::FIT;
    }
}

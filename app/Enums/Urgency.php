<?php

namespace App\Enums;

enum Urgency: string
{
    case NORMAL = 'normal';
    case URGENT = 'urgent';
    case CRITICAL = 'critical';

    public function label(): string
    {
        return match ($this) {
            self::NORMAL => 'सामान्य (Normal)',
            self::URGENT => 'अत्यावश्यक (Urgent)',
            self::CRITICAL => 'आपातकालीन (Critical)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::NORMAL => 'green',
            self::URGENT => 'orange',
            self::CRITICAL => 'red',
        };
    }

    public function badgeClass(): string
    {
        return match ($this) {
            self::NORMAL => 'badge--success',
            self::URGENT => 'badge--warning',
            self::CRITICAL => 'badge--danger',
        };
    }
}

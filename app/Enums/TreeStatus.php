<?php

namespace App\Enums;

enum TreeStatus: string
{
    case SAPLING = 'sapling';
    case HEALTHY = 'healthy';
    case NEEDS_CARE = 'needs_care';
    case DEAD = 'dead';

    public function label(): string
    {
        return match ($this) {
            self::SAPLING => 'पौधा (Sapling)',
            self::HEALTHY => 'स्वस्थ (Healthy)',
            self::NEEDS_CARE => 'देखभाल की आवश्यकता (Needs Care)',
            self::DEAD => 'सूख गया (Dead)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SAPLING => 'blue',
            self::HEALTHY => 'green',
            self::NEEDS_CARE => 'warning',
            self::DEAD => 'danger',
        };
    }
}

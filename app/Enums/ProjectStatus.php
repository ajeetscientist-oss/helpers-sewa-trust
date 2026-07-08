<?php

namespace App\Enums;

enum ProjectStatus: string
{
    case PLANNED = 'planned';
    case ACTIVE = 'active';
    case COMPLETED = 'completed';
    case ON_HOLD = 'on_hold';

    public function label(): string
    {
        return match ($this) {
            self::PLANNED => 'नियोजित (Planned)',
            self::ACTIVE => 'सक्रिय (Active)',
            self::COMPLETED => 'पूर्ण (Completed)',
            self::ON_HOLD => 'स्थगित (On Hold)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PLANNED => 'blue',
            self::ACTIVE => 'green',
            self::COMPLETED => 'gray',
            self::ON_HOLD => 'yellow',
        };
    }
}

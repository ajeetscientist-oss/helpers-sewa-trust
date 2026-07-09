<?php

namespace App\Enums;

enum TreeDriveStatus: string
{
    case PLANNED = 'planned';
    case ACTIVE = 'active';
    case COMPLETED = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PLANNED => 'योजनाबद्ध (Planned)',
            self::ACTIVE => 'सक्रिय (Active)',
            self::COMPLETED => 'पूर्ण (Completed)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PLANNED => 'blue',
            self::ACTIVE => 'green',
            self::COMPLETED => 'gray',
        };
    }
}

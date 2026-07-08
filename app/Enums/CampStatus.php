<?php

namespace App\Enums;

enum CampStatus: string
{
    case UPCOMING = 'upcoming';
    case ONGOING = 'ongoing';
    case COMPLETED = 'completed';
    case CANCELLED = 'cancelled';

    public function label(): string
    {
        return match ($this) {
            self::UPCOMING => 'आगामी (Upcoming)',
            self::ONGOING => 'चल रहा है (Ongoing)',
            self::COMPLETED => 'पूर्ण (Completed)',
            self::CANCELLED => 'रद्द (Cancelled)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::UPCOMING => 'blue',
            self::ONGOING => 'green',
            self::COMPLETED => 'gray',
            self::CANCELLED => 'red',
        };
    }
}

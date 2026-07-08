<?php

namespace App\Enums;

enum VolunteerAvailability: string
{
    case WEEKDAYS = 'weekdays';
    case WEEKENDS = 'weekends';
    case ANYTIME = 'anytime';
    case ON_CALL = 'on_call';

    public function label(): string
    {
        return match ($this) {
            self::WEEKDAYS => 'कार्यदिवस (Weekdays)',
            self::WEEKENDS => 'सप्ताहांत (Weekends)',
            self::ANYTIME => 'कभी भी (Anytime)',
            self::ON_CALL => 'आवश्यकतानुसार (On Call)',
        };
    }
}

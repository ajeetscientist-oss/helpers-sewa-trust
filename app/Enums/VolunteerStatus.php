<?php

namespace App\Enums;

enum VolunteerStatus: string
{
    case PENDING = 'pending';
    case ACTIVE = 'active';
    case INACTIVE = 'inactive';
    case SUSPENDED = 'suspended';

    public function label(): string
    {
        return match ($this) {
            self::PENDING => 'लंबित (Pending)',
            self::ACTIVE => 'सक्रिय (Active)',
            self::INACTIVE => 'निष्क्रिय (Inactive)',
            self::SUSPENDED => 'निलंबित (Suspended)',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PENDING => 'yellow',
            self::ACTIVE => 'green',
            self::INACTIVE => 'gray',
            self::SUSPENDED => 'red',
        };
    }
}

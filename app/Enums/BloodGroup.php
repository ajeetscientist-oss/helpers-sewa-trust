<?php

namespace App\Enums;

enum BloodGroup: string
{
    case A_POSITIVE = 'A+';
    case A_NEGATIVE = 'A-';
    case B_POSITIVE = 'B+';
    case B_NEGATIVE = 'B-';
    case AB_POSITIVE = 'AB+';
    case AB_NEGATIVE = 'AB-';
    case O_POSITIVE = 'O+';
    case O_NEGATIVE = 'O-';

    public function label(): string
    {
        return $this->value;
    }

    public function hindiLabel(): string
    {
        return match ($this) {
            self::A_POSITIVE => 'ए पॉजिटिव (A+)',
            self::A_NEGATIVE => 'ए नेगेटिव (A-)',
            self::B_POSITIVE => 'बी पॉजिटिव (B+)',
            self::B_NEGATIVE => 'बी नेगेटिव (B-)',
            self::AB_POSITIVE => 'एबी पॉजिटिव (AB+)',
            self::AB_NEGATIVE => 'एबी नेगेटिव (AB-)',
            self::O_POSITIVE => 'ओ पॉजिटिव (O+)',
            self::O_NEGATIVE => 'ओ नेगेटिव (O-)',
        };
    }

    public function canDonateTo(): array
    {
        return match ($this) {
            self::O_NEGATIVE => self::cases(),
            self::O_POSITIVE => [self::O_POSITIVE, self::A_POSITIVE, self::B_POSITIVE, self::AB_POSITIVE],
            self::A_NEGATIVE => [self::A_NEGATIVE, self::A_POSITIVE, self::AB_NEGATIVE, self::AB_POSITIVE],
            self::A_POSITIVE => [self::A_POSITIVE, self::AB_POSITIVE],
            self::B_NEGATIVE => [self::B_NEGATIVE, self::B_POSITIVE, self::AB_NEGATIVE, self::AB_POSITIVE],
            self::B_POSITIVE => [self::B_POSITIVE, self::AB_POSITIVE],
            self::AB_NEGATIVE => [self::AB_NEGATIVE, self::AB_POSITIVE],
            self::AB_POSITIVE => [self::AB_POSITIVE],
        };
    }

    public function canReceiveFrom(): array
    {
        return match ($this) {
            self::AB_POSITIVE => self::cases(),
            self::AB_NEGATIVE => [self::O_NEGATIVE, self::A_NEGATIVE, self::B_NEGATIVE, self::AB_NEGATIVE],
            self::A_POSITIVE => [self::O_NEGATIVE, self::O_POSITIVE, self::A_NEGATIVE, self::A_POSITIVE],
            self::A_NEGATIVE => [self::O_NEGATIVE, self::A_NEGATIVE],
            self::B_POSITIVE => [self::O_NEGATIVE, self::O_POSITIVE, self::B_NEGATIVE, self::B_POSITIVE],
            self::B_NEGATIVE => [self::O_NEGATIVE, self::B_NEGATIVE],
            self::O_POSITIVE => [self::O_NEGATIVE, self::O_POSITIVE],
            self::O_NEGATIVE => [self::O_NEGATIVE],
        };
    }
}

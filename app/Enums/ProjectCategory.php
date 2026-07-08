<?php

namespace App\Enums;

enum ProjectCategory: string
{
    case EDUCATION = 'education';
    case HEALTH = 'health';
    case FOOD = 'food';
    case WOMEN = 'women';
    case ENVIRONMENT = 'environment';
    case DISASTER = 'disaster';
    case LIVELIHOOD = 'livelihood';

    public function label(): string
    {
        return match ($this) {
            self::EDUCATION => 'शिक्षा (Education)',
            self::HEALTH => 'स्वास्थ्य (Health)',
            self::FOOD => 'खाद्य वितरण (Food Distribution)',
            self::WOMEN => 'महिला सशक्तिकरण (Women Empowerment)',
            self::ENVIRONMENT => 'पर्यावरण (Environment)',
            self::DISASTER => 'आपदा राहत (Disaster Relief)',
            self::LIVELIHOOD => 'आजीविका (Livelihood)',
        };
    }

    public function pillar(): Pillar
    {
        return match ($this) {
            self::HEALTH, self::WOMEN, self::ENVIRONMENT, self::DISASTER, self::LIVELIHOOD => Pillar::SEVA,
            self::EDUCATION, self::FOOD => Pillar::SAHAYOG,
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::EDUCATION => '📚',
            self::HEALTH => '🏥',
            self::FOOD => '🍱',
            self::WOMEN => '👩‍💼',
            self::ENVIRONMENT => '🌱',
            self::DISASTER => '🚨',
            self::LIVELIHOOD => '💼',
        };
    }
}

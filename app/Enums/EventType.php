<?php

namespace App\Enums;

enum EventType: string
{
    case BLOOD_CAMP = 'blood_camp';
    case PLANTATION = 'plantation';
    case MEDICAL_CAMP = 'medical_camp';
    case AWARENESS = 'awareness';
    case COMMUNITY = 'community';
    case SPIRITUAL = 'spiritual';
    case FOOD_DRIVE = 'food_drive';
    case TRAINING = 'training';

    public function label(): string
    {
        return match ($this) {
            self::BLOOD_CAMP => 'रक्तदान शिविर (Blood Camp)',
            self::PLANTATION => 'वृक्षारोपण (Plantation)',
            self::MEDICAL_CAMP => 'स्वास्थ्य शिविर (Medical Camp)',
            self::AWARENESS => 'जागरूकता अभियान (Awareness Campaign)',
            self::COMMUNITY => 'सामुदायिक कार्यक्रम (Community Program)',
            self::SPIRITUAL => 'आध्यात्मिक कार्यक्रम (Spiritual Event)',
            self::FOOD_DRIVE => 'भोजन वितरण (Food Drive)',
            self::TRAINING => 'प्रशिक्षण (Training)',
        };
    }

    public function pillar(): Pillar
    {
        return match ($this) {
            self::BLOOD_CAMP, self::MEDICAL_CAMP => Pillar::SEVA,
            self::PLANTATION, self::AWARENESS, self::COMMUNITY, self::SPIRITUAL, self::FOOD_DRIVE, self::TRAINING => Pillar::SAHABHAGITA,
        };
    }
}

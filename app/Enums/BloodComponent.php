<?php

namespace App\Enums;

enum BloodComponent: string
{
    case WHOLE_BLOOD = 'whole_blood';
    case PLASMA = 'plasma';
    case PLATELETS = 'platelets';
    case RBC = 'rbc';
    case WBC = 'wbc';

    public function label(): string
    {
        return match ($this) {
            self::WHOLE_BLOOD => 'सम्पूर्ण रक्त (Whole Blood)',
            self::PLASMA => 'प्लाज़्मा (Plasma)',
            self::PLATELETS => 'प्लेटलेट्स (Platelets)',
            self::RBC => 'लाल रक्त कोशिकाएँ (RBC)',
            self::WBC => 'श्वेत रक्त कोशिकाएँ (WBC)',
        };
    }
}

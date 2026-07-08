<?php

namespace App\Enums;

enum Pillar: string
{
    case SEVA = 'seva';
    case SAHABHAGITA = 'sahabhagita';
    case SAHAYOG = 'sahayog';
    case VISHWAS = 'vishwas';

    public function label(): string
    {
        return match ($this) {
            self::SEVA => 'सेवा (Services)',
            self::SAHABHAGITA => 'सहभागिता (Engagement)',
            self::SAHAYOG => 'सहयोग (Support)',
            self::VISHWAS => 'विश्वास (Trust & Transparency)',
        };
    }

    public function icon(): string
    {
        return match ($this) {
            self::SEVA => '🤲',
            self::SAHABHAGITA => '🤝',
            self::SAHAYOG => '💝',
            self::VISHWAS => '🏛️',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::SEVA => '#C62828',
            self::SAHABHAGITA => '#1565C0',
            self::SAHAYOG => '#2E7D32',
            self::VISHWAS => '#E65100',
        };
    }

    public function description(): string
    {
        return match ($this) {
            self::SEVA => 'रक्तदान, आपदा प्रबंधन, आजीविका, महिला सशक्तिकरण, पर्यावरण',
            self::SAHABHAGITA => 'स्वयंसेवा, सामाजिक गतिविधियाँ, कार्यक्रम, आध्यात्मिकता',
            self::SAHAYOG => 'दान, धन संग्रह, परियोजनाएँ',
            self::VISHWAS => 'समाचार, गैलरी, रिपोर्ट, प्रभाव डैशबोर्ड, वार्षिक रिपोर्ट',
        };
    }
}

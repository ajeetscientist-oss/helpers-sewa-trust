<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case UPI = 'upi';
    case CARD = 'card';
    case NETBANKING = 'netbanking';
    case ONLINE = 'online';
    case CASH = 'cash';
    case CHEQUE = 'cheque';

    public function label(): string
    {
        return match ($this) {
            self::UPI => 'UPI',
            self::CARD => 'कार्ड (Card)',
            self::NETBANKING => 'नेट बैंकिंग (Net Banking)',
            self::ONLINE => 'ऑनलाइन (Online)',
            self::CASH => 'नकद (Cash)',
            self::CHEQUE => 'चेक (Cheque)',
        };
    }
}

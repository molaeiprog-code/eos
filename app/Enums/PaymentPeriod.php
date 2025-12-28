<?php

namespace App\Enums;

enum PaymentPeriod: string
{
    case MONTHLY = 'monthly';
    case QUARTERLY = 'quarterly';
    case YEARLY = 'yearly';
    case ONE_TIME = 'one_time';

    public function label(): string
    {
        return match($this) {
            self::MONTHLY => 'ماهانه',
            self::QUARTERLY => 'سه‌ماهه',
            self::YEARLY => 'سالانه',
            self::ONE_TIME => 'یک‌باره',
        };
    }

    public function days(): int
    {
        return match($this) {
            self::MONTHLY => 30,
            self::QUARTERLY => 90,
            self::YEARLY => 365,
            self::ONE_TIME => 0,
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

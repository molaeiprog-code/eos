<?php

namespace App\Enums;

enum AppointmentType: string
{
    case ONSITE = 'onsite';
    case REMOTE = 'remote';

    public function label(): string
    {
        return match($this) {
            self::ONSITE => 'حضوری',
            self::REMOTE => 'از راه دور',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::ONSITE => 'map-pin',
            self::REMOTE => 'wifi',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}

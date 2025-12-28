<?php

namespace App\Enums;

enum ContractStatus: string
{
    case ACTIVE = 'active';
    case EXPIRED = 'expired';
    case TERMINATED = 'terminated';
    case PENDING = 'pending';

    public function label(): string
    {
        return match($this) {
            self::ACTIVE => 'فعال',
            self::EXPIRED => 'منقضی شده',
            self::TERMINATED => 'فسخ شده',
            self::PENDING => 'در انتظار تایید',
        };
    }

    public function color(): string
    {
        return match($this) {
            self::ACTIVE => 'success',
            self::EXPIRED => 'warning',
            self::TERMINATED => 'danger',
            self::PENDING => 'secondary',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function activeStatuses(): array
    {
        return [self::ACTIVE->value];
    }

    public static function inactiveStatuses(): array
    {
        return [self::EXPIRED->value, self::TERMINATED->value];
    }
}

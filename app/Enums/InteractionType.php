<?php

namespace App\Enums;

enum InteractionType: string
{
    case CALL = 'call';
    case SMS = 'sms';
    case EMAIL = 'email';
    case TICKET = 'ticket';
    case NOTE = 'note';
    case APPOINTMENT = 'appointment';
    case PAYMENT = 'payment';
    case CONTRACT = 'contract';

    public function label(): string
    {
        return match($this) {
            self::CALL => 'تماس تلفنی',
            self::SMS => 'پیامک',
            self::EMAIL => 'ایمیل',
            self::TICKET => 'تیکت پشتیبانی',
            self::NOTE => 'یادداشت',
            self::APPOINTMENT => 'نوبت',
            self::PAYMENT => 'پرداخت',
            self::CONTRACT => 'قرارداد',
        };
    }

    public function icon(): string
    {
        return match($this) {
            self::CALL => 'phone',
            self::SMS => 'message-square',
            self::EMAIL => 'mail',
            self::TICKET => 'help-circle',
            self::NOTE => 'file-text',
            self::APPOINTMENT => 'calendar',
            self::PAYMENT => 'credit-card',
            self::CONTRACT => 'file-contract',
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return [
            self::CALL->value => self::CALL->label(),
            self::SMS->value => self::SMS->label(),
            self::EMAIL->value => self::EMAIL->label(),
            self::TICKET->value => self::TICKET->label(),
            self::NOTE->value => self::NOTE->label(),
            self::APPOINTMENT->value => self::APPOINTMENT->label(),
            self::PAYMENT->value => self::PAYMENT->label(),
            self::CONTRACT->value => self::CONTRACT->label(),
        ];
    }
}

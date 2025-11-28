<?php

namespace App\Enums;

enum PaymentMethod: string
{
    case CASH = 'cash';
    case CARD = 'card';
    case TRANSFER = 'transfer';
    case CHECK = 'check';
    case ONLINE = 'online';
    case CREDIT = 'credit';
    case INSTALLMENT = 'installment';
    case OTHER = 'other';

    public function label(): string
    {
        return match($this) {
            self::CASH => 'نقدی',
            self::CARD => 'کارت خوان',
            self::TRANSFER => 'حواله بانکی',
            self::CHECK => 'چک',
            self::ONLINE => 'درگاه آنلاین',
            self::CREDIT => 'اعتباری',
            self::INSTALLMENT => 'اقساط',
            self::OTHER => 'سایر'
        };
    }

    public static function toArray(): array
    {
        return array_map(fn($case) => [
            'value' => $case->value,
            'label' => $case->label()
        ], self::cases());
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return array_column(self::toArray(), 'label', 'value');
    }
}

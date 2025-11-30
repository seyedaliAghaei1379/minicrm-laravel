<?php

namespace App\Enums;

enum PaymentStatus: string
{
    case PENDING = 'pending';
    case PAID = 'paid';
    case PARTIAL = 'partial';
    case INSTALLMENT = 'installment';
    case FAILED = 'failed';
    case REFUNDED = 'refunded'; // ✅ اضافه شد

    public function label(): string
    {
        return match($this) {
            self::PENDING => 'در انتظار پرداخت',
            self::PAID => 'پرداخت شده',
            self::PARTIAL => 'پرداخت جزئی',
            self::INSTALLMENT => 'اقساطی',
            self::FAILED => 'ناموفق',
            self::REFUNDED => 'مرجوع شده', // ✅
        };
    }

    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    public static function labels(): array
    {
        return array_reduce(self::cases(), function ($carry, $case) {
            $carry[$case->value] = $case->label();
            return $carry;
        }, []);
    }
}

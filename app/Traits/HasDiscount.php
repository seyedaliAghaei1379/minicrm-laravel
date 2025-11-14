<?php

namespace App\Traits;

trait HasDiscount
{
    /**
     * اعمال تخفیف درصدی
     */
    public function applyPercentageDiscount(float $percentage): void
    {
        $basePrice = $this->getBasePrice();

        $this->discount_percentage = min(100, max(0, $percentage));
        $this->discount_amount = round(($basePrice * $this->discount_percentage) / 100, 2);
    }

    /**
     * اعمال تخفیف مبلغی
     */
    public function applyAmountDiscount(float $amount): void
    {
        $basePrice = $this->getBasePrice();

        $this->discount_amount = min($basePrice, max(0, $amount));
        $this->discount_percentage = $basePrice > 0
            ? round(($this->discount_amount / $basePrice) * 100, 2)
            : 0;
    }

    /**
     * حذف تخفیف
     */
    public function removeDiscount(): void
    {
        $this->discount_amount = 0;
        $this->discount_percentage = 0;
    }

    /**
     * محاسبه قیمت بعد از تخفیف
     */
    public function getPriceAfterDiscount(): float
    {
        return round($this->getBasePrice() - ($this->discount_amount ?? 0), 2);
    }

    /**
     * دریافت قیمت پایه (override در Model)
     */
    protected function getBasePrice(): float
    {
        return $this->price ?? $this->unit_price ?? $this->total_price ?? 0;
    }

    /**
     * آیا تخفیف داره؟
     */
    public function hasDiscount(): bool
    {
        return ($this->discount_amount ?? 0) > 0;
    }

    /**
     * دریافت درصد تخفیف فرمت شده
     */
    public function getFormattedDiscountAttribute(): string
    {
        if (!$this->hasDiscount()) {
            return 'بدون تخفیف';
        }

        return $this->discount_percentage . '٪ (' .
            number_format($this->discount_amount, 0) . ' ریال)';
    }
}

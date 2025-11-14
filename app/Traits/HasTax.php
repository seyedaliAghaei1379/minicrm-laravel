<?php

namespace App\Traits;

trait HasTax
{
    /**
     * محاسبه مالیات
     */
    public function calculateTax(float $taxRate = null): float
    {
        $rate = $taxRate ?? $this->tax_rate ?? $this->getDefaultTaxRate();
        $taxableAmount = $this->getTaxableAmount();

        return round(($taxableAmount * $rate) / 100, 2);
    }

    /**
     * اعمال مالیات
     */
    public function applyTax(float $taxRate = null): void
    {
        $rate = $taxRate ?? $this->getDefaultTaxRate();

        $this->tax_rate = $rate;
        $this->tax_amount = $this->calculateTax($rate);
    }

    /**
     * دریافت مبلغ قابل مالیات (بعد از تخفیف)
     */
    protected function getTaxableAmount(): float
    {
        if (method_exists($this, 'getPriceAfterDiscount')) {
            return $this->getPriceAfterDiscount();
        }

        $basePrice = $this->price ?? $this->total_price ?? 0;
        $discount = $this->discount_amount ?? 0;

        return max(0, $basePrice - $discount);
    }

    /**
     * نرخ مالیات پیش‌فرض
     */
    protected function getDefaultTaxRate(): float
    {
        return config('app.default_tax_rate', 9); // 9% VAT ایران
    }

    /**
     * قیمت نهایی با مالیات
     */
    public function getPriceWithTax(): float
    {
        return round($this->getTaxableAmount() + ($this->tax_amount ?? 0), 2);
    }

    /**
     * آیا مالیات داره؟
     */
    public function hasTax(): bool
    {
        return ($this->tax_amount ?? 0) > 0;
    }

    /**
     * فرمت مالیات
     */
    public function getFormattedTaxAttribute(): string
    {
        if (!$this->hasTax()) {
            return 'بدون مالیات';
        }

        return $this->tax_rate . '٪ (' .
            number_format($this->tax_amount, 0) . ' ریال)';
    }
}

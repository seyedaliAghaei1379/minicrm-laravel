<?php

namespace App\Traits;

trait HasPricing
{
    /**
     * محاسبه قیمت نهایی (با تخفیف و مالیات)
     */
    public function calculateFinalPrice(): float
    {
        $price = $this->price ?? 0;
        $discount = $this->discount_amount ?? 0;
        $tax = $this->tax_amount ?? 0;

        return round(($price - $discount) + $tax, 2);
    }

    /**
     * محاسبه سود
     */
    public function calculateProfit(): float
    {
        $revenue = $this->total_price ?? $this->final_price ?? 0;
        $cost = $this->total_cost ?? 0;

        return round($revenue - $cost, 2);
    }

    /**
     * محاسبه حاشیه سود (درصد)
     */
    public function calculateProfitMargin(): float
    {
        $revenue = $this->total_price ?? $this->final_price ?? 0;

        if ($revenue == 0) {
            return 0;
        }

        $profit = $this->calculateProfit();
        return round(($profit / $revenue) * 100, 2);
    }

    /**
     * بروزرسانی محاسبات مالی
     */
    public function updateFinancialCalculations(): bool
    {
        if (property_exists($this, 'fillable') &&
            in_array('profit_margin', $this->fillable)) {

            $this->gross_profit = $this->calculateProfit();
            $this->profit_margin = $this->calculateProfitMargin();

            return $this->save();
        }

        return false;
    }

    /**
     * فرمت قیمت به ریال
     */
    public function formatPrice(float $amount): string
    {
        return number_format($amount, 0, '.', ',') . ' ریال';
    }

    /**
     * دریافت قیمت فرمت شده
     */
    public function getFormattedPriceAttribute(): string
    {
        return $this->formatPrice($this->price ?? 0);
    }

    /**
     * دریافت قیمت نهایی فرمت شده
     */
    public function getFormattedFinalPriceAttribute(): string
    {
        return $this->formatPrice($this->calculateFinalPrice());
    }
}

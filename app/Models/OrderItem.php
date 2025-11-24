<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class OrderItem extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'order_id',
        'product_id',
        'quantity',
        'unit_price',
        'total_price',
        'cost_price',
        'total_cost',
        'profit',
        'profit_margin',
        'discount_amount',
        'discount_percentage',
        'tax_rate',
        'tax_amount',
        'notes',
    ];

    protected $casts = [
        'quantity' => 'decimal:3',
        'unit_price' => 'decimal:2',
        'total_price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'total_cost' => 'decimal:2',
        'profit' => 'decimal:2',
        'profit_margin' => 'decimal:2',
        'discount_amount' => 'decimal:2',
        'discount_percentage' => 'decimal:2',
        'tax_rate' => 'decimal:2',
        'tax_amount' => 'decimal:2',
    ];

    // ==========================================
    // Relationships
    // ==========================================

    public function order()
    {
        return $this->belongsTo(Order::class);
    }

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // ==========================================
    // Helper Methods
    // ==========================================

    /**
     * محاسبه مبالغ آیتم
     */
    public function calculateTotals(): void
    {
        // محاسبه total_price
        $this->total_price = $this->quantity * $this->unit_price;

        // اعمال تخفیف
        if ($this->discount_percentage > 0) {
            $this->discount_amount = ($this->total_price * $this->discount_percentage) / 100;
        }

        // محاسبه مالیات
        if ($this->tax_rate > 0) {
            $priceAfterDiscount = $this->total_price - $this->discount_amount;
            $this->tax_amount = ($priceAfterDiscount * $this->tax_rate) / 100;
        }

        // محاسبه total_cost و سود
        if ($this->cost_price) {
            $this->total_cost = $this->quantity * $this->cost_price;

            // محاسبه سود (قیمت فروش - بهای تمام شده)
            $this->profit = $this->total_price - $this->total_cost;

            // محاسبه درصد سود
            $this->profit_margin = $this->total_price > 0
                ? round(($this->profit / $this->total_price) * 100, 2)
                : 0;
        }

        $this->save();
    }

    /**
     * محاسبه قیمت نهایی با احتساب تخفیف و مالیات
     */
    public function getFinalPriceAttribute(): float
    {
        return $this->total_price - $this->discount_amount + $this->tax_amount;
    }

    // ==========================================
    // Events
    // ==========================================

    protected static function booted()
    {
        static::saving(function ($item) {
            // محاسبه خودکار total_price
            $item->total_price = $item->quantity * $item->unit_price;

            // محاسبه تخفیف
            if ($item->discount_percentage > 0 && $item->discount_amount == 0) {
                $item->discount_amount = ($item->total_price * $item->discount_percentage) / 100;
            }

            // محاسبه مالیات
            if ($item->tax_rate > 0 && $item->tax_amount == 0) {
                $priceAfterDiscount = $item->total_price - $item->discount_amount;
                $item->tax_amount = ($priceAfterDiscount * $item->tax_rate) / 100;
            }
        });

        static::saved(function ($item) {
            // بروزرسانی مجموع سفارش
            $item->order->calculateTotals();
        });

        static::deleted(function ($item) {
            // بروزرسانی مجموع سفارش بعد از حذف
            $item->order->calculateTotals();
        });
    }
}

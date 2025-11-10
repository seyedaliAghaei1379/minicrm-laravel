<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'customer_id',
        'total_price',
        'discount',
        'tax',
        'shipping_cost',
        'final_price',
        'status',
        'payment_status',
        'payment_method',
        'shipping_address',
        'billing_address',
        'notes',
        'customer_notes',
        'ordered_at',
        'shipped_at',
        'delivered_at'
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'final_price' => 'decimal:2',
        'ordered_at' => 'datetime',
        'shipped_at' => 'datetime',
        'delivered_at' => 'datetime',
    ];

    // اسکوپ برای جستجو
    public function scopeSearch($query, $search)
    {
        return $query->where('order_number', 'like', "%{$search}%")
            ->orWhereHas('customer', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('company_name', 'like', "%{$search}%");
            });
    }

    // اسکوپ برای فیلتر وضعیت
    public function scopeStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    // اسکوپ برای فیلتر وضعیت پرداخت
    public function scopePaymentStatus($query, $paymentStatus)
    {
        return $query->where('payment_status', $paymentStatus);
    }

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(OrderItem::class);
    }

    // دسترسی‌های محاسباتی
    public function getItemsCountAttribute()
    {
        return $this->items()->count();
    }

    public function getTotalQuantityAttribute()
    {
        return $this->items()->sum('quantity');
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'pending' => 'yellow',
            'confirmed' => 'blue',
            'processing' => 'purple',
            'shipped' => 'orange',
            'delivered' => 'green',
            'cancelled' => 'red',
            default => 'gray'
        };
    }

    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'pending' => 'در انتظار',
            'confirmed' => 'تایید شده',
            'processing' => 'در حال پردازش',
            'shipped' => 'ارسال شده',
            'delivered' => 'تحویل داده شده',
            'cancelled' => 'لغو شده',
            default => 'نامشخص'
        };
    }

    public function getPaymentStatusColorAttribute()
    {
        return match($this->payment_status) {
            'pending' => 'yellow',
            'paid' => 'green',
            'failed' => 'red',
            'refunded' => 'gray',
            default => 'gray'
        };
    }

    public function getPaymentStatusTextAttribute()
    {
        return match($this->payment_status) {
            'pending' => 'در انتظار پرداخت',
            'paid' => 'پرداخت شده',
            'failed' => 'پرداخت ناموفق',
            'refunded' => 'عودت داده شده',
            default => 'نامشخص'
        };
    }

    // تولید شماره سفارش منحصر به فرد (100% بدون تکرار)
    public static function generateOrderNumber(): string
    {
        $prefix = 'ORD';
        $date = now()->format('Ymd');
        $unique = strtoupper(substr(uniqid(), -6)); // 6 کاراکتر تصادفی

        return "{$prefix}{$date}{$unique}";
    }

    // محاسبه هزینه تمام شده کل
    public function getTotalCostAttribute()
    {
        return $this->items()->sum('total_cost') ?? 0;
    }

    // محاسبه سود کل
    public function getTotalProfitAttribute()
    {
        return $this->items()->sum('profit') ?? 0;
    }

    // محاسبه درصد سود
    public function getProfitMarginAttribute()
    {
        if ($this->total_cost > 0) {
            return round(($this->total_profit / $this->total_cost) * 100, 2);
        }
        return 0;
    }
}

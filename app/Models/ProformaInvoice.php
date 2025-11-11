<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ProformaInvoice extends Model
{
    use HasFactory;

    protected $fillable = [
        'invoice_number',
        'customer_id',
        'total_price',
        'discount',
        'tax',
        'shipping_cost',
        'final_price',
        'payment_method',
        'shipping_address',
        'billing_address',
        'notes',
        'customer_notes',
        'valid_until',
        'status',
        'sent_at',
        'accepted_at',
        'converted_to_order_id' // اضافه کردن فیلد برای ردیابی سفارش ایجاد شده
    ];

    protected $casts = [
        'total_price' => 'decimal:2',
        'discount' => 'decimal:2',
        'tax' => 'decimal:2',
        'shipping_cost' => 'decimal:2',
        'final_price' => 'decimal:2',
        'valid_until' => 'datetime',
        'sent_at' => 'datetime',
        'accepted_at' => 'datetime',
    ];

    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    public function items()
    {
        return $this->hasMany(ProformaInvoiceItem::class);
    }

    public function order()
    {
        return $this->belongsTo(Order::class, 'converted_to_order_id');
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'PRO';
        $date = now()->format('Ymd');
        $unique = strtoupper(substr(uniqid(), -6));
        return "{$prefix}{$date}{$unique}";
    }

    public function getStatusTextAttribute()
    {
        return match($this->status) {
            'draft' => 'پیش‌نویس',
            'sent' => 'ارسال شده',
            'accepted' => 'تایید شده',
            'rejected' => 'رد شده',
            'converted' => 'تبدیل به سفارش',
            default => 'نامشخص'
        };
    }

    public function getStatusColorAttribute()
    {
        return match($this->status) {
            'draft' => 'gray',
            'sent' => 'blue',
            'accepted' => 'green',
            'rejected' => 'red',
            'converted' => 'purple',
            default => 'gray'
        };
    }

    public function getIsExpiredAttribute()
    {
        if (!$this->valid_until) {
            return false;
        }
        return $this->valid_until->lt(now());
    }

    public function getCanBeConvertedAttribute()
    {
        return $this->status === 'accepted' && !$this->converted_to_order_id;
    }

    public function getTotalItemsAttribute()
    {
        return $this->items()->count();
    }

    public function getTotalQuantityAttribute()
    {
        return $this->items()->sum('quantity');
    }
}

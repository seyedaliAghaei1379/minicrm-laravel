<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Carbon;

class Inventory extends Model
{
    use HasFactory;

    protected $fillable = [
        'product_id',
        'quantity',
        'min_stock',
        'max_stock',
        'location',
        'batch_number',
        'expiry_date',
        'cost_price',
        'notes'
    ];

    protected $casts = [
        'quantity' => 'integer',
        'min_stock' => 'integer',
        'max_stock' => 'integer',
        'cost_price' => 'decimal:2',
        'expiry_date' => 'date',
    ];

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // دسترسی‌های اضافی
    public function getStockStatusAttribute()
    {
        if ($this->quantity <= $this->min_stock) {
            return 'low'; // موجودی کم
        } elseif ($this->quantity >= $this->max_stock) {
            return 'high'; // موجودی زیاد
        } else {
            return 'normal'; // موجودی نرمال
        }
    }

    public function getStockStatusColorAttribute()
    {
        return match($this->stock_status) {
            'low' => 'red',
            'high' => 'green',
            'normal' => 'blue',
            default => 'gray'
        };
    }

    public function getStockStatusTextAttribute()
    {
        return match($this->stock_status) {
            'low' => 'موجودی کم',
            'high' => 'موجودی زیاد',
            'normal' => 'موجودی نرمال',
            default => 'نامشخص'
        };
    }

    public function getIsExpiredAttribute()
    {
        return $this->expiry_date && Carbon::now()->gt($this->expiry_date);
    }

    public function getIsNearExpiryAttribute()
    {
        return $this->expiry_date &&
            Carbon::now()->addDays(30)->gt($this->expiry_date) &&
            !$this->is_expired;
    }
}

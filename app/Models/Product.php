<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'sku',
        'description',
        'price',
        'cost_price',
        'stock_quantity',
        'min_stock',
        'category',
        'unit',
        'is_active',
        'notes',
        'image',
        'supplier_id'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'cost_price' => 'decimal:2',
        'stock_quantity' => 'integer',
        'min_stock' => 'integer',
        'is_active' => 'boolean',
    ];

    // اسکوپ برای محصولات فعال
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    // اسکوپ برای محصولات با موجودی کم
    public function scopeLowStock($query)
    {
        return $query->whereRaw('stock_quantity <= min_stock');
    }

    // اسکوپ برای جستجو
    public function scopeSearch($query, $search)
    {
        return $query->where('name', 'like', "%{$search}%")
            ->orWhere('sku', 'like', "%{$search}%")
            ->orWhere('description', 'like', "%{$search}%");
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function inventory()
    {
        return $this->hasOne(Inventory::class);
    }

    // دسترسی به موجودی انبار
    public function getInventoryQuantityAttribute()
    {
        return $this->inventory ? $this->inventory->quantity : 0;
    }

    public function getInventoryLocationAttribute()
    {
        return $this->inventory ? $this->inventory->location : null;
    }

    public function getStockStatusAttribute()
    {
        return $this->inventory ? $this->inventory->stock_status : 'unknown';
    }

    // وضعیت موجودی محصول
    public function getStockStatusColorAttribute()
    {
        if ($this->stock_quantity <= $this->min_stock) {
            return 'red'; // موجودی کم
        } elseif ($this->stock_quantity == 0) {
            return 'gray'; // موجودی صفر
        } else {
            return 'green'; // موجودی مناسب
        }
    }

    public function getStockStatusTextAttribute()
    {
        if ($this->stock_quantity <= $this->min_stock) {
            return 'موجودی کم';
        } elseif ($this->stock_quantity == 0) {
            return 'اتمام موجودی';
        } else {
            return 'موجود';
        }
    }

    // سود محصول
    public function getProfitAttribute()
    {
        if ($this->cost_price) {
            return $this->price - $this->cost_price;
        }
        return null;
    }

    public function getProfitMarginAttribute()
    {
        if ($this->cost_price && $this->cost_price > 0) {
            return (($this->price - $this->cost_price) / $this->cost_price) * 100;
        }
        return null;
    }

    // ارزش کل موجودی
    public function getInventoryValueAttribute()
    {
        return $this->cost_price ? $this->stock_quantity * $this->cost_price : null;
    }

    // URL تصویر محصول
    public function getImageUrlAttribute()
    {
        if ($this->image) {
            return asset('storage/' . $this->image);
        }
        return asset('images/no-product-image.png');
    }
}

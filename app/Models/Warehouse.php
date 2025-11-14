<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Warehouse extends Model
{
    use HasFactory, SoftDeletes, HasStatus, Searchable;

    protected $fillable = [
        'name',
        'code',
        'address',
        'city',
        'postal_code',
        'manager_name',
        'phone',
        'status', // active, inactive
        'capacity',
        'notes',
    ];

    protected $casts = [
        'capacity' => 'integer',
    ];

    protected $searchable = ['name', 'code', 'address', 'city'];

    // ==========================================
    // Relations
    // ==========================================

    public function inventoryBatches()
    {
        return $this->hasMany(InventoryBatch::class);
    }

    public function transactions()
    {
        return $this->hasMany(WarehouseTransaction::class);
    }

    public function currentInventory()
    {
        return $this->hasMany(CurrentInventory::class);
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * دریافت موجودی یک محصول
     */
    public function getProductStock(int $productId): float
    {
        return (float) $this->currentInventory()
            ->where('product_id', $productId)
            ->sum('quantity');
    }

    /**
     * دریافت ارزش کل موجودی
     */
    public function getTotalInventoryValue(): float
    {
        return (float) $this->currentInventory()
            ->with('product')
            ->get()
            ->sum(function ($item) {
                return $item->quantity * $item->product->cost_price;
            });
    }
}

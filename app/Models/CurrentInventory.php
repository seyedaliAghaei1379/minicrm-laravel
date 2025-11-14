<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CurrentInventory extends Model
{
    use HasFactory;

    protected $table = 'current_inventory';

    protected $fillable = [
        'product_id',
        'warehouse_id',
        'quantity',
        'reserved_quantity',
        'available_quantity',
        'average_cost',
        'total_value',
        'last_updated_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:2',
        'reserved_quantity' => 'decimal:2',
        'available_quantity' => 'decimal:2',
        'average_cost' => 'decimal:2',
        'total_value' => 'decimal:2',
        'last_updated_at' => 'datetime',
    ];

    // ==========================================
    // Relations
    // ==========================================

    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class);
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeAvailable($query)
    {
        return $query->where('available_quantity', '>', 0);
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('product', function ($q) {
            $q->whereColumn('current_inventory.quantity', '<=', 'products.min_stock');
        });
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * به‌روزرسانی موجودی بر اساس بچ‌ها
     */
    public function updateFromBatches(): void
    {
        $batches = InventoryBatch::where('product_id', $this->product_id)
            ->where('warehouse_id', $this->warehouse_id)
            ->where('remaining_quantity', '>', 0)
            ->get();

        $totalQuantity = $batches->sum('remaining_quantity');
        $totalValue = $batches->sum('remaining_value');
        $averageCost = $totalQuantity > 0 ? $totalValue / $totalQuantity : 0;

        $this->quantity = $totalQuantity;
        $this->average_cost = round($averageCost, 2);
        $this->total_value = round($totalValue, 2);
        $this->available_quantity = max(0, $totalQuantity - $this->reserved_quantity);
        $this->last_updated_at = now();
        $this->save();
    }

    /**
     * رزرو موجودی
     */
    public function reserve(float $quantity): bool
    {
        if ($this->available_quantity < $quantity) {
            throw new \Exception("موجودی قابل رزرو کافی نیست. موجود: {$this->available_quantity}, درخواستی: {$quantity}");
        }

        $this->reserved_quantity += $quantity;
        $this->available_quantity -= $quantity;
        return $this->save();
    }

    /**
     * آزادسازی رزرو
     */
    public function releaseReservation(float $quantity): bool
    {
        if ($this->reserved_quantity < $quantity) {
            throw new \Exception("مقدار رزرو شده کمتر از مقدار درخواستی است.");
        }

        $this->reserved_quantity -= $quantity;
        $this->available_quantity += $quantity;
        return $this->save();
    }
}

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
        'physical_quantity',
        'reserved_quantity', // ✅ اضافه شد
        'total_value',
        'average_cost',
        'last_updated',
    ];

    protected $casts = [
        'physical_quantity' => 'decimal:3',
        'reserved_quantity' => 'decimal:3', // ✅ اضافه شد
        'total_value' => 'decimal:2',
        'average_cost' => 'decimal:2',
        'last_updated' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // ✅ Accessor برای موجودی قابل فروش
    protected $appends = ['available_quantity'];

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
    // Accessors
    // ==========================================

    /**
     * موجودی قابل فروش = موجودی فیزیکی - موجودی رزرو شده
     */
    public function getAvailableQuantityAttribute(): float
    {
        return max(0, $this->physical_quantity - $this->reserved_quantity);
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeAvailable($query)
    {
        return $query->whereRaw('(physical_quantity - reserved_quantity) > 0');
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('product', function ($q) {
            $q->whereRaw('(current_inventory.physical_quantity - current_inventory.reserved_quantity) <= products.min_stock');
        });
    }

    public function scopeByWarehouse($query, int $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeByProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * رزرو موجودی برای سفارش
     */
    public function reserve(float $quantity): bool
    {
        if ($this->available_quantity < $quantity) {
            throw new \Exception("موجودی قابل فروش کافی نیست. موجودی قابل دسترس: {$this->available_quantity}");
        }

        $this->increment('reserved_quantity', $quantity);
        $this->touch('last_updated');

        return true;
    }

    /**
     * آزادسازی موجودی رزرو شده (لغو سفارش)
     */
    public function release(float $quantity): bool
    {
        if ($this->reserved_quantity < $quantity) {
            throw new \Exception("مقدار رزرو شده کمتر از مقدار درخواستی است.");
        }

        $this->decrement('reserved_quantity', $quantity);
        $this->touch('last_updated');

        return true;
    }

    /**
     * تبدیل رزرو به خروج واقعی (تایید ارسال)
     */
    public function confirmReserved(float $quantity): bool
    {
        if ($this->reserved_quantity < $quantity) {
            throw new \Exception("مقدار رزرو شده کافی نیست.");
        }

        // کاهش هم‌زمان از رزرو و موجودی فیزیکی
        $this->decrement('reserved_quantity', $quantity);
        $this->decrement('physical_quantity', $quantity);
        $this->touch('last_updated');

        return true;
    }

    /**
     * به‌روزرسانی موجودی بر اساس بچ‌ها (FIFO)
     */
    public function recalculateFromBatches(): void
    {
        $batches = InventoryBatch::where('product_id', $this->product_id)
            ->where('warehouse_id', $this->warehouse_id)
            ->where('remaining_quantity', '>', 0)
            ->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $physicalQuantity = $batches->sum('remaining_quantity');

        // محاسبه ارزش کل به روش Weighted Average
        $totalValue = 0;
        foreach ($batches as $batch) {
            $totalValue += ($batch->remaining_quantity * $batch->unit_cost);
        }

        $averageCost = $physicalQuantity > 0
            ? round($totalValue / $physicalQuantity, 2)
            : 0;

        $this->physical_quantity = round($physicalQuantity, 3);
        $this->total_value = round($totalValue, 2);
        $this->average_cost = $averageCost;
        $this->last_updated = now();

        // ✅ حفظ reserved_quantity (فقط physical را تغییر می‌دهیم)
        $this->save();
    }

    /**
     * دریافت اطلاعات موجودی با جزئیات
     */
    public function getDetails(): array
    {
        return [
            'product_name' => $this->product->name,
            'warehouse_name' => $this->warehouse->name,
            'physical_quantity' => $this->physical_quantity,
            'reserved_quantity' => $this->reserved_quantity, // ✅ اضافه شد
            'available_quantity' => $this->available_quantity, // ✅ اضافه شد
            'unit' => $this->product->unit,
            'average_cost' => $this->average_cost,
            'total_value' => $this->total_value,
            'last_updated' => $this->last_updated->format('Y-m-d H:i:s'),
        ];
    }
}

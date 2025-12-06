<?php

namespace App\Models;

use App\Traits\HasStatus;
use App\Traits\HasAuditLog;
use App\Traits\Searchable;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Product extends Model
{
    use HasFactory, SoftDeletes, HasStatus, HasAuditLog, Searchable;

    protected $fillable = [
        'name',
        'sku',
        'barcode',
        'description',
        'category_id',
        'supplier_id',
        'unit', // piece, kg, box, etc.
        'price', // قیمت فروش
        'min_stock',
        'max_stock',
        'reorder_point',
        'status', // active, inactive, discontinued
        'image',
        'notes',
        'is_trackable', // آیا موجودی این محصول ردیابی می‌شود؟
    ];

    protected $casts = [
        'price' => 'integer',
        'min_stock' => 'decimal:2',
        'max_stock' => 'decimal:2',
        'reorder_point' => 'decimal:2',
        'is_trackable' => 'boolean',
    ];

    protected $searchable = ['name', 'sku', 'barcode', 'description'];

    // =============================
    // روابط (Relations)
    // =============================

    public function category()
    {
        return $this->belongsTo(ProductCategory::class, 'category_id');
    }

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    public function inventoryBatches()
    {
        return $this->hasMany(InventoryBatch::class);
    }

    public function currentInventory()
    {
        return $this->hasMany(CurrentInventory::class);
    }

    public function orderItems()
    {
        return $this->hasMany(OrderItem::class);
    }

    public function proformaInvoiceItems()
    {
        return $this->hasMany(ProformaInvoiceItem::class);
    }

    // =============================
    // اسکوپ‌ها (Scopes)
    // =============================

    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    public function scopeLowStock($query)
    {
        return $query->whereHas('currentInventory', function ($q) {
            $q->selectRaw('product_id, SUM(quantity) as total_quantity')
                ->groupBy('product_id')
                ->havingRaw('SUM(quantity) <= min_stock');
        });
    }

    public function scopeOutOfStock($query)
    {
        return $query->whereDoesntHave('currentInventory')
            ->orWhereHas('currentInventory', function ($q) {
                $q->selectRaw('product_id, SUM(quantity) as total_quantity')
                    ->groupBy('product_id')
                    ->havingRaw('SUM(quantity) <= 0');
            });
    }

    // =============================
    // Accessors (دریافت‌کننده‌ها)
    // =============================

    /**
     * میانگین قیمت تمام شده (Weighted Average Cost)
     */
    public function getAverageCostAttribute(): float
    {
        $batches = $this->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->get();

        if ($batches->isEmpty()) {
            return 0.0;
        }

        $totalCost = 0;
        $totalQuantity = 0;

        foreach ($batches as $batch) {
            $totalCost += $batch->unit_cost * $batch->remaining_quantity;
            $totalQuantity += $batch->remaining_quantity;
        }

        return $totalQuantity > 0 ? round($totalCost / $totalQuantity, 2) : 0.0;
    }

    /**
     * مجموع موجودی در تمام انبارها
     */
    public function getTotalStockAttribute(): float
    {
        return (float)$this->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->sum('remaining_quantity');
    }
    /**
     * ارزش کل موجودی
     */
    public function getInventoryValueAttribute(): float
    {
        return round($this->total_stock * $this->average_cost, 2);
    }

    /**
     * درصد سود حاشیه‌ای بر اساس میانگین قیمت تمام شده
     */
    public function getProfitMarginAttribute(): float
    {
        if ($this->price <= 0 || $this->average_cost <= 0) {
            return 0.0;
        }

        return round((($this->price - $this->average_cost) / $this->price) * 100, 2);
    }

    /**
     * وضعیت موجودی: out_of_stock / low_stock / over_stock / in_stock
     */
    public function getStockStatusAttribute(): string
    {
        $stock = $this->total_stock;

        if ($stock <= 0) {
            return 'out_of_stock';
        } elseif ($stock <= $this->min_stock) {
            return 'low_stock';
        } elseif ($stock >= $this->max_stock) {
            return 'over_stock';
        }

        return 'in_stock';
    }

    /**
     * رنگ وضعیت موجودی (برای UI)
     */
    public function getStockStatusColorAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => 'red',
            'low_stock' => 'orange',
            'over_stock' => 'blue',
            'in_stock' => 'green',
            default => 'gray',
        };
    }

    /**
     * متن فارسی وضعیت موجودی
     */
    public function getStockStatusTextAttribute(): string
    {
        return match ($this->stock_status) {
            'out_of_stock' => 'ناموجود',
            'low_stock' => 'موجودی کم',
            'over_stock' => 'موجودی زیاد',
            'in_stock' => 'موجود',
            default => 'نامشخص',
        };
    }

    // =============================
    // متدهای محاسباتی (Business Logic)
    // =============================

    /**
     * دریافت موجودی در یک انبار خاص
     */
    public function getStockInWarehouse(int $warehouseId): float
    {
        return (float)$this->inventoryBatches()
            ->where('warehouse_id', $warehouseId)
            ->where('remaining_quantity', '>', 0)
            ->sum('remaining_quantity');
    }

    /**
     * آیا محصول قابل فروش است؟
     */
    public function isAvailable(float $quantity = 1, ?int $warehouseId = null): bool
    {
        if (!$this->is_trackable) {
            return true; // محصولات غیر قابل ردیابی همیشه موجود هستند
        }

        if ($warehouseId) {
            return $this->getStockInWarehouse($warehouseId) >= $quantity;
        }

        return $this->total_stock >= $quantity;
    }

    /**
     * دریافت بچ‌های موجود بر اساس FIFO
     */
    public function getAvailableBatches(?int $warehouseId = null)
    {
        $query = $this->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc');

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        return $query->get();
    }

    /**
     * محاسبه قیمت تمام‌شده برای فروش بر اساس FIFO
     */
    public function calculateCostForSale(float $quantity, ?int $warehouseId = null): array
    {
        $batches = $this->getAvailableBatches($warehouseId);
        $remainingQty = $quantity;
        $totalCost = 0;
        $batchBreakdown = [];

        foreach ($batches as $batch) {
            if ($remainingQty <= 0) {
                break;
            }

            $qtyFromBatch = min($remainingQty, $batch->remaining_quantity);
            $costFromBatch = $qtyFromBatch * $batch->unit_cost;

            $totalCost += $costFromBatch;
            $remainingQty -= $qtyFromBatch;

            $batchBreakdown[] = [
                'batch_id' => $batch->id,
                'batch_number' => $batch->batch_number,
                'quantity' => $qtyFromBatch,
                'unit_cost' => $batch->unit_cost,
                'total_cost' => $costFromBatch,
            ];
        }

        if ($remainingQty > 0) {
            throw new \Exception("موجودی کافی برای فروش {$quantity} {$this->unit} از محصول {$this->name} موجود نیست.");
        }

        return [
            'total_cost' => round($totalCost, 2),
            'average_cost' => round($totalCost / $quantity, 2),
            'batches' => $batchBreakdown,
        ];
    }
    /**   /**
     * محاسبه قیمت FIFO برای محصول
     */
    public function getFifoCost(): float
    {
        // اگر موجودی‌ای نداشتیم، از average_cost استفاده می‌کنیم
        if ($this->total_stock <= 0) {
            return (float)$this->average_cost;
        }

        // اولین بچ موجود بر اساس FIFO
        $firstBatch = $this->inventoryBatches()
            ->where('remaining_quantity', '>', 0)
            ->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc')
            ->first();

        return $firstBatch ? (float)$firstBatch->unit_cost : (float)$this->average_cost;
    }

    /**
     * موجودی به تفکیک انبار
     */
    public function getWarehouseStockAttribute()
    {
        return DB::table('inventory_batches')
            ->join('warehouses', 'inventory_batches.warehouse_id', '=', 'warehouses.id')
            ->where('inventory_batches.product_id', $this->id)
            ->where('inventory_batches.remaining_quantity', '>', 0)
            ->select(
                'warehouses.id as warehouse_id',
                'warehouses.name as warehouse_name',
                DB::raw('SUM(inventory_batches.remaining_quantity) as quantity'),
                DB::raw('MAX(inventory_batches.updated_at) as last_updated')
            )
            ->groupBy('warehouses.id', 'warehouses.name')
            ->get();
    }
}

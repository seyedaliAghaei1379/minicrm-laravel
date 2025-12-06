<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class InventoryBatch extends Model
{
    use HasFactory;

    protected $fillable = [
        'batch_number',
        'product_id',
        'warehouse_id',
        'supplier_id',
        'transaction_id',
        'manufactured_date',
        'received_date',
        'expiry_date',
        'initial_quantity',
        'remaining_quantity',
        'unit_cost',
        'total_cost',
        'notes',
    ];

    protected $casts = [
        'received_date' => 'date',
        'expiry_date' => 'date',
        'manufactured_date' => 'date',
        'initial_quantity' => 'decimal:3',
        'remaining_quantity' => 'decimal:3',
        'unit_cost' => 'decimal:2',
        'total_cost' => 'decimal:2',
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

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * تراکنش اصلی که این بچ را ایجاد کرده
     */
    public function transaction()
    {
        return $this->belongsTo(WarehouseTransaction::class, 'transaction_id');
    }

    /**
     * ✅ اضافه شد - تمام تراکنش‌های مرتبط با این بچ
     */
    public function transactions()
    {
        return $this->hasMany(WarehouseTransaction::class, 'reference_id')
            ->where('reference_type', 'batch');
    }

    /**
     * جزئیات استفاده از بچ در تراکنش‌ها
     */
    public function batchDetails()
    {
        return $this->hasMany(TransactionBatchDetail::class, 'batch_id');
    }

    // ==========================================
    // Scopes
    // ==========================================

    public function scopeAvailable($query)
    {
        return $query->where('remaining_quantity', '>', 0);
    }

    public function scopeExpiringSoon($query, int $days = 30)
    {
        return $query->where('expiry_date', '<=', now()->addDays($days))
            ->where('expiry_date', '>', now())
            ->where('remaining_quantity', '>', 0);
    }

    public function scopeExpired($query)
    {
        return $query->where('expiry_date', '<', now())
            ->where('remaining_quantity', '>', 0);
    }

    public function scopeInWarehouse($query, int $warehouseId)
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    public function scopeForProduct($query, int $productId)
    {
        return $query->where('product_id', $productId);
    }

    /**
     * مرتب‌سازی FIFO (قدیمی‌ترین اول)
     */
    public function scopeFifo($query)
    {
        return $query->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc');
    }

    // ==========================================
    // Accessors
    // ==========================================

    public function getUsedQuantityAttribute(): float
    {
        return round($this->initial_quantity - $this->remaining_quantity, 3);
    }

    public function getUsagePercentageAttribute(): float
    {
        if ($this->initial_quantity <= 0) {
            return 0;
        }

        return round(($this->used_quantity / $this->initial_quantity) * 100, 2);
    }

    public function getIsExpiredAttribute(): bool
    {
        return $this->expiry_date && $this->expiry_date < now();
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        if (!$this->expiry_date) {
            return false;
        }

        return $this->expiry_date <= now()->addDays(30) && $this->expiry_date > now();
    }

    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (!$this->expiry_date) {
            return null;
        }

        return (int) now()->diffInDays($this->expiry_date, false);
    }

    public function getRemainingValueAttribute(): float
    {
        return round($this->remaining_quantity * $this->unit_cost, 2);
    }

    public function getExpiryStatusAttribute(): string
    {
        if (!$this->expiry_date) {
            return 'no_expiry';
        }

        if ($this->is_expired) {
            return 'expired';
        }

        if ($this->is_expiring_soon) {
            return 'expiring_soon';
        }

        return 'valid';
    }

    public function getExpiryStatusColorAttribute(): string
    {
        return match ($this->expiry_status) {
            'expired' => 'red',
            'expiring_soon' => 'orange',
            'valid' => 'green',
            'no_expiry' => 'gray',
            default => 'gray',
        };
    }

    public function getExpiryStatusTextAttribute(): string
    {
        return match ($this->expiry_status) {
            'expired' => 'منقضی شده',
            'expiring_soon' => 'در حال انقضا',
            'valid' => 'معتبر',
            'no_expiry' => 'بدون انقضا',
            default => 'نامشخص',
        };
    }

    // ==========================================
    // Methods
    // ==========================================

    /**
     * کاهش موجودی بچ (استفاده در FIFO)
     */
    public function reduceQuantity(float $quantity): bool
    {
        if ($quantity > $this->remaining_quantity) {
            throw new \Exception("مقدار درخواستی ({$quantity}) بیشتر از موجودی باقیمانده ({$this->remaining_quantity}) است.");
        }

        $this->remaining_quantity = round($this->remaining_quantity - $quantity, 3);
        return $this->save();
    }

    /**
     * افزایش موجودی بچ (در صورت برگشت کالا)
     */
    public function increaseQuantity(float $quantity): bool
    {
        $newQuantity = $this->remaining_quantity + $quantity;

        if ($newQuantity > $this->initial_quantity) {
            throw new \Exception("موجودی نمی‌تواند بیشتر از مقدار اولیه ({$this->initial_quantity}) باشد.");
        }

        $this->remaining_quantity = round($newQuantity, 3);
        return $this->save();
    }

    /**
     * آیا فاده است؟
     */
    public function isUsable(): bool
    {
        return $this->remaining_quantity > 0 && !$this->is_expired;
    }

    /**
     * آیا این بچ خالی است؟
     */
    public function isEmpty(): bool
    {
        return $this->remaining_quantity <= 0;
    }

    public function getDaysSinceManufacturedAttribute(): ?int
    {
        if (!$this->manufactured_date) {
            return null;
        }

        return (int) $this->manufactured_date->diffInDays(now());
    }
}

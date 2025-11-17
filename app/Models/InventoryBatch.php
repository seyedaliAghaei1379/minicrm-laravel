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
        'initial_quantity' => 'decimal:3',      // ✅
        'remaining_quantity' => 'decimal:3',    // ✅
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

    public function transaction()
    {
        return $this->belongsTo(WarehouseTransaction::class, 'transaction_id');
    }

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

    public function getDaysUntilExpiryAttribute(): ?int
    {
        if (!$this->expiry_date) {
            return null;
        }

        return now()->diffInDays($this->expiry_date, false);
    }

    public function getRemainingValueAttribute(): float
    {
        return round($this->remaining_quantity * $this->unit_cost, 2);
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

        $this->remaining_quantity -= $quantity;
        return $this->save();
    }

    /**
     * افزایش موجودی بچ (در صورت برگشت کالا)
     */
    public function increaseQuantity(float $quantity): bool
    {
        $this->remaining_quantity += $quantity;
        return $this->save();
    }
}

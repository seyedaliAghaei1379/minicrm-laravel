<?php

namespace App\Traits;

use App\Models\Warehouse;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

trait HasWarehouse
{
    /**
     * رابطه با انبار
     */
    public function warehouse(): BelongsTo
    {
        return $this->belongsTo(Warehouse::class);
    }

    /**
     * Scope برای فیلتر بر اساس انبار
     */
    public function scopeInWarehouse(Builder $query, int $warehouseId): Builder
    {
        return $query->where('warehouse_id', $warehouseId);
    }

    /**
     * Scope برای انبارهای متعدد
     */
    public function scopeInWarehouses(Builder $query, array $warehouseIds): Builder
    {
        return $query->whereIn('warehouse_id', $warehouseIds);
    }

    /**
     * دریافت نام انبار
     */
    public function getWarehouseNameAttribute(): ?string
    {
        return $this->warehouse?->name;
    }

    /**
     * چک کردن تعلق به انبار خاص
     */
    public function belongsToWarehouse(int $warehouseId): bool
    {
        return $this->warehouse_id === $warehouseId;
    }

    /**
     * انتقال به انبار دیگر
     */
    public function transferToWarehouse(int $newWarehouseId, ?string $notes = null): bool
    {
        $oldWarehouseId = $this->warehouse_id;

        $this->warehouse_id = $newWarehouseId;
        $saved = $this->save();

        if ($saved && $this->shouldLogTransfer()) {
            $this->logWarehouseTransfer($oldWarehouseId, $newWarehouseId, $notes);
        }

        return $saved;
    }

    /**
     * آیا باید انتقال لاگ بشه؟
     */
    protected function shouldLogTransfer(): bool
    {
        return true;
    }

    /**
     * ثبت لاگ انتقال انبار
     */
    protected function logWarehouseTransfer(?int $from, int $to, ?string $notes): void
    {
        activity()
            ->performedOn($this)
            ->withProperties([
                'from_warehouse_id' => $from,
                'to_warehouse_id' => $to,
                'notes' => $notes,
            ])
            ->log('warehouse_transfer');
    }
}

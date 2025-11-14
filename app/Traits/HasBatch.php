<?php

namespace App\Traits;

use App\Models\InventoryBatch;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

trait HasBatch
{
    /**
     * رابطه با بچ‌ها
     */
    public function batches(): HasMany
    {
        return $this->hasMany(InventoryBatch::class, 'product_id');
    }

    /**
     * بچ‌های فعال (موجودی دار)
     */
    public function activeBatches()
    {
        return $this->batches()
            ->where('remaining_quantity', '>', 0)
            ->orderBy('received_at');
    }

    /**
     * دریافت قدیمی‌ترین بچ (FIFO)
     */
    public function getOldestBatch(int $warehouseId = null)
    {
        $query = $this->activeBatches();

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        return $query->first();
    }

    /**
     * دریافت بچ‌های کافی برای مقدار درخواستی (FIFO)
     */
    public function getBatchesForQuantity(float $quantity, int $warehouseId = null): Collection
    {
        $query = $this->activeBatches();

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        $batches = $query->get();
        $selected = collect();
        $remaining = $quantity;

        foreach ($batches as $batch) {
            if ($remaining <= 0) {
                break;
            }

            $selected->push([
                'batch' => $batch,
                'quantity' => min($remaining, $batch->remaining_quantity),
            ]);

            $remaining -= $batch->remaining_quantity;
        }

        return $selected;
    }

    /**
     * محاسبه میانگین بهای تمام شده (Weighted Average)
     */
    public function getAverageCostPrice(int $warehouseId = null): float
    {
        $query = $this->activeBatches();

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        $batches = $query->get();

        if ($batches->isEmpty()) {
            return 0;
        }

        $totalCost = 0;
        $totalQuantity = 0;

        foreach ($batches as $batch) {
            $totalCost += $batch->unit_cost * $batch->remaining_quantity;
            $totalQuantity += $batch->remaining_quantity;
        }

        return $totalQuantity > 0 ? round($totalCost / $totalQuantity, 2) : 0;
    }

    /**
     * کل موجودی از همه بچ‌ها
     */
    public function getTotalStockFromBatches(int $warehouseId = null): float
    {
        $query = $this->activeBatches();

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        return $query->sum('remaining_quantity');
    }
}

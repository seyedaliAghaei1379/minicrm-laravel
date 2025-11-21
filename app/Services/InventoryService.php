<?php

namespace App\Services;

use App\Models\Product;
use App\Models\InventoryBatch;
use App\Models\CurrentInventory;
use App\Models\WarehouseTransaction;
use App\Models\TransactionBatchDetail;
use App\Models\Warehouse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class InventoryService
{
    /**
     * دریافت کالا به انبار (ایجاد بچ جدید)
     */
    /**
     * دریافت کالا به انبار (ایجاد بچ جدید)
     */
    public function receive(array $data): InventoryBatch
    {
        DB::beginTransaction();

        try {
            // ✅ ابتدا تراکنش را ایجاد می‌کنیم
            $transaction = WarehouseTransaction::create([
                'transaction_type' => 'IN',
                'warehouse_id' => $data['warehouse_id'],
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
                'unit_cost' => $data['unit_cost'],
                'total_cost' => $data['quantity'] * $data['unit_cost'],
                'reference_type' => $data['supplier_id'] ? 'supplier' : null,
                'reference_id' => $data['supplier_id'] ?? null,
                'created_by' => auth()->id(),
                'transaction_date' => $data['received_date'] ?? now(),
                'status' => 'APPROVED',
                'physical_verified' => false,
                'financial_verified' => false,
                'notes' => $data['notes'] ?? 'دریافت کالا',
            ]);

            // ✅ سپس بچ را با transaction_id ایجاد می‌کنیم
            $batch = InventoryBatch::create([
                'product_id' => $data['product_id'],
                'warehouse_id' => $data['warehouse_id'],
                'batch_number' => $data['batch_number'] ?? $this->generateBatchNumber(),
                'initial_quantity' => $data['quantity'],
                'remaining_quantity' => $data['quantity'],
                'unit_cost' => $data['unit_cost'],
                'total_cost' => $data['quantity'] * $data['unit_cost'],
                'received_date' => $data['received_date'] ?? now(),
                'expiry_date' => $data['expiry_date'] ?? null,
                'supplier_id' => $data['supplier_id'],
                'transaction_id' => $transaction->id,
                'notes' => $data['notes'] ?? null,
            ]);

            // ✅ ترتیب صحیح: product اول، warehouse دوم
            $this->updateCurrentInventory($data['product_id'], $data['warehouse_id']);

            DB::commit();

            Log::info('Inventory received successfully', [
                'batch_id' => $batch->id,
                'transaction_id' => $transaction->id,
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
            ]);

            return $batch;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error receiving inventory', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'data' => $data,
            ]);
            throw $e;
        }
    }





    /**
     * صدور کالا از انبار (FIFO)
     */
    public function issue(array $data): WarehouseTransaction
    {
        DB::beginTransaction();

        try {
            $warehouseId = $data['warehouse_id'];
            $productId = $data['product_id'];
            $quantity = $data['quantity'];

            // بررسی موجودی کافی
            $currentInventory = CurrentInventory::where('warehouse_id', $warehouseId)
                ->where('product_id', $productId)
                ->lockForUpdate()
                ->first();

            if (!$currentInventory || $currentInventory->physical_quantity < $quantity) {
                throw new \Exception('موجودی کافی برای صدور وجود ندارد.');
            }

            // کسر از بچ‌ها (FIFO)
            $remainingQty = $quantity;
            $totalCost = 0;
            $batchDetails = [];

            $batches = InventoryBatch::where('warehouse_id', $warehouseId)
                ->where('product_id', $productId)
                ->where('remaining_quantity', '>', 0)
                ->orderBy('received_date', 'asc')
                ->orderBy('id', 'asc')
                ->lockForUpdate()
                ->get();

            if ($batches->isEmpty()) {
                throw new \Exception('هیچ بچی برای صدور یافت نشد.');
            }

            foreach ($batches as $batch) {
                if ($remainingQty <= 0) break;

                $qtyFromBatch = min($remainingQty, $batch->remaining_quantity);
                $costFromBatch = $qtyFromBatch * $batch->unit_cost;

                // کم کردن از بچ
                $batch->remaining_quantity -= $qtyFromBatch;
                $batch->save();

                $totalCost += $costFromBatch;
                $remainingQty -= $qtyFromBatch;

                // ذخیره جزئیات برای ثبت بعدی
                $batchDetails[] = [
                    'batch_id' => $batch->id,
                    'quantity_used' => $qtyFromBatch,
                    'unit_cost' => $batch->unit_cost,
                    'total_cost' => $costFromBatch,
                ];
            }

            if ($remainingQty > 0) {
                throw new \Exception('موجودی کافی در بچ‌ها یافت نشد.');
            }

            // محاسبه میانگین هزینه
            $averageCost = $quantity > 0 ? $totalCost / $quantity : 0;

            // ایجاد تراکنش صدور
            $transaction = WarehouseTransaction::create([
                'warehouse_id' => $warehouseId,
                'product_id' => $productId,
                'transaction_type' => 'OUT',
                'quantity' => $quantity,
                'unit_cost' => $averageCost,
                'total_cost' => $totalCost,
                'transaction_date' => now(),
                'reference_type' => $data['reference_type'] ?? 'SALE',
                'reference_id' => $data['reference_id'] ?? null,
                'notes' => $data['notes'] ?? null,
                'created_by' => auth()->id(),
                'status' => 'APPROVED',
                'physical_verified' => false,
                'financial_verified' => false,
            ]);

            // ثبت جزئیات بچ‌ها
            foreach ($batchDetails as $detail) {
                TransactionBatchDetail::create([
                    'transaction_id' => $transaction->id,
                    'batch_id' => $detail['batch_id'],
                    'quantity_used' => $detail['quantity_used'],
                    'unit_cost' => $detail['unit_cost'],
//                    'total_cost' => $detail['total_cost'],
                ]);
            }

            $this->updateCurrentInventory($productId, $warehouseId);



            DB::commit();

            Log::info('Product issued successfully', [
                'transaction_id' => $transaction->id,
                'product_id' => $productId,
                'quantity' => $quantity,
                'total_cost' => $totalCost,
            ]);

            return $transaction;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error issuing product', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * انتقال کالا بین انبارها (FIFO)
     */
    public function transfer(array $data): array
    {
        DB::beginTransaction();

        try {
            // دریافت مدل‌ها
            $fromWarehouse = Warehouse::findOrFail($data['from_warehouse_id']);
            $toWarehouse = Warehouse::findOrFail($data['to_warehouse_id']);
            $product = Product::findOrFail($data['product_id']);
            $quantity = $data['quantity'];
            $notes = $data['notes'] ?? null;

            // بررسی موجودی کافی
            $currentInventory = CurrentInventory::where('warehouse_id', $fromWarehouse->id)
                ->where('product_id', $product->id)
                ->lockForUpdate()
                ->first();

            if (!$currentInventory || $currentInventory->physical_quantity < $quantity) {
                throw new \Exception('موجودی کافی در انبار مبدا وجود ندارد.');
            }

            // محاسبه میانگین هزینه از بچ‌های FIFO
            $batches = InventoryBatch::where('warehouse_id', $fromWarehouse->id)
                ->where('product_id', $product->id)
                ->where('remaining_quantity', '>', 0)
                ->orderBy('received_date', 'asc')
                ->orderBy('id', 'asc')
                ->get();

            $totalCost = $batches->sum(function($b) {
                return $b->remaining_quantity * $b->unit_cost;
            });
            $totalQty = $batches->sum('remaining_quantity');
            $averageCost = $totalQty > 0 ? $totalCost / $totalQty : 0;

            $referenceNumber = $this->generateTransactionNumber('TRF');

            // تراکنش OUT از انبار مبدا
            $outTransaction = WarehouseTransaction::create([
                'warehouse_id' => $fromWarehouse->id,
                'product_id' => $product->id,
                'transaction_type' => 'TRANSFER',
                'quantity' => $quantity,
                'transaction_date' => now(),
                'reference_type' => 'WAREHOUSE_TRANSFER',
                'reference_id' => $toWarehouse->id,
                'notes' => "انتقال به {$toWarehouse->name}" . ($notes ? ": {$notes}" : ''),
                'created_by' => auth()->id(),
                'status' => 'APPROVED',
                'physical_verified' => false,
                'financial_verified' => false,
            ]);

            // کاهش موجودی از بچ‌های FIFO
            $this->reduceFromBatches($fromWarehouse, $product, $quantity);

            // تراکنش IN به انبار مقصد
            $inTransaction = WarehouseTransaction::create([
                'warehouse_id' => $toWarehouse->id,
                'product_id' => $product->id,
                'transaction_type' => 'TRANSFER',
                'quantity' => $quantity,
                'transaction_date' => now(),
                'reference_type' => 'WAREHOUSE_TRANSFER',
                'reference_id' => $fromWarehouse->id,
                'notes' => "دریافت از {$fromWarehouse->name}" . ($notes ? ": {$notes}" : ''),
                'created_by' => auth()->id(),
                'status' => 'APPROVED',
                'physical_verified' => false,
                'financial_verified' => false,
            ]);

            // افزودن بچ جدید در انبار مقصد
            $this->addToBatch(
                $toWarehouse,
                $product,
                $quantity,
                $averageCost,
                now()->toDateString(),
                $referenceNumber
            );

            // به‌روزرسانی موجودی‌های جاری
            $this->updateCurrentInventory($product->id, $fromWarehouse->id);
            $this->updateCurrentInventory($product->id, $toWarehouse->id);

            DB::commit();

            return [
                'out_transaction' => $outTransaction,
                'in_transaction' => $inTransaction,
            ];

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }


    /**
     * تعدیل موجودی (Adjustment)
     */
    public function adjust(array $data): WarehouseTransaction
    {
        DB::beginTransaction();

        try {
            $product = Product::findOrFail($data['product_id']);
            $currentInventory = CurrentInventory::firstOrCreate([
                'product_id' => $data['product_id'],
                'warehouse_id' => $data['warehouse_id'],
            ]);

            $oldQuantity = $currentInventory->physical_quantity;
            $quantityDiff = $data['new_quantity'] - $oldQuantity;

            // ایجاد تراکنش تعدیل
            $transaction = WarehouseTransaction::create([
                'transaction_type' => 'ADJUSTMENT',
                'warehouse_id' => $data['warehouse_id'],
                'product_id' => $data['product_id'],
                'quantity' => abs($quantityDiff),
                'unit_cost' => $product->average_cost,
                'total_cost' => abs($quantityDiff) * $product->average_cost,
                'created_by' => auth()->id(),
                'transaction_date' => $data['transaction_date'] ?? now(),
                'physical_verified' => false,
                'financial_verified' => false,
                'notes' => $data['notes'] ?? "تعدیل موجودی از {$oldQuantity} به {$data['new_quantity']}",
            ]);

            if ($quantityDiff < 0) {
                $this->reduceBatches($data['product_id'], $data['warehouse_id'], abs($quantityDiff), $transaction->id);
            } else {
                $this->receive([
                    'product_id' => $data['product_id'],
                    'warehouse_id' => $data['warehouse_id'],
                    'batch_number' => 'ADJ-' . now()->format('YmdHis'),
                    'quantity' => $quantityDiff,
                    'unit_cost' => $product->average_cost,
                    'received_date' => now(),
                    'notes' => 'تعدیل موجودی',
                ]);
            }

            // ✅ ترتیب صحیح
            $this->updateCurrentInventory($data['product_id'], $data['warehouse_id']);


            DB::commit();

            return $transaction;

        } catch (\Exception $e) {
            DB::rollBack();
            throw $e;
        }
    }

    /**
     * کاهش موجودی بچ‌ها با FIFO
     */
    private function reduceBatches(int $productId, int $warehouseId, float $quantity, int $transactionId): void
    {
        $batches = InventoryBatch::where('product_id', $productId)
            ->where('warehouse_id', $warehouseId)
            ->where('remaining_quantity', '>', 0)
            ->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc')
            ->get();

        $remainingQty = $quantity;

        foreach ($batches as $batch) {
            if ($remainingQty <= 0) {
                break;
            }

            $qtyFromBatch = min($remainingQty, $batch->remaining_quantity);
            $batch->reduceQuantity($qtyFromBatch);

            // ثبت جزئیات استفاده از بچ
            TransactionBatchDetail::create([
                'transaction_id' => $transactionId,
                'batch_id' => $batch->id,
                'quantity_used' => $qtyFromBatch,
                'unit_cost' => $batch->unit_cost,
                'total_cost' => $qtyFromBatch * $batch->unit_cost,
            ]);

            $remainingQty -= $qtyFromBatch;
        }

        if ($remainingQty > 0) {
            throw new \Exception("خطا در کاهش موجودی: موجودی کافی نیست.");
        }
    }

    /**
     * کاهش موجودی از بچ‌ها (FIFO) - برای Transfer
     */
    private function reduceFromBatches(Warehouse $warehouse, Product $product, float $quantity): void
    {
        $batches = InventoryBatch::where('warehouse_id', $warehouse->id)
            ->where('product_id', $product->id)
            ->where('remaining_quantity', '>', 0)
            ->orderBy('received_date', 'asc')
            ->orderBy('id', 'asc')
            ->lockForUpdate()
            ->get();

        $remainingQty = $quantity;

        foreach ($batches as $batch) {
            if ($remainingQty <= 0) break;

            $qtyFromBatch = min($remainingQty, $batch->remaining_quantity);

            $batch->remaining_quantity -= $qtyFromBatch;
            $batch->save();

            $remainingQty -= $qtyFromBatch;
        }

        if ($remainingQty > 0) {
            throw new \Exception('موجودی کافی در بچ‌ها یافت نشد.');
        }
    }

    /**
     * افزودن موجودی به بچ جدید
     */
    private function addToBatch(
        Warehouse $warehouse,
        Product $product,
        float $quantity,
        float $unitCost,
        string $receivedDate,
        string $referenceNumber
    ): InventoryBatch
    {
        return InventoryBatch::create([
            'product_id' => $product->id,
            'warehouse_id' => $warehouse->id,
            'batch_number' => 'TRF-' . $referenceNumber,
            'initial_quantity' => $quantity,
            'remaining_quantity' => $quantity,
            'unit_cost' => $unitCost,
            'total_cost' => $quantity * $unitCost,
            'received_date' => $receivedDate,
            'notes' => "انتقال از {$referenceNumber}",
        ]);
    }

    /**
     * به‌روزرسانی موجودی جاری
     */
    protected function updateCurrentInventory($productId, $warehouseId): void
    {
        // تبدیل اشیاء به ID در صورت نیاز
        $productId = is_object($productId) ? $productId->id : $productId;
        $warehouseId = is_object($warehouseId) ? $warehouseId->id : $warehouseId;

        $currentInventory = CurrentInventory::firstOrCreate(
            [
                'product_id' => $productId,
                'warehouse_id' => $warehouseId,
            ],
            [
                'physical_quantity' => 0,
                'total_value' => 0,
                'average_cost' => 0,
                'last_updated' => now(),
            ]
        );

        $currentInventory->recalculateFromBatches();
    }


    /**
     * محاسبه مجدد موجودی از بچ‌ها
     */
    protected function recalculateFromBatches($warehouseId, $productId)
    {
        $currentInventory = CurrentInventory::where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->first();

        if (!$currentInventory) {
            return;
        }

        // محاسبه از بچ‌ها
        $batches = InventoryBatch::where('warehouse_id', $warehouseId)
            ->where('product_id', $productId)
            ->where('remaining_quantity', '>', 0)
            ->get();

        $totalQty = $batches->sum('remaining_quantity');
        $totalCost = $batches->sum(function($batch) {
            return $batch->remaining_quantity * $batch->unit_cost;
        });

        $averageCost = $totalQty > 0 ? $totalCost / $totalQty : 0;

        // به‌روزرسانی موجودی
        $currentInventory->update([
            'physical_quantity' => $totalQty,
            'financial_quantity' => $totalQty,
            'average_cost' => $averageCost,
            'total_value' => $totalCost,
            'last_updated' => now(),
        ]);
    }

    /**
     * تولید شماره بچ
     */
    private function generateBatchNumber(): string
    {
        return 'BATCH-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    /**
     * تولید شماره تراکنش
     */
    private function generateTransactionNumber(string $prefix): string
    {
        return $prefix . '-' . now()->format('Ymd') . '-' . strtoupper(substr(uniqid(), -6));
    }

    /**
     * دریافت تاریخچه تراکنش‌های یک محصول
     */
    public function getProductTransactionHistory(int $productId, ?int $warehouseId = null, ?int $limit = 50)
    {
        $query = WarehouseTransaction::where('product_id', $productId)
            ->with(['warehouse', 'user', 'customer', 'supplier']);

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        return $query->orderBy('transaction_date', 'desc')
            ->orderBy('id', 'desc')
            ->limit($limit)
            ->get();
    }

    /**
     * دریافت گزارش موجودی کل انبار
     */
    public function getWarehouseInventoryReport(int $warehouseId)
    {
        return CurrentInventory::where('warehouse_id', $warehouseId)
            ->with('product')
            ->where('quantity', '>', 0)
            ->orderBy('quantity', 'asc')
            ->get();
    }

    /**
     * دریافت محصولات با موجودی کم
     */
    public function getLowStockProducts(?int $warehouseId = null)
    {
        $query = CurrentInventory::whereHas('product', function ($q) {
            $q->whereColumn('current_inventory.quantity', '<=', 'products.min_stock');
        })->with('product', 'warehouse');

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        return $query->orderBy('quantity', 'asc')->get();
    }

    /**
     * دریافت بچ‌های منقضی یا نزدیک به انقضا
     */
    public function getExpiringBatches(?int $warehouseId = null, int $days = 30)
    {
        $expiryDate = Carbon::now()->addDays($days);

        $query = InventoryBatch::where('remaining_quantity', '>', 0)
            ->whereNotNull('expiry_date')
            ->where('expiry_date', '<=', $expiryDate)
            ->with('product', 'warehouse');

        if ($warehouseId) {
            $query->where('warehouse_id', $warehouseId);
        }

        return $query->orderBy('expiry_date', 'asc')->get();
    }
}

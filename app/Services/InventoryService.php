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
    public function receive(array $data): InventoryBatch
    {
        DB::beginTransaction();

        try {
            // ایجاد بچ جدید
            $batch = InventoryBatch::create([
                'product_id' => $data['product_id'],
                'warehouse_id' => $data['warehouse_id'],
                'batch_number' => $data['batch_number'] ?? $this->generateBatchNumber(),
                'quantity' => $data['quantity'],
                'remaining_quantity' => $data['quantity'],
                'unit_cost' => $data['unit_cost'],
                'total_cost' => $data['quantity'] * $data['unit_cost'],
                'received_date' => $data['received_date'] ?? now(),
                'expiry_date' => $data['expiry_date'] ?? null,
                'supplier_id' => $data['supplier_id'] ?? null,
                'purchase_order_id' => $data['purchase_order_id'] ?? null,
                'notes' => $data['notes'] ?? null,
            ]);

            // ایجاد تراکنش انبار
            $transaction = WarehouseTransaction::create([
                'transaction_number' => $this->generateTransactionNumber('RCV'),
                'type' => 'receive',
                'warehouse_id' => $data['warehouse_id'],
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
                'unit_cost' => $data['unit_cost'],
                'total_cost' => $data['quantity'] * $data['unit_cost'],
                'supplier_id' => $data['supplier_id'] ?? null,
                'user_id' => auth()->id(),
                'transaction_date' => $data['received_date'] ?? now(),
                'status' => 'completed',
                'notes' => $data['notes'] ?? 'دریافت کالا',
            ]);

            // به‌روزرسانی موجودی جاری
            $this->updateCurrentInventory($data['product_id'], $data['warehouse_id']);

            DB::commit();

            Log::info('Inventory received successfully', [
                'batch_id' => $batch->id,
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
            ]);

            return $batch;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error receiving inventory', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * صدور کالا از انبار (با FIFO)
     */
    public function issue(array $data): WarehouseTransaction
    {
        DB::beginTransaction();

        try {
            $product = Product::findOrFail($data['product_id']);

            // بررسی موجودی کافی
            if (!$product->isAvailable($data['quantity'], $data['warehouse_id'])) {
                throw new \Exception("موجودی کافی برای محصول {$product->name} وجود ندارد.");
            }

            // محاسبه COGS بر اساس FIFO
            $costData = $product->calculateCostForSale($data['quantity'], $data['warehouse_id']);

            // ایجاد تراکنش صدور
            $transaction = WarehouseTransaction::create([
                'transaction_number' => $this->generateTransactionNumber('ISS'),
                'type' => 'issue',
                'warehouse_id' => $data['warehouse_id'],
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
                'unit_cost' => $costData['average_cost'],
                'total_cost' => $costData['total_cost'],
                'customer_id' => $data['customer_id'] ?? null,
                'order_id' => $data['order_id'] ?? null,
                'user_id' => auth()->id(),
                'transaction_date' => $data['transaction_date'] ?? now(),
                'status' => 'completed',
                'notes' => $data['notes'] ?? 'صدور کالا',
            ]);

            // کاهش موجودی بچ‌ها
            $this->reduceBatches($data['product_id'], $data['warehouse_id'], $data['quantity'], $transaction->id);

            // به‌روزرسانی موجودی جاری
            $this->updateCurrentInventory($data['product_id'], $data['warehouse_id']);

            DB::commit();

            Log::info('Inventory issued successfully', [
                'transaction_id' => $transaction->id,
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
            ]);

            return $transaction;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error issuing inventory', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
            throw $e;
        }
    }

    /**
     * انتقال کالا بین انباره (Transfer)
     */
    public function transfer(array $data): WarehouseTransaction
    {
        DB::beginTransaction();

        try {
            $product = Product::findOrFail($data['product_id']);

            // بررسی موجودی کافی در انبار مبدا
            if (!$product->isAvailable($data['quantity'], $data['from_warehouse_id'])) {
                throw new \Exception("موجودی کافی در انبار مبدا وجود ندارد.");
            }

            // محاسبه هزینه از انبار مبدا
            $costData = $product->calculateCostForSale($data['quantity'], $data['from_warehouse_id']);

            // ایجاد تراکنش انتقال
            $transaction = WarehouseTransaction::create([
                'transaction_number' => $this->generateTransactionNumber('TRF'),
                'type' => 'transfer',
                'warehouse_id' => $data['from_warehouse_id'],
                'related_warehouse_id' => $data['to_warehouse_id'],
                'product_id' => $data['product_id'],
                'quantity' => $data['quantity'],
                'unit_cost' => $costData['average_cost'],
                'total_cost' => $costData['total_cost'],
                'user_id' => auth()->id(),
                'transaction_date' => $data['transaction_date'] ?? now(),
                'status' => $data['status'] ?? 'pending',
                'notes' => $data['notes'] ?? 'انتقال بین انبار',
            ]);

            // در صورتی که تراکنش تکمیل شده باشد
            if ($transaction->status === 'completed') {
                // کاهش از انبار مبدا
                $this->reduceBatches($data['product_id'], $data['from_warehouse_id'], $data['quantity'], $transaction->id);
                $this->updateCurrentInventory($data['product_id'], $data['from_warehouse_id']);

                // افزایش به انبار مقصد (با همان هزینه میانگین)
                $this->receive([
                    'product_id' => $data['product_id'],
                    'warehouse_id' => $data['to_warehouse_id'],
                    'batch_number' => 'TRF-' . $transaction->transaction_number,
                    'quantity' => $data['quantity'],
                    'unit_cost' => $costData['average_cost'],
                    'received_date' => now(),
                    'notes' => "انتقال از انبار {$data['from_warehouse_id']}",
                ]);
            }

            DB::commit();

            Log::info('Inventory transferred successfully', [
                'transaction_id' => $transaction->id,
                'from' => $data['from_warehouse_id'],
                'to' => $data['to_warehouse_id'],
                'quantity' => $data['quantity'],
            ]);

            return $transaction;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error transferring inventory', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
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

            $oldQuantity = $currentInventory->quantity;
            $quantityDiff = $data['new_quantity'] - $oldQuantity;

            // ایجاد تراکنش تعدیل
            $transaction = WarehouseTransaction::create([
                'transaction_number' => $this->generateTransactionNumber('ADJ'),
                'type' => 'adjustment',
                'warehouse_id' => $data['warehouse_id'],
                'product_id' => $data['product_id'],
                'quantity' => abs($quantityDiff),
                'unit_cost' => $product->average_cost,
                'total_cost' => abs($quantityDiff) * $product->average_cost,
                'user_id' => auth()->id(),
                'transaction_date' => $data['transaction_date'] ?? now(),
                'status' => 'completed',
                'notes' => $data['notes'] ?? "تعدیل موجودی از {$oldQuantity} به {$data['new_quantity']}",
            ]);

            // در صورت کاهش موجودی
            if ($quantityDiff < 0) {
                $this->reduceBatches($data['product_id'], $data['warehouse_id'], abs($quantityDiff), $transaction->id);
            }
            // در صورت افزایش موجودی
            else {
                $this->receive([
                    'product_id' => $data['product_id'],
                    'warehouse_id' => $data['warehouse_id'],
                    'batch_number' => 'ADJ-' . $transaction->transaction_number,
                    'quantity' => $quantityDiff,
                    'unit_cost' => $product->average_cost,
                    'received_date' => now(),
                    'notes' => 'تعدیل موجودی',
                ]);
            }

            // به‌روزرسانی موجودی جاری
            $this->updateCurrentInventory($data['product_id'], $data['warehouse_id']);

            DB::commit();

            Log::info('Inventory adjusted successfully', [
                'transaction_id' => $transaction->id,
                'old_quantity' => $oldQuantity,
                'new_quantity' => $data['new_quantity'],
            ]);

            return $transaction;

        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Error adjusting inventory', [
                'error' => $e->getMessage(),
                'data' => $data,
            ]);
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
     * به‌روزرسانی موجودی جاری
     */
    private function updateCurrentInventory(int $productId, int $warehouseId): void
    {
        $currentInventory = CurrentInventory::firstOrCreate([
            'product_id' => $productId,
            'warehouse_id' => $warehouseId,
        ]);

        $currentInventory->updateFromBatches();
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

<?php

namespace Database\Seeders;

use App\Models\InventoryBatch;
use App\Models\Product;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\WarehouseTransaction;
use Illuminate\Database\Seeder;

class InventoryBatchSeeder extends Seeder
{
    public function run(): void
    {
        // ✅ تغییر از is_active به status = 'active'
        $products = Product::where('status', 'active')->get();

        // ✅ همین کار رو برای Warehouse و Supplier هم انجام بدید
        $warehouses = Warehouse::where('status', 'active')->get();
        $suppliers = Supplier::where('status', 'active')->get();


        if ($products->isEmpty() || $warehouses->isEmpty() || $suppliers->isEmpty()) {
            $this->command->error('❌ ابتدا محصولات، انبارها و تامین‌کنندگان را seed کنید!');
            return;
        }

        $this->command->info('🔄 شروع ایجاد بچ‌های موجودی...');

        foreach ($products as $product) {
            // هر محصول در 1-2 انبار موجودی داشته باشه
            $warehousesToStock = $warehouses->random(rand(1, min(2, $warehouses->count())));

            foreach ($warehousesToStock as $warehouse) {
                // تعداد بچ‌ها برای این محصول در این انبار (2-4 بچ)
                $batchCount = rand(2, 4);

                for ($i = 0; $i < $batchCount; $i++) {
                    $supplier = $suppliers->random();
                    $quantity = rand(50, 500);

                    // قیمت خرید با کمی نوسان (برای شبیه‌سازی FIFO)
                    $baseCost = rand(10000, 100000); // قیمت پایه
                    $unitCost = $baseCost + rand(-5000, 5000);

                    $purchaseDate = now()->subDays(rand(1, 180));

                    // ایجاد تراکنش خرید
                    $transaction = WarehouseTransaction::create([
                        'transaction_type' => 'IN',
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouse->id,
                        'quantity' => $quantity,
                        'reference_type' => 'PURCHASE',
                        'reference_id' => null,
                        'status' => 'APPROVED',
                        'physical_verified' => true,
                        'financial_verified' => true,
                        'created_by' => 1, // admin
                        'transaction_date' => $purchaseDate,
                        'notes' => "خرید اولیه - Batch #" . ($i + 1),
                    ]);

                    // ایجاد بچ موجودی
                    $batch = InventoryBatch::create([
                        'batch_number' => 'BATCH-' . strtoupper(uniqid()),
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouse->id,
                        'supplier_id' => $supplier->id,
                        'transaction_id' => $transaction->id,
                        'received_date' => $purchaseDate,
                        'expiry_date' => null, // اگر نیاز دارید: now()->addMonths(rand(6, 24))
                        'initial_quantity' => $quantity,
                        'remaining_quantity' => $quantity,
                        'unit_cost' => $unitCost,
                        'total_cost' => $quantity * $unitCost,
                        'notes' => "موجودی اولیه - سید شماره {$i}",
                    ]);

                    $this->command->info("✓ بچ {$batch->batch_number} برای محصول '{$product->name}' در انبار '{$warehouse->name}'");
                }
            }
        }

        $this->command->info('✅ بچ‌های موجودی با موفقیت ایجاد شدند.');
    }
}

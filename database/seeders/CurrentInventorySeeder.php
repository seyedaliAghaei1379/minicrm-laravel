<?php

namespace Database\Seeders;

use App\Models\CurrentInventory;
use App\Models\InventoryBatch;
use App\Models\Product;
use App\Models\Warehouse;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CurrentInventorySeeder extends Seeder
{
    public function run(): void
    {
        $this->command->info('شروع محاسبه موجودی جاری...');

        // ✅ پاک کردن داده‌های قبلی
        CurrentInventory::truncate();

        $products = Product::all();
        $warehouses = Warehouse::all();

        $this->command->info("تعداد محصولات: {$products->count()}");
        $this->command->info("تعداد انبارها: {$warehouses->count()}");

        // ✅ Transaction واحد برای همه عملیات
        try {
            DB::beginTransaction();

            foreach ($products as $product) {
                foreach ($warehouses as $warehouse) {
                    // محاسبه از روی بچ‌ها
                    $batches = InventoryBatch::where('product_id', $product->id)
                        ->where('warehouse_id', $warehouse->id)
                        ->where('remaining_quantity', '>', 0)
                        ->orderBy('received_date', 'asc')
                        ->orderBy('id', 'asc')
                        ->get();

                    if ($batches->isEmpty()) {
                        continue;
                    }

                    $physicalQuantity = $batches->sum('remaining_quantity');
                    $totalValue = 0;

                    foreach ($batches as $batch) {
                        $totalValue += ($batch->remaining_quantity * $batch->unit_cost);
                    }

                    $averageCost = $physicalQuantity > 0
                        ? round($totalValue / $physicalQuantity, 2)
                        : 0;

                    // ذخیره موجودی
                    CurrentInventory::create([
                        'product_id' => $product->id,
                        'warehouse_id' => $warehouse->id,
                        'physical_quantity' => round($physicalQuantity, 3),
                        'total_value' => round($totalValue, 2),
                        'average_cost' => $averageCost,
                        'last_updated' => now(),
                    ]);

                    $this->command->line(
                        "محصول: {$product->name} | " .
                        "انبار: {$warehouse->name} | " .
                        "موجودی: " . round($physicalQuantity, 0) . " | " .
                        "ارزش: " . number_format($totalValue, 0)
                    );
                }
            }

            DB::commit(); // ✅ فقط یک commit
            $this->command->info('✅ موجودی جاری با موفقیت محاسبه شد.');

        } catch (\Exception $e) {
            DB::rollBack();
            $this->command->error("❌ خطا در محاسبه موجودی: {$e->getMessage()}");
            throw $e;
        }
    }
}

<?php

namespace Database\Seeders;

use App\Http\Controllers\ProductCategoryController;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {

        $this->call([
            // 1️⃣ سیستم دسترسی
            RolePermissionSeeder::class,
            AdminUserSeeder::class,

            // 2️⃣ موجودیت‌های پایه
            SupplierSeeder::class,
//            WarehouseSeeder::class,
            ProductCategorySeeder::class,
            ProductSeeder::class,
//            CustomerSeeder::class,
//
//            // 3️⃣ موجودی (مهم: ترتیب حفظ شه)
//            InventoryBatchSeeder::class,      // ⚠️ قبل از CurrentInventory
//            CurrentInventorySeeder::class,     // بعد از Batch
//
//            // 4️⃣ تراکنش‌ها
//            OrderSeeder::class,
//            ProformaInvoiceSeeder::class,
        ]);

        $this->command->info('✅ تمام سیدرها با موفقیت اجرا شدند!');
    }
}

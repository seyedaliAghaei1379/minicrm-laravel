<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fa_IR');

        $units = ['عدد', 'جعبه', 'کیلوگرم', 'لیتر', 'متر', 'بسته', 'دستگاه', 'رول', 'ورق'];
        $statuses = ['active', 'inactive', 'discontinued'];

        // دریافت ID های موجود
        $categoryIds = ProductCategory::pluck('id')->toArray();
        $supplierIds = Supplier::pluck('id')->toArray();

        if (empty($categoryIds)) {
            $this->command->error('ابتدا دسته‌بندی‌ها را seed کنید: php artisan db:seed --class=ProductCategorySeeder');
            return;
        }

        foreach (range(1, 150) as $i) {
            $minStock = $faker->numberBetween(5, 30);
            $maxStock = $faker->numberBetween($minStock + 50, $minStock + 200);
            $reorderPoint = $faker->numberBetween($minStock + 5, $minStock + 15);

            Product::create([
                'name' => $faker->words(3, true) . ' ' . $faker->randomElement(['مدل X', 'سری A', 'پریمیوم', 'استاندارد', 'صنعتی']),
                'sku' => 'SKU-' . strtoupper($faker->lexify('???')) . $faker->numerify('####'),
                'barcode' => $faker->optional(0.7)->ean13(),
                'description' => $faker->optional(0.7)->realText(150),
                'category_id' => $faker->randomElement($categoryIds),
                'supplier_id' => $faker->optional(0.8)->randomElement($supplierIds),
                'unit' => $faker->randomElement($units),
                'price' => $faker->randomFloat(2, 10000, 5000000),
                'min_stock' => $minStock,
                'max_stock' => $maxStock,
                'reorder_point' => $reorderPoint,
                'status' => $faker->randomElement($statuses),
                'is_trackable' => $faker->boolean(85),
                'image' => $faker->optional(0.4)->imageUrl(400, 400, 'business'),
                'notes' => $faker->optional(0.2)->sentence,
            ]);
        }

        $this->command->info('تعداد ' . Product::count() . ' محصول با موفقیت ایجاد شد.');
    }
}

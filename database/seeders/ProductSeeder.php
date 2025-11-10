<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Supplier;
use App\Models\Inventory;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fa_IR');
        $suppliers = Supplier::pluck('id')->toArray();
        $categories = ['الکترونیک', 'لوازم خانگی', 'مواد غذایی', 'پوشاک', 'ابزار', 'کتاب', 'دارو', 'محصولات بهداشتی'];
        $units = ['عدد', 'جعبه', 'کیلوگرم', 'لیتر', 'متر', 'بسته'];

        foreach (range(1, 120) as $i) {
            $costPrice = $faker->randomFloat(2, 50000, 5000000);
            $price = $costPrice * $faker->randomFloat(2, 1.15, 2.8); // سود 15% تا 180%
            $stock = $faker->numberBetween(0, 300);
            $minStock = $faker->numberBetween(3, 20);

            $product = Product::create([
                'name' => $faker->words(3, true) . ' ' . $faker->randomElement(['مدل X', 'سری A', 'پریمیوم', 'استاندارد', 'اقتصادی']),
                'sku' => 'PRD-' . strtoupper($faker->lexify('???')) . $faker->numerify('####'),
                'description' => $faker->optional(0.7)->realText(200),
                'price' => round($price, 2),
                'cost_price' => $costPrice,
                'stock_quantity' => $stock,
                'min_stock' => $minStock,
                'category' => $faker->randomElement($categories),
                'unit' => $faker->randomElement($units),
                'is_active' => $faker->boolean(90),
                'notes' => $faker->optional(0.25)->sentence,
                'image' => $faker->optional(0.6)->imageUrl(400, 400, 'technics'),
                'supplier_id' => $faker->optional(0.8)->randomElement($suppliers),
            ]);

            // ایجاد رکورد انبار
            if ($stock > 0) {
                Inventory::create([
                    'product_id' => $product->id,
                    'quantity' => $stock,
                    'min_stock' => $minStock,
                    'max_stock' => $faker->numberBetween(500, 2000),
                    'location' => $faker->randomElement(['قفسه A', 'انبار اصلی', 'قفسه B', 'سردخانه', 'انبار موقت']),
                    'batch_number' => $faker->optional(0.7)->bothify('BATCH-##???'),
                    'expiry_date' => ($date = $faker->optional(0.4)->dateTimeBetween('+1 month', '+2 years'))
                        ? $date->format('Y-m-d')
                        : null,
                    'cost_price' => $costPrice,
                    'notes' => $faker->optional(0.2)->sentence,
                ]);
            }
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\ProductCategory;
use Illuminate\Database\Seeder;

class ProductCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            [
                'name' => 'مواد اولیه تولید',
                'icon' => 'cube',
                'color' => '#3B82F6',
                'children' => [
                    ['name' => 'فلزات و آلیاژها'],
                    ['name' => 'پلاستیک و پلیمرها'],
                    ['name' => 'چوب و MDF'],
                    ['name' => 'شیشه و سرامیک'],
                ]
            ],
            [
                'name' => 'قطعات و اجزاء',
                'icon' => 'cog',
                'color' => '#10B981',
                'children' => [
                    ['name' => 'پیچ و مهره'],
                    ['name' => 'بلبرینگ و یاتاقان'],
                    ['name' => 'موتور و گیربکس'],
                    ['name' => 'قطعات الکترونیکی'],
                ]
            ],
            [
                'name' => 'لوازم بسته‌بندی',
                'icon' => 'box',
                'color' => '#F59E0B',
                'children' => [
                    ['name' => 'کارتن و جعبه'],
                    ['name' => 'نایلون و پلاستیک'],
                    ['name' => 'چسب و نوار'],
                    ['name' => 'برچسب و لیبل'],
                ]
            ],
            [
                'name' => 'ابزار و تجهیزات',
                'icon' => 'wrench',
                'color' => '#EF4444',
                'children' => [
                    ['name' => 'ابزار دستی'],
                    ['name' => 'ابزار برقی'],
                    ['name' => 'ابزار اندازه‌گیری'],
                ]
            ],
            [
                'name' => 'مواد شیمیایی',
                'icon' => 'flask',
                'color' => '#8B5CF6',
                'children' => [
                    ['name' => 'رنگ و پوشش'],
                    ['name' => 'چسب و درزگیر'],
                    ['name' => 'روان‌کننده و روغن'],
                    ['name' => 'مواد شوینده'],
                ]
            ],
            [
                'name' => 'لوازم اداری',
                'icon' => 'clipboard',
                'color' => '#06B6D4',
                'children' => [
                    ['name' => 'کاغذ و دفتر'],
                    ['name' => 'لوازم‌التحریر'],
                    ['name' => 'پوشه و فایل'],
                ]
            ],
            [
                'name' => 'محصولات نهایی',
                'icon' => 'shopping-bag',
                'color' => '#EC4899',
                'children' => [
                    ['name' => 'محصولات سری A'],
                    ['name' => 'محصولات سری B'],
                    ['name' => 'محصولات سری C'],
                ]
            ],
        ];

        foreach ($categories as $index => $categoryData) {
            $children = $categoryData['children'] ?? [];
            unset($categoryData['children']);

            $categoryData['sort_order'] = ($index + 1) * 10;
            $categoryData['is_active'] = true;

            $parent = ProductCategory::create($categoryData);

            foreach ($children as $childIndex => $childData) {
                ProductCategory::create([
                    'name' => $childData['name'],
                    'parent_id' => $parent->id,
                    'icon' => $childData['icon'] ?? null,
                    'color' => $childData['color'] ?? $parent->color,
                    'sort_order' => ($childIndex + 1) * 10,
                    'is_active' => true,
                ]);
            }
        }

        $this->command->info('دسته‌بندی محصولات با موفقیت ایجاد شدند.');
    }
}

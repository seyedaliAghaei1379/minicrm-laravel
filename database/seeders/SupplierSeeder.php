<?php

namespace Database\Seeders;

use App\Models\Supplier;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class SupplierSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fa_IR');
        $cities = ['تهران', 'اصفهان', 'یزد', 'مشهد', 'تبریز', 'کرج', 'قم', 'ساری', 'بندرعباس', 'ارومیه'];
        $terms = ['نقدی', '30 روزه', '60 روزه', 'چک 45 روزه', 'اعتباری 90 روزه', 'پرداخت پس از تحویل'];

        foreach (range(1, 35) as $i) {
            $company = $faker->company . ' ' . $faker->randomElement(['تجارت', 'صنعت', 'پخش', 'واردات', 'تولید', 'نوین']);

            Supplier::create([
                'name' => $faker->firstName . ' ' . $faker->lastName,
                'company_name' => $company,
                'email' => $faker->unique()->companyEmail,
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
                'city' => $faker->randomElement($cities),
                'postal_code' => $faker->postcode,
                'country' => 'ایران',
                'tax_number' => $faker->numerify('###########'),
                'contact_person' => $faker->name,
                'website' => $faker->optional(0.65)->url,
                'notes' => $faker->optional(0.3)->realText(100),
                'is_active' => $faker->boolean(88),
                'balance' => $faker->randomFloat(2, -40000000, 90000000),
                'payment_terms' => $faker->randomElement($terms),
            ]);
        }
    }
}

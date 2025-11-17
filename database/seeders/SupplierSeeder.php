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
        $cities = ['تهران', 'اصفهان', 'شیراز', 'مشهد', 'تبریز', 'کرج', 'قم', 'اهواز'];
        $paymentTerms = ['نقدی', '30 روزه', '60 روزه', '90 روزه', 'چک 3 ماهه', 'اعتباری'];

        foreach (range(1, 40) as $i) {
            Supplier::create([
                'name' => $faker->firstName . ' ' . $faker->lastName,
                'company_name' => $faker->company . ' (تامین‌کننده)',
                'email' => $faker->unique()->safeEmail,
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
                'city' => $faker->randomElement($cities),
                'postal_code' => $faker->postcode,
                'country' => $faker->randomElement(['ایران', 'ترکیه', 'چین', 'امارات', 'آلمان']),
                'tax_number' => $faker->numerify('##########'),
                'contact_person' => $faker->name,
                'website' => $faker->optional(0.5)->domainName,
                'notes' => $faker->optional(0.3)->realText(100),
                'status' => $faker->randomElement(['active', 'active', 'active', 'active', 'inactive', 'blocked']),
                'balance' => $faker->randomFloat(2, -50000000, 80000000),
                'payment_terms' => $faker->randomElement($paymentTerms),
            ]);
        }
    }
}

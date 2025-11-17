<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class CustomerSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fa_IR');
        $cities = ['تهران', 'اصفهان', 'شیراز', 'مشهد', 'تبریز', 'کرج', 'قم', 'اهواز', 'کرمان', 'رشت'];

        foreach (range(1, 60) as $i) {
            $isLegal = $faker->boolean(22);

            $name = $isLegal
                ? $faker->company . ' (شرکت)'
                : $faker->firstName . ' ' . $faker->lastName;

            // تعیین وضعیت مشتری (active / inactive / suspended)
            $statusChance = $faker->numberBetween(1, 100);
            $status = match (true) {
                $statusChance <= 90 => 'active',        // ۹۰٪ فعال
                $statusChance <= 97 => 'inactive',      // ۷٪ غیرفعال
                default => 'suspended',                 // ۳٪ معلق
            };

            Customer::create([
                'name' => $name,
                'email' => $faker->unique()->safeEmail,
                'phone' => $faker->optional(0.75)->phoneNumber,
                'mobile' => $faker->unique()->e164PhoneNumber,
                'national_code' => $isLegal ? null : $faker->numerify('##########'),
                'address' => $faker->address,
                'city' => $faker->randomElement($cities),
                'postal_code' => $faker->postcode,
                'country' => 'ایران',
                'company_name' => $isLegal ? $name : null,
                'economic_code' => $isLegal ? $faker->numerify('###########') : null,
                'registration_number' => $isLegal ? $faker->numerify('######') : null,
                'type' => $isLegal ? 'حقوقی' : 'حقیقی',
                'credit_limit' => $faker->randomFloat(2, 3_000_000, 150_000_000),
                'balance' => $faker->randomFloat(2, -60_000_000, 100_000_000),
                'points' => $faker->numberBetween(0, 8000),
                'birth_date' => $isLegal ? null : $faker->dateTimeBetween('-65 years', '-18 years')->format('Y-m-d'),
                'notes' => $faker->optional(0.35)->realText(120),
                'status' => $status, // 🔹 جایگزین is_active
            ]);
        }

        // ✅ فعال کردن مجدد audit (در صورت نصب پکیج auditing)
        if (class_exists(\OwenIt\Auditing\Models\Audit::class)) {
            Customer::$auditEnabled = true;
        }
    }
}

<?php

namespace Database\Seeders;

use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;

class WarehouseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fa_IR');
        $users = User::pluck('id')->toArray();

        $warehouses = [
            ['name' => 'انبار مرکزی', 'code' => 'WH-001', 'address' => 'تهران، جاده مخصوص کرج'],
            ['name' => 'انبار شمال', 'code' => 'WH-002', 'address' => 'رشت، شهرک صنعتی'],
            ['name' => 'انبار جنوب', 'code' => 'WH-003', 'address' => 'شیراز، بلوار چمران'],
            ['name' => 'انبار شرق', 'code' => 'WH-004', 'address' => 'مشهد، شهرک صنعتی توس'],
        ];

        foreach ($warehouses as $warehouse) {
            Warehouse::create([
                'name' => $warehouse['name'],
                'code' => $warehouse['code'],
                'address' => $warehouse['address'],
                'manager_id' => $faker->optional(0.7)->randomElement($users),
                'status' => 'active',
            ]);
        }
    }
}

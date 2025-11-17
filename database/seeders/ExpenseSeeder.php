<?php

namespace Database\Seeders;

use App\Models\Expense;
use App\Models\Supplier;
use App\Models\Warehouse;
use App\Models\User;
use Illuminate\Database\Seeder;
use Faker\Factory as Faker;
use Carbon\Carbon;

class ExpenseSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('fa_IR');
        $suppliers = Supplier::pluck('id')->toArray();
        $warehouses = Warehouse::pluck('id')->toArray();
        $users = User::pluck('id')->toArray();

        $categories = ['حقوق و دستمزد', 'اجاره', 'برق و آب', 'تعمیرات', 'حمل و نقل', 'تبلیغات', 'مالیات', 'بیمه'];
        $paymentMethods = ['cash', 'card', 'bank_transfer', 'cheque', 'other'];
        $statuses = ['pending', 'paid', 'cancelled'];

        foreach (range(1, 100) as $i) {
            Expense::create([
                'title' => $faker->randomElement($categories) . ' - ' . $faker->monthName,
                'amount' => $faker->randomFloat(2, 500000, 50000000),
                'category' => $faker->randomElement($categories),
                'date' => Carbon::now()->subDays($faker->numberBetween(1, 180)),
                'reference_number' => 'EXP-' . $faker->numerify('######'),
                'supplier_id' => $faker->optional(0.4)->randomElement($suppliers),
                'warehouse_id' => $faker->optional(0.3)->randomElement($warehouses),
                'payment_method' => $faker->randomElement($paymentMethods),
                'status' => $faker->randomElement($statuses),
                'note' => $faker->optional(0.4)->realText(100),
                'attachment' => $faker->optional(0.2)->word . '.pdf',
                'created_by' => $faker->randomElement($users),
                'approved_by' => $faker->optional(0.7)->randomElement($users),
            ]);
        }
    }
}

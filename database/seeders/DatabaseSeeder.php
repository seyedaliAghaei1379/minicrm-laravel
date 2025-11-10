<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // 1. ابتدا نقش‌ها و دسترسی‌ها را ایجاد کن
        $this->call([
            RolePermissionSeeder::class,
            CustomerSeeder::class,
            SupplierSeeder::class,
            ProductSeeder::class,
            OrderSeeder::class,
        ]);

        // 2. سپس کاربر ادمین را ایجاد کن
        $admin = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'مدیر سیستم',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'email_verified_at' => now(),
            ]
        );

        // 3. نقش admin را به کاربر اختصاص بده
        $adminRole = Role::where('name', 'admin')->first();
        if ($adminRole) {
            $admin->roles()->sync([$adminRole->id]);
        }

        $this->command->info('کاربر ادمین ایجاد شد: admin@example.com / password');
        $this->command->warn('لطفاً در محیط تولید رمز عبور را تغییر دهید!');
    }
}

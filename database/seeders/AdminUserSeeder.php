<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
use App\Models\Permission;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        // === ۱. ایجاد نقش‌ها ===
        $admin = Role::updateOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'مدیر کل', 'description' => 'دسترسی کامل به سیستم']
        );

        $manager = Role::updateOrCreate(
            ['name' => 'manager'],
            ['display_name' => 'مدیر فروش', 'description' => 'مدیریت مشتریان، سفارشات و پیش‌فاکتورها']
        );

        $warehouse = Role::updateOrCreate(
            ['name' => 'warehouse'],
            ['display_name' => 'انباردار', 'description' => 'مدیریت موجودی و محصولات']
        );

        $accountant = Role::updateOrCreate(
            ['name' => 'accountant'],
            ['display_name' => 'حسابدار', 'description' => 'مدیریت هزینه‌ها و گزارشات مالی']
        );

        $this->command->info('نقش‌ها با موفقیت ایجاد/به‌روزرسانی شدند.');

        // === ۲. ایجاد کاربر ادمین ===
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'مدیر سیستم',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'), // تغییر بده
                'email_verified_at' => now(),
            ]
        );

        // اختصاص نقش admin
        $adminUser->roles()->syncWithoutDetaching($admin);

        $this->command->info('کاربر ادمین ایجاد شد: admin@example.com / password');

        // === ۳. اختصاص دسترسی‌های کامل به ادمین ===
        $adminPermissions = Permission::all()->pluck('id');
        $admin->permissions()->sync($adminPermissions);

        $this->command->info('دسترسی‌های کامل به نقش "admin" اختصاص یافت.');

        // === ۴. دسترسی‌های پیشنهادی برای نقش‌های دیگر ===
        // مدیر فروش
        $manager->permissions()->sync(
            Permission::whereIn('name', [
                'view dashboard',
                'view customers', 'create customers', 'edit customers',
                'view orders', 'create orders', 'edit orders', 'print orders',
                'view products',
                'view proformas', 'create proformas', 'edit proformas', 'convert proformas', 'print proformas',
                // 🆕 اضافه کردن دسترسی‌های مالی برای مدیر فروش
                'view payments', 'create payments',
                'view installments', 'create installments',
            ])->pluck('id')
        );

        // انباردار
        $warehouse->permissions()->sync(
            Permission::whereIn('name', [
                'view dashboard',
                'view products', 'view inventories', 'manage inventories',
                'view orders',
            ])->pluck('id')
        );

        // حسابدار
        $accountant->permissions()->sync(
            Permission::whereIn('name', [
                'view dashboard',
                'view expenses', 'create expenses', 'edit expenses',
                'view orders', 'view reports',
                // 🆕 اضافه کردن دسترسی‌های کامل مالی برای حسابدار
                'view payments', 'create payments', 'edit payments', 'delete payments', 'manage payments',
                'view installments', 'create installments', 'edit installments', 'delete installments', 'manage installments',
            ])->pluck('id')
        );

        $this->command->info('دسترسی‌های پیشنهادی به نقش‌های دیگر اختصاص یافت.');
        $this->command->warn('رمز عبور پیش‌فرض: password — لطفاً در محیط واقعی تغییر دهید!');
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class RolePermissionSeeder extends Seeder
{
    /**
     * اجرای سیدر برای ایجاد Role و Permission‌ها
     */
    public function run(): void
    {
        // ===============================
        // تعریف ماژول‌ها و اکشن‌ها
        // ===============================
        $modules = [
            'dashboard' => ['view'],
            'customers' => ['view', 'create', 'edit', 'delete', 'export', 'import'],
            'suppliers' => ['view', 'create', 'edit', 'delete'],
            'products' => ['view', 'create', 'edit', 'delete', 'adjust_stock'],
            'product_categories' => ['view', 'create', 'edit', 'delete'],
            'orders' => ['view', 'create', 'edit', 'delete', 'print'],
            'proformas' => ['view', 'create', 'edit', 'delete', 'convert', 'print'],
            'inventory_batches' => ['view', 'create', 'edit', 'delete'],
            'inventories' => ['view', 'manage', 'adjust', 'audit'],
            'warehouse_transactions' => ['view', 'create', 'edit', 'delete'],
            'warehouses' => ['view', 'create', 'edit', 'delete'],
            'expenses' => ['view', 'create', 'edit', 'delete'],
            'reports' => ['view', 'export'],
            'roles' => ['view', 'manage'],
            'users' => ['view', 'create', 'edit', 'delete', 'assign_roles'],
            // 🆕 اضافه کردن ماژول‌های جدید
            'payments' => ['view', 'create', 'edit', 'delete', 'manage'],
            'installments' => ['view', 'create', 'edit', 'delete', 'manage'],
        ];

        // ===============================
        // ایجاد permission‌ها
        // ===============================
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $name = "{$action} {$module}";

                Permission::updateOrCreate(
                    ['name' => $name],
                    [
                        'display_name' => ucwords(str_replace('_', ' ', "{$action} {$module}")),
                        'module' => $module,
                        'action' => $action,
                    ]
                );
            }
        }

        // ===============================
        // ایجاد نقش‌ها (Roles)
        // ===============================
        $admin = Role::updateOrCreate(
            ['name' => 'admin'],
            ['display_name' => 'مدیر کل']
        );

        $manager = Role::updateOrCreate(
            ['name' => 'manager'],
            ['display_name' => 'مدیر فروش']
        );

        $warehouse = Role::updateOrCreate(
            ['name' => 'warehouse'],
            ['display_name' => 'انباردار']
        );

        $accountant = Role::updateOrCreate(
            ['name' => 'accountant'],
            ['display_name' => 'حسابدار']
        );

        $viewer = Role::updateOrCreate(
            ['name' => 'viewer'],
            ['display_name' => 'مشاهده‌گر']
        );

        // ===============================
        // اختصاص دسترسی‌ها به نقش‌ها
        // ===============================

        // مدیر کل — دسترسی کامل
        $admin->permissions()->sync(Permission::all());

        // مدیر فروش — فقط مربوط به فروش، مشتری، پیش‌فاکتور، گزارش، محصول
        $manager->permissions()->sync(
            Permission::whereIn('name', [
                'view dashboard',
                'view customers', 'create customers', 'edit customers', 'delete customers',
                'export customers', 'import customers',
                'view products', 'view product_categories',
                'view orders', 'create orders', 'edit orders', 'delete orders', 'print orders',
                'view proformas', 'create proformas', 'edit proformas', 'delete proformas',
                'convert proformas', 'print proformas',
                'view reports', 'export reports',
                // 🆕 اضافه کردن دسترسی‌های مالی برای مدیر فروش
                'view payments', 'create payments',
                'view installments', 'create installments',
            ])->pluck('id')
        );

        // انباردار — فقط ماژول‌های مرتبط با انبار، محصول، موجودی و بچ‌ها
        $warehouse->permissions()->sync(
            Permission::whereIn('name', [
                'view dashboard',
                'view products',
                'view inventories', 'manage inventories', 'adjust inventories', 'audit inventories',
                'view inventory_batches', 'create inventory_batches', 'edit inventory_batches', 'delete inventory_batches',
                'view warehouse_transactions', 'create warehouse_transactions', 'edit warehouse_transactions',
                'view warehouses',
            ])->pluck('id')
        );

        // حسابدار — ماژول هزینه، گزارش، سفارشات، و تأیید‌ها
        $accountant->permissions()->sync(
            Permission::whereIn('name', [
                'view dashboard',
                'view expenses', 'create expenses', 'edit expenses', 'delete expenses',
                'view reports', 'export reports',
                'view orders',
                'view proformas', 'view suppliers',
                // 🆕 اضافه کردن دسترسی‌های کامل مالی برای حسابدار
                'view payments', 'create payments', 'edit payments', 'delete payments', 'manage payments',
                'view installments', 'create installments', 'edit installments', 'delete installments', 'manage installments',
            ])->pluck('id')
        );

        // مشاهده‌گر — فقط مشاهده تمام بخش‌ها (بدون امکان تغییر)
        $viewer->permissions()->sync(
            Permission::where('action', 'view')->pluck('id')
        );

        // ===============================
        // ایجاد کاربر اولیه برای لاگین
        // ===============================

        $adminUser = User::updateOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'سیدعلی ',
                'password' => Hash::make('admin123'),
//                'status' => 'active',
            ]
        );

        // اتصال نقش به کاربر اصلی
        $adminUser->roles()->sync([$admin->id]);

        // ===============================
        // پیام نهایی لاگ
        // ===============================

        $this->command->info('✅ RolePermissionSeeder اجرا شد و نقش‌ها و مجوزها با موفقیت ایجاد شدند.');
    }
}

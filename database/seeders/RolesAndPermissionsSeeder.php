<?php

namespace Database\Seeders;

use App\Models\Permission;
use App\Models\Role;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    public function run(): void
    {
        // === ماژول‌ها و دسترسی‌ها ===
        $modules = [
            'dashboard'   => ['view'],
            'customers'   => ['view', 'create', 'edit', 'delete'],
            'suppliers'   => ['view', 'create', 'edit', 'delete'],
            'products'    => ['view', 'create', 'edit', 'delete'],
            'orders'      => ['view', 'create', 'edit', 'delete', 'print'],
            'expenses'    => ['view', 'create', 'edit', 'delete'],
            'inventory'   => ['view', 'manage'],
            'users'       => ['view', 'create', 'edit', 'delete'],
            'roles'       => ['view', 'manage'],
            'reports'     => ['view'],
            'proformas'   => ['view', 'create', 'edit', 'delete', 'convert', 'print'],
        ];

        // ایجاد permission ها
        foreach ($modules as $module => $actions) {
            foreach ($actions as $action) {
                $name = "{$action} {$module}";
                Permission::updateOrCreate(
                    ['name' => $name],
                    [
                        'display_name' => $this->getDisplayName($action, $module),
                        'module' => $module,
                        'action' => $action,
                    ]
                );
            }
        }

        $this->command->info('دسترسی‌ها ایجاد شدند.');

        // === ایجاد نقش‌ها ===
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

        $this->command->info('نقش‌ها ایجاد شدند.');

        // === اختصاص دسترسی‌ها به نقش admin ===
        $allPermissions = Permission::all();
        $admin->permissions()->sync($allPermissions->pluck('id'));

        $this->command->info('همه دسترسی‌ها به نقش admin اختصاص یافت.');
    }

    private function getDisplayName($action, $module): string
    {
        $actionNames = [
            'view' => 'مشاهده',
            'create' => 'ایجاد',
            'edit' => 'ویرایش',
            'delete' => 'حذف',
            'manage' => 'مدیریت',
            'print' => 'چاپ',
            'convert' => 'تبدیل'
        ];

        $moduleNames = [
            'dashboard' => 'داشبورد',
            'customers' => 'مشتریان',
            'suppliers' => 'تأمین‌کنندگان',
            'products' => 'محصولات',
            'orders' => 'سفارشات',
            'expenses' => 'هزینه‌ها',
            'inventory' => 'انبار',
            'users' => 'کاربران',
            'roles' => 'نقش‌ها',
            'reports' => 'گزارشات',
            'proformas' => 'پیش‌فاکتورها'
        ];

        $actionFa = $actionNames[$action] ?? $action;
        $moduleFa = $moduleNames[$module] ?? $module;

        return "{$actionFa} {$moduleFa}";
    }
}

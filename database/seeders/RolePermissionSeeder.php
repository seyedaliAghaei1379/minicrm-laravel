<?php

    namespace Database\Seeders;

    use App\Models\Permission;
    use App\Models\Role;
    use App\Models\User;
    use Illuminate\Database\Seeder;

    class RolePermissionSeeder extends Seeder
    {
        // database/seeders/RolePermissionSeeder.php
        // database/seeders/RolePermissionSeeder.php

        public function run(): void
        {
            // === ماژول‌ها ===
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
// for todo
                'projects' => ['view', 'create', 'edit', 'delete'],
                'tasks'    => ['view', 'create', 'edit', 'delete'],
            ];

            // ایجاد permission ها
            foreach ($modules as $module => $actions) {
                foreach ($actions as $action) {
                    $name = "{$action} {$module}";
                    Permission::updateOrCreate(
                        ['name' => $name],
                        [
                            'display_name' => ucwords("{$action} " . str_replace('_', ' ', $module)),
                            'module' => $module,
                            'action' => $action,
                        ]
                    );
                }
            }

            // === نقش‌ها ===
            $admin = Role::updateOrCreate(['name' => 'admin'], ['display_name' => 'مدیر کل']);
            $manager = Role::updateOrCreate(['name' => 'manager'], ['display_name' => 'مدیر فروش']);
            $warehouse = Role::updateOrCreate(['name' => 'warehouse'], ['display_name' => 'انباردار']);
            $accountant = Role::updateOrCreate(['name' => 'accountant'], ['display_name' => 'حسابدار']);

            // === اختصاص دسترسی به نقش‌ها ===

            // ادمین: همه چیز
            $admin->permissions()->sync(Permission::all());

            // مدیر فروش
            $manager->permissions()->sync(
                Permission::whereIn('name', [
                    'view dashboard',
                    'view customers', 'create customers', 'edit customers',
                    'view orders', 'create orders', 'edit orders', 'print orders',
                    'view products',
                    'view proformas', 'create proformas', 'edit proformas', 'convert proformas', 'print proformas',
                ])->pluck('id')
            );

            // انباردار
            $warehouse->permissions()->sync(
                Permission::whereIn('name', [
                    'view dashboard',
                    'view products', 'view inventory', 'manage inventory',
                    'view orders',
                ])->pluck('id')
            );

            // حسابدار
            $accountant->permissions()->sync(
                Permission::whereIn('name', [
                    'view dashboard',
                    'view expenses', 'create expenses', 'edit expenses',
                    'view orders', 'view reports',
                ])->pluck('id')
            );
        }
    }

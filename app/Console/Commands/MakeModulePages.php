<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class MakeModulePages extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'make:module-pages';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create Blade pages for all modules in Persian';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $modules = [
            'customers' => 'مشتریان',
            'orders' => 'سفارشات',
            'suppliers' => 'تامین‌کننده‌ها',
            'products' => 'محصولات',
            'users' => 'کاربران',
            'expenses' => 'هزینه‌ها',
            'inventories' => 'انبار'
        ];

        foreach ($modules as $folder => $title) {
            $path = resource_path("views/{$folder}");
            if (!File::exists($path)) {
                File::makeDirectory($path, 0755, true);
            }

            $file = $path . '/index.blade.php';
            if (!File::exists($file)) {
                $content = <<<BLADE
<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 dark:text-gray-200 leading-tight">
            {$title}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white dark:bg-gray-800 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900 dark:text-gray-100">
                    صفحه {$title}
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
BLADE;
                File::put($file, $content);
                $this->info("Created: {$file}");
            } else {
                $this->info("Already exists: {$file}");
            }
        }

        $this->info('All module pages have been created!');
        return 0;
    }
}

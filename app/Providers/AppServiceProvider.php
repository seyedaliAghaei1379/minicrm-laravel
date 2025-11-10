<?php

namespace App\Providers;

use Illuminate\Support\ServiceProvider;
use Illuminate\Support\Facades\Blade;
use App\Helpers\DateHelper;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Blade Directive برای نمایش تاریخ شمسی
        Blade::directive('jalali', function ($expression) {
            return "<?php echo \App\Helpers\DateHelper::toJalali($expression); ?>";
        });

        // Blade Directive برای نمایش تاریخ و زمان شمسی
        Blade::directive('jalaliDateTime', function ($expression) {
            return "<?php echo \App\Helpers\DateHelper::toJalali($expression, 'Y/m/d H:i'); ?>";
        });

        // Blade Directive برای نمایش تاریخ شمسی کامل
        Blade::directive('jalaliFull', function ($expression) {
            return "<?php echo \App\Helpers\DateHelper::toJalali($expression, 'l j F Y'); ?>";
        });
    }
}

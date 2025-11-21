<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('system_settings', function (Blueprint $table) {
            $table->id();
            $table->string('key')->unique()->comment('کلید تنظیمات');
            $table->text('value')->nullable()->comment('مقدار');
            $table->string('type')->default('string')->comment('نوع داده: string, boolean, integer, json');
            $table->string('group')->nullable()->comment('گروه تنظیمات');
            $table->string('label')->nullable()->comment('برچسب نمایشی');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->timestamps();

            $table->index('key');
            $table->index('group');
        });

        // اضافه کردن تنظیمات پیش‌فرض
        DB::table('system_settings')->insert([
            [
                'key' => 'inventory_valuation_method',
                'value' => 'FIFO',
                'type' => 'string',
                'group' => 'inventories',
                'label' => 'روش ارزیابی موجودی',
                'description' => 'روش محاسبه بهای تمام شده (FIFO, LIFO, AVERAGE)',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'key' => 'low_stock_alert_enabled',
                'value' => '1',
                'type' => 'boolean',
                'group' => 'inventories',
                'label' => 'هشدار موجودی کم',
                'description' => 'فعال/غیرفعال کردن هشدار موجودی کم',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }

    public function down(): void
    {
        Schema::dropIfExists('system_settings');
    }
};

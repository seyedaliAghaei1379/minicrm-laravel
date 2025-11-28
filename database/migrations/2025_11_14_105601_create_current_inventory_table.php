<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('current_inventory', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();

            // موجودی فیزیکی (برای انباردار - بدون قیمت)
            $table->decimal('physical_quantity', 15, 3)->default(0)
                ->comment('موجودی فیزیکی کل');

            // ✅ موجودی رزرو شده
            $table->decimal('reserved_quantity', 15, 3)->default(0)
                ->comment('موجودی رزرو شده برای سفارشات');

            // ✅ موجودی قابل فروش (محاسباتی)
            // available_quantity = physical_quantity - reserved_quantity

            // ارزش مالی (فقط برای نقش مالی)
            $table->decimal('total_value', 15, 2)->default(0)
                ->comment('ارزش کل موجودی');
            $table->decimal('average_cost', 15, 2)->default(0)
                ->comment('میانگین قیمت تمام شده');

            $table->timestamp('last_updated')->useCurrent()->useCurrentOnUpdate()
                ->comment('آخرین به‌روزرسانی');

            $table->timestamps();

            // ایندکس‌ها
            $table->unique(['product_id', 'warehouse_id'], 'unique_product_warehouse');
            $table->index('product_id');
            $table->index('warehouse_id');
            $table->index('last_updated');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('current_inventory');
    }
};

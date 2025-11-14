<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('product_code', 50)->unique()->comment('کد محصول');
            $table->string('name')->comment('نام محصول');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->string('category')->nullable()->comment('دسته‌بندی');
            $table->string('unit', 50)->default('عدد')->comment('واحد اندازه‌گیری');
            $table->integer('min_stock_alert')->default(5)->comment('حداقل موجودی برای هشدار');
            $table->string('image')->nullable()->comment('تصویر محصول');
            $table->boolean('is_active')->default(true)->comment('وضعیت فعال/غیرفعال');
            $table->text('notes')->nullable()->comment('یادداشت');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->index(['product_code', 'name']);
            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

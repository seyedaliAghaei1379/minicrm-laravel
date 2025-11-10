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
            $table->string('name');
            $table->string('sku')->unique(); // کد منحصربه‌فرد محصول
            $table->text('description')->nullable(); // توضیحات محصول
            $table->decimal('price', 12, 2); // قیمت
            $table->decimal('cost_price', 12, 2)->nullable(); // قیمت تمام شده
            $table->integer('stock_quantity')->default(0); // موجودی
            $table->integer('min_stock')->default(5); // حداقل موجودی هشدار
            $table->string('category')->nullable(); // دسته‌بندی
            $table->string('unit')->default('عدد'); // واحد اندازه‌گیری
            $table->boolean('is_active')->default(true); // فعال/غیرفعال
            $table->text('notes')->nullable(); // توضیحات اضافی
            $table->string('image')->nullable(); // تصویر محصول
            $table->unsignedBigInteger('supplier_id')->nullable();
            $table->timestamps();

            $table->foreign('supplier_id')
                ->references('id')->on('suppliers')
                ->nullOnDelete();

            // ایندکس‌ها برای جستجوی بهتر
            $table->index(['sku', 'name']);
            $table->index('category');
            $table->index('is_active');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};

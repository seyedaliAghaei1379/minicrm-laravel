<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->integer('quantity')->default(0);
            $table->integer('min_stock')->default(0); // حداقل موجودی
            $table->integer('max_stock')->default(1000); // حداکثر موجودی
            $table->string('location')->nullable(); // محل نگهداری
            $table->string('batch_number')->nullable(); // شماره بچ
            $table->date('expiry_date')->nullable(); // تاریخ انقضا
            $table->decimal('cost_price', 10, 2)->nullable(); // قیمت تمام شده
            $table->text('notes')->nullable(); // توضیحات
            $table->timestamps();

            // ایندکس برای جستجوی بهتر
            $table->index(['product_id', 'location']);
            $table->index('batch_number');
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventories');
    }
};

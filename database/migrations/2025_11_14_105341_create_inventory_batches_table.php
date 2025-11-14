<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('inventory_batches', function (Blueprint $table) {
            $table->id();
            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();

            // اطلاعات خرید
            $table->date('purchase_date')->comment('تاریخ خرید');
            $table->string('purchase_reference', 100)->nullable()->comment('شماره فاکتور خرید');
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();

            // مقادیر
            $table->decimal('original_quantity', 15, 3)->comment('مقدار اولیه');
            $table->decimal('current_quantity', 15, 3)->comment('مقدار فعلی');

            // قیمت (فقط برای نقش مالی قابل مشاهده)
            $table->decimal('unit_cost', 15, 2)->comment('قیمت واحد خرید');

            // وضعیت
            $table->boolean('is_depleted')->default(false)->comment('آیا تمام شده؟');

            // تاریخ انقضا (اختیاری)
            $table->date('expiry_date')->nullable()->comment('تاریخ انقضا');
            $table->string('batch_number')->nullable()->comment('شماره بچ');

            $table->timestamps();

            // ایندکس مهم برای FIFO
            $table->index(['product_id', 'warehouse_id', 'is_depleted', 'purchase_date'], 'idx_fifo_lookup');
            $table->index('purchase_date');
            $table->index('expiry_date');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_batches');
    }
};

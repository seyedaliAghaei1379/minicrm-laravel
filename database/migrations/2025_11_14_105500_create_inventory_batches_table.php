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

            // شماره یکتای بچ
            $table->string('batch_number', 50)->unique()->comment('شماره یکتای بچ');

            // روابط خارجی
            $table->foreignId('product_id')->constrained('products')->cascadeOnDelete();
            $table->foreignId('warehouse_id')->constrained('warehouses')->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('suppliers')->cascadeOnDelete();
            $table->foreignId('transaction_id')->nullable()
                ->constrained('warehouse_transactions')->nullOnDelete()
                ->comment('ارتباط با تراکنش انبار');

            // تاریخ‌ها
            $table->date('manufactured_date')->nullable()->comment('تاریخ تولید');
            $table->date('received_date')->comment('تاریخ دریافت');
            $table->date('expiry_date')->nullable()->comment('تاریخ انقضا');

            // مقادیر کمیتی
            $table->decimal('initial_quantity', 15, 3)->comment('مقدار اولیه دریافتی');
            $table->decimal('remaining_quantity', 15, 3)->comment('مقدار باقیمانده');

            // مالی
            $table->decimal('unit_cost', 15, 2)->comment('قیمت واحد به ریال');
            $table->decimal('total_cost', 15, 2)->comment('مبلغ کل بچ');

            // یادداشت
            $table->text('notes')->nullable()->comment('یادداشت‌ها');

            $table->timestamps();

            // ایندکس‌های بهینه‌سازی
            $table->index(['product_id', 'warehouse_id', 'remaining_quantity', 'received_date'], 'idx_fifo_lookup');
            $table->index('received_date', 'idx_received_date');
            $table->index('expiry_date', 'idx_expiry_date');
            $table->index('transaction_id', 'idx_transaction_id'); // ✅ اضافه شد
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('inventory_batches');
    }
};

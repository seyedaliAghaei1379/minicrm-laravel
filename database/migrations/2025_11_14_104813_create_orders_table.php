<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique();

            // روابط
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('set null');

            // فیلدهای مالی FIFO
            $table->decimal('subtotal', 15, 2)->comment('جمع قیمت محصولات');
            $table->decimal('total_price', 12, 2)->comment('جمع کل سفارش');
            $table->decimal('discount', 12, 2)->default(0)->comment('تخفیف');
            $table->decimal('tax', 12, 2)->default(0)->comment('مالیات');
            $table->decimal('shipping_cost', 12, 2)->default(0)->comment('هزینه ارسال');
            $table->decimal('final_price', 12, 2)->comment('مبلغ نهایی');

            // فیلدهای FIFO برای محاسبه سود
            $table->decimal('total_cost', 15, 2)->nullable()->comment('بهای تمام شده کل (FIFO)');
            $table->decimal('gross_profit', 15, 2)->nullable()->comment('سود ناخالص');
            $table->decimal('profit_margin', 8, 2)->nullable()->comment('درصد سود');

            // وضعیت‌ها (به ترتیب منطقی)
            $table->enum('status', [
                'pending',
                'confirmed',
                'processing',
                'shipped',
                'delivered',
                'cancelled'
            ])->default('pending');

            $table->enum('warehouse_status', [
                'pending',
                'preparing',
                'ready_to_ship',
                'shipped',
                'delivered'
            ])->default('pending');

            $table->enum('payment_status', [
                'pending',
                'paid',
                'partial',
                'failed',
                'refunded',
                'installment'
            ])->default('pending');

            // فیلدهای مدیریت انبار
            $table->foreignId('assigned_to')->nullable()->constrained('users')->onDelete('set null')
                ->comment('مدیر انبار مسئول');
            $table->text('warehouse_notes')->nullable()->comment('یادداشت‌های انبار');

            // اطلاعات پرداخت و آدرس
            $table->string('payment_method')->nullable();
            $table->text('shipping_address')->nullable();
            $table->text('billing_address')->nullable();
            $table->text('notes')->nullable();
            $table->text('customer_notes')->nullable();

            // تاریخ‌ها
            $table->timestamp('ordered_at')->nullable();
            $table->timestamp('prepared_at')->nullable()->comment('زمان شروع آماده‌سازی');
            $table->timestamp('ready_at')->nullable()->comment('زمان آماده شدن');
            $table->timestamp('shipped_at')->nullable();
            $table->timestamp('delivered_at')->nullable();

            $table->softDeletes();
            $table->timestamps();

            // ایندکس‌ها
            $table->index(['order_number', 'customer_id']);
            $table->index('status');
            $table->index('warehouse_status');
            $table->index('payment_status');
            $table->index('ordered_at');
            $table->index('assigned_to');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

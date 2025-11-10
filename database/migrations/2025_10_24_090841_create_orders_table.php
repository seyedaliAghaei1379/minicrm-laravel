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
            $table->string('order_number')->unique(); // شماره سفارش منحصربه‌فرد
            $table->foreignId('customer_id')->constrained()->onDelete('cascade');
            $table->decimal('total_price', 12, 2); // جمع کل سفارش
            $table->decimal('discount', 12, 2)->default(0); // تخفیف
            $table->decimal('tax', 12, 2)->default(0); // مالیات
            $table->decimal('shipping_cost', 12, 2)->default(0); // هزینه ارسال
            $table->decimal('final_price', 12, 2); // مبلغ نهایی
            $table->enum('status', ['pending', 'confirmed', 'processing', 'shipped', 'delivered', 'cancelled'])->default('pending');
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'refunded'])->default('pending');
            $table->string('payment_method')->nullable(); // روش پرداخت
            $table->text('shipping_address')->nullable(); // آدرس ارسال
            $table->text('billing_address')->nullable(); // آدرس صورتحساب
            $table->text('notes')->nullable(); // یادداشت‌های سفارش
            $table->text('customer_notes')->nullable(); // یادداشت‌های مشتری
            $table->timestamp('ordered_at')->nullable(); // تاریخ سفارش
            $table->timestamp('shipped_at')->nullable(); // تاریخ ارسال
            $table->timestamp('delivered_at')->nullable(); // تاریخ تحویل
            $table->timestamps();

            $table->index(['order_number', 'customer_id']);
            $table->index('status');
            $table->index('payment_status');
            $table->index('ordered_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};

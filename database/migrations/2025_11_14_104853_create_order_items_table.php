<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('order_items', function (Blueprint $table) {
            $table->id();

            // ارتباط با سفارش
            $table->foreignId('order_id')
                ->constrained('orders')
                ->onDelete('cascade')
                ->comment('شناسه سفارش');

            // ارتباط با محصول
            $table->foreignId('product_id')
                ->constrained('products')
                ->onDelete('restrict')
                ->comment('شناسه محصول');

            // اطلاعات مقدار و قیمت فروش
            $table->decimal('quantity', 15, 3)
                ->comment('تعداد/مقدار محصول');

            $table->decimal('unit_price', 15, 2)
                ->comment('قیمت فروش واحد');

            $table->decimal('total_price', 15, 2)
                ->comment('قیمت فروش کل (quantity × unit_price)');

            // اطلاعات بهای تمام شده (FIFO)
            $table->decimal('cost_price', 15, 2)
                ->nullable()
                ->comment('بهای تمام شده واحد (میانگین وزنی از بچ‌های مصرف شده)');

            $table->decimal('total_cost', 15, 2)
                ->nullable()
                ->comment('بهای تمام شده کل (مجموع هزینه بچ‌های مصرف شده)');

            // محاسبات سود
            $table->decimal('profit', 15, 2)
                ->nullable()
                ->comment('سود خالص این آیتم (total_price - total_cost)');

            $table->decimal('profit_margin', 8, 2)
                ->nullable()
                ->comment('درصد سود (profit / total_price × 100)');

            // اطلاعات تخفیف (اختیاری)
            $table->decimal('discount_amount', 15, 2)
                ->default(0)
                ->comment('مبلغ تخفیف');

            $table->decimal('discount_percentage', 8, 2)
                ->default(0)
                ->comment('درصد تخفیف');

            // اطلاعات مالیات (اختیاری)
            $table->decimal('tax_rate', 8, 2)
                ->default(0)
                ->comment('نرخ مالیات (درصد)');

            $table->decimal('tax_amount', 15, 2)
                ->default(0)
                ->comment('مبلغ مالیات');

            // توضیحات
            $table->text('notes')
                ->nullable()
                ->comment('یادداشت‌های مربوط به این آیتم');

            // تاریخ‌ها
            $table->timestamps();
            $table->softDeletes();

            // ایندکس‌ها برای بهبود کارایی
            $table->index('order_id');
            $table->index('product_id');
            $table->index(['order_id', 'product_id']);
            $table->index('created_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('order_items');
    }
};

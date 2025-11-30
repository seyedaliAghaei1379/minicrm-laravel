<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('customer_ledgers', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();

            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('payment_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('installment_id')->nullable()->constrained()->nullOnDelete();

            $table->enum('type', [
                'debit',                    // بدهکاری (فروش)
                'credit',                   // بستانکاری (پرداخت)
                'adjustment-increase',      // تعدیل افزایشی
                'adjustment-decrease',      // تعدیل کاهشی
                'refund',                   // مرجوعی
                'installment-generation',   // ایجاد قسط
                'installment-payment'       // پرداخت قسط
            ]);

            $table->decimal('amount', 15, 2);
            $table->decimal('balance', 15, 2)->default(0); // ⚠️ اضافه کنید (مانده حساب)

            $table->text('description')->nullable();

            $table->timestamps();

            // ✅ Index ها برای performance
            $table->index(['customer_id', 'created_at']);
            $table->index(['order_id']);
            $table->index(['payment_id']);
        });

    }

    public function down(): void
    {
        Schema::dropIfExists('customer_ledgers');
    }
};

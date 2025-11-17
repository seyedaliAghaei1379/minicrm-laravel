<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('warehouse_transactions', function (Blueprint $table) {
            $table->id();
            $table->enum('transaction_type', ['IN', 'OUT', 'TRANSFER', 'ADJUSTMENT'])
                ->comment('نوع تراکنش');

            $table->foreignId('product_id')->constrained()->onDelete('cascade');
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();

            $table->decimal('quantity', 15, 3)->comment('مقدار');

            // ارجاع
            $table->string('reference_type', 50)->nullable()
                ->comment('نوع ارجاع: PURCHASE, SALE, PRODUCTION, RETURN');
            $table->unsignedBigInteger('reference_id')->nullable()
                ->comment('شناسه فاکتور/سفارش');

            // وضعیت تایید
            $table->enum('status', ['PENDING', 'APPROVED', 'REJECTED'])->default('PENDING');
            $table->boolean('physical_verified')->default(false)
                ->comment('تایید فیزیکی توسط انباردار');
            $table->boolean('financial_verified')->default(false)
                ->comment('تایید مالی');

            // کاربران
            $table->foreignId('created_by')->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('verified_by')->nullable()->constrained('users')->nullOnDelete();

            $table->date('transaction_date')->comment('تاریخ تراکنش');
            $table->text('notes')->nullable();

            $table->timestamp('approved_at')->nullable();
            $table->softDeletes();
            $table->timestamps();


            $table->index(['status', 'transaction_date']);
            $table->index(['product_id', 'warehouse_id']);
            $table->index('reference_type');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('warehouse_transactions');
    }
};

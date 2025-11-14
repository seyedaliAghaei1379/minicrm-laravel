<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();

            $table->string('title')->comment('عنوان هزینه');
            $table->decimal('amount', 15, 2)->comment('مبلغ');
            $table->string('category', 100)->comment('دسته‌بندی');
            $table->date('date')->comment('تاریخ هزینه');

            // فیلدهای اضافی
            $table->string('reference_number', 100)->nullable()->comment('شماره مرجع/فاکتور');
            $table->foreignId('supplier_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('warehouse_id')->nullable()->constrained()->nullOnDelete();
            $table->enum('payment_method', ['cash', 'card', 'bank_transfer', 'cheque', 'other'])->nullable();
            $table->enum('status', ['pending', 'paid', 'cancelled'])->default('paid');

            $table->text('note')->nullable()->comment('توضیحات');
            $table->string('attachment')->nullable()->comment('فایل پیوست');

            $table->foreignId('created_by')->nullable()->constrained('users')->onDelete('cascade');
            $table->foreignId('approved_by')->nullable()->constrained('users')->nullOnDelete();

            $table->timestamps();
            $table->softDeletes();

            $table->index('category');
            $table->index('date');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};

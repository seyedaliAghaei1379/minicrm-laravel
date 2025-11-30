<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('installments', function (Blueprint $table) {
            $table->id();

            $table->foreignId('customer_id')->constrained()->cascadeOnDelete();
            $table->foreignId('order_id')->nullable()->constrained()->nullOnDelete();

            $table->decimal('amount', 15, 2);
            $table->unsignedInteger('installment_number'); // ⚠️ اضافه کنید (شماره قسط)
            $table->decimal('paid_amount', 15, 2)->default(0);
            $table->date('due_date');

            $table->enum('status', [
                'unpaid',
                'partial',
                'paid',
                'overdue'
            ])->default('unpaid');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('installments');
    }
};

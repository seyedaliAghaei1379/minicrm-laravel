<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('transaction_batch_details', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transaction_id')->constrained('warehouse_transactions')->onDelete('cascade');
            $table->foreignId('batch_id')->constrained('inventory_batches')->onDelete('cascade');
            $table->decimal('quantity_used', 15, 3)->comment('چقدر از این بچ استفاده شده');
            $table->decimal('unit_cost', 15, 2)->comment('قیمت واحد (کپی از بچ)');
            $table->decimal('total_cost', 15, 2)->storedAs('quantity_used * unit_cost')
                ->comment('هزینه کل');

            $table->timestamps();

            $table->index('transaction_id');
            $table->index('batch_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('transaction_batch_details');
    }
};

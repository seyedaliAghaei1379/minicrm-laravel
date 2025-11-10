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
        Schema::table('order_items', function (Blueprint $table) {
            $table->decimal('cost_price', 12, 2)->nullable()->after('unit_price')->comment('قیمت تمام شده واحد');
            $table->decimal('total_cost', 12, 2)->nullable()->after('total_price')->comment('قیمت تمام شده کل');
            $table->decimal('profit', 12, 2)->nullable()->after('total_cost')->comment('سود');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropColumn(['cost_price', 'total_cost', 'profit']);
        });
    }
};

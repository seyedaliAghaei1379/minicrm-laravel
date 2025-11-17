<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('company_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->nullable();
            $table->string('tax_number')->nullable(); // شماره مالیاتی
            $table->string('contact_person')->nullable(); // شخص رابط
            $table->string('website')->nullable();
            $table->text('notes')->nullable();
            $table->enum('status', ['active', 'inactive', 'blocked'])->default('active'); // تغییر از is_active به status
            $table->decimal('balance', 12, 2)->default(0); // مانده حساب
            $table->string('payment_terms')->nullable(); // شرایط پرداخت
            $table->timestamps();
            $table->softDeletes();
            $table->index(['name', 'company_name']);
            $table->index('status'); // تغییر از is_active به status
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};

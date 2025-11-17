<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('mobile')->nullable(); // موبایل
            $table->string('national_code')->nullable(); // کد ملی
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->default('ایران');
            $table->string('company_name')->nullable(); // نام شرکت
            $table->string('economic_code')->nullable(); // کد اقتصادی
            $table->string('registration_number')->nullable(); // شماره ثبت
            $table->enum('type', ['حقیقی', 'حقوقی'])->default('حقیقی'); // نوع مشتری
            $table->decimal('credit_limit', 12, 2)->default(0); // سقف اعتبار
            $table->decimal('balance', 12, 2)->default(0); // مانده حساب
            $table->integer('points')->default(0); // امتیاز وفاداری
            $table->date('birth_date')->nullable(); // تاریخ تولد
            $table->text('notes')->nullable();
            // 🔹 فیلد وضعیت برای هماهنگی با سایر مدل‌ها (active, inactive, suspended)
            $table->enum('status', ['active', 'inactive', 'suspended'])->default('active');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['name', 'email', 'phone']);
            $table->index('type');
            $table->index('status');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('customers');
    }
};

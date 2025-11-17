<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('audit_logs', function (Blueprint $table) {
            $table->id();

            // فیلدهای اصلی
            $table->string('table_name', 50)->nullable()->comment('نام جدول');
            $table->unsignedBigInteger('record_id')->nullable()->comment('شناسه رکورد');
            $table->enum('action', ['INSERT', 'UPDATE', 'DELETE', 'created', 'updated', 'deleted'])->comment('نوع عملیات');

            // فیلدهای اضافی برای پکیج Auditing
            $table->text('description')->nullable()->comment('توضیحات');
            $table->morphs('auditable'); // این خط auditable_id و auditable_type رو می‌سازه

            $table->json('old_values')->nullable()->comment('مقادیر قبلی');
            $table->json('new_values')->nullable()->comment('مقادیر جدید');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('ip_address', 45)->nullable();
            $table->string('user_agent')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['table_name', 'record_id']);
            $table->index('user_id');
            $table->index('created_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('audit_logs');
    }
};

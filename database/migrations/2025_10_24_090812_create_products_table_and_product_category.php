<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('product_categories', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('نام دسته‌بندی');
            $table->string('slug')->unique()->comment('نامک URL');
            $table->text('description')->nullable()->comment('توضیحات دسته‌بندی');
            $table->foreignId('parent_id')->nullable()->constrained('product_categories')->nullOnDelete()->comment('دسته والد');
            $table->string('icon')->nullable()->comment('آیکون دسته');
            $table->string('color')->nullable()->comment('رنگ دسته');
            $table->integer('sort_order')->default(0)->comment('ترتیب نمایش');
            $table->boolean('is_active')->default(true)->comment('وضعیت فعال/غیرفعال');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index('parent_id');
            $table->index('is_active');
            $table->index('sort_order');
        });

        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name')->comment('نام محصول');
            $table->string('sku', 100)->unique()->nullable()->comment('کد SKU');
            $table->string('barcode', 100)->unique()->nullable()->comment('بارکد');
            $table->text('description')->nullable()->comment('توضیحات');
            $table->foreignId('category_id')->nullable()->constrained('product_categories')->nullOnDelete()->comment('دسته‌بندی');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete()->comment('تامین‌کننده پیش‌فرض');
            $table->string('unit', 50)->default('عدد')->comment('واحد اندازه‌گیری');
            $table->decimal('price', 15, 2)->default(0)->comment('قیمت فروش');
            $table->decimal('min_stock', 15, 2)->default(5)->comment('حداقل موجودی');
            $table->decimal('max_stock', 15, 2)->nullable()->comment('حداکثر موجودی');
            $table->decimal('reorder_point', 15, 2)->nullable()->comment('نقطه سفارش مجدد');
            $table->enum('status', ['active', 'inactive', 'discontinued'])->default('active')->comment('وضعیت');
            $table->string('image')->nullable()->comment('تصویر محصول');
            $table->text('notes')->nullable()->comment('یادداشت');
            $table->boolean('is_trackable')->default(true)->comment('آیا موجودی ردیابی می‌شود؟');
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->softDeletes();

            $table->index(['name', 'sku', 'barcode']);
            $table->index('category_id');
            $table->index('supplier_id');
            $table->index('status');
            $table->index('is_trackable');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
        Schema::dropIfExists('product_categories');
    }
};

@extends('layouts.sidebar')
@section('title', 'ایجاد محصول جدید')
@section('page-title', 'ایجاد محصول جدید')

@push('styles')
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
    <style>
        /* استایل سوئیچ */
        .toggle-switch {
            position: relative;
            display: inline-block;
            width: 60px;
            height: 34px;
        }

        .toggle-switch input {
            opacity: 0;
            width: 0;
            height: 0;
        }

        .toggle-slider {
            position: absolute;
            cursor: pointer;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: #ccc;
            transition: .4s;
            border-radius: 34px;
        }

        .toggle-slider:before {
            position: absolute;
            content: "";
            height: 26px;
            width: 26px;
            left: 4px;
            bottom: 4px;
            background-color: white;
            transition: .4s;
            border-radius: 50%;
        }

        input:checked + .toggle-slider {
            background-color: #3b82f6;
        }

        input:checked + .toggle-slider:before {
            transform: translateX(26px);
        }

        /* انیمیشن‌ها */
        .fade-enter-active,
        .fade-leave-active {
            transition: opacity 150ms ease;
        }

        .fade-enter-from,
        .fade-leave-to {
            opacity: 0;
        }

        .slide-down-enter-active,
        .slide-down-leave-active {
            transition: all 200ms ease;
        }

        .slide-down-enter-from,
        .slide-down-leave-to {
            opacity: 0;
            transform: translateY(-10px);
        }
    </style>
@endpush

@section('content')
    <div x-data="productForm()" x-init="init()" class="space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">ایجاد محصول جدید</h1>
                <p class="text-gray-600 mt-1">اطلاعات محصول جدید را وارد کنید</p>
            </div>
            <div>
                <a href="{{ route('products.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all shadow hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- فرم اصلی -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
            <div class="p-6">
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data"
                      @submit.prevent="submitForm" id="productForm">
                    @csrf

                    <!-- اطلاعات اصلی -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            اطلاعات اصلی
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    نام محصول <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       x-model="form.name"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       id="name"
                                       name="name"
                                       placeholder="نام کامل محصول"
                                       required>
                                <template x-if="errors.name">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.name"></p>
                                </template>
                            </div>

                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700 mb-2">
                                    کد SKU
                                </label>
                                <input type="text"
                                       x-model="form.sku"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       id="sku"
                                       name="sku"
                                       placeholder="خالی بگذارید تا خودکار ایجاد شود">
                                <template x-if="errors.sku">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.sku"></p>
                                </template>
                            </div>

                            <div>
                                <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">
                                    بارکد
                                </label>
                                <input type="text"
                                       x-model="form.barcode"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       id="barcode"
                                       name="barcode"
                                       placeholder="بارکد محصول">
                                <template x-if="errors.barcode">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.barcode"></p>
                                </template>
                            </div>

                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    دسته‌بندی
                                </label>
                                <select x-model="form.category_id"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        id="category_id"
                                        name="category_id">
                                    <option value="">انتخاب دسته‌بندی</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}">
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <template x-if="errors.category_id">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.category_id"></p>
                                </template>
                            </div>

                            <div>
                                <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                                    واحد اندازه‌گیری <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       x-model="form.unit"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       id="unit"
                                       name="unit"
                                       placeholder="مثال: عدد، کیلوگرم، متر"
                                       required>
                                <template x-if="errors.unit">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.unit"></p>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- قیمت‌گذاری و موجودی -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            قیمت‌گذاری و موجودی
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                    قیمت فروش <span class="text-red-500">*</span>
                                </label>
                                <div class="relative">
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           x-model="form.price"
                                           @input="validatePrice"
                                           class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                           :class="{'border-red-500': errors.price}"
                                           id="price"
                                           name="price"
                                           placeholder="0.00"
                                           required>
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">تومان</span>
                                </div>
                                <template x-if="errors.price">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.price"></p>
                                </template>
                            </div>

                            <div>
                                <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                    حداقل موجودی <span class="text-red-500">*</span>
                                </label>
                                <input type="number"
                                       step="0.001"
                                       min="0"
                                       x-model="form.min_stock"
                                       @change="validateStockLimits"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       :class="{'border-red-500': errors.min_stock}"
                                       id="min_stock"
                                       name="min_stock"
                                       placeholder="0"
                                       required>
                                <template x-if="errors.min_stock">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.min_stock"></p>
                                </template>
                            </div>

                            <div>
                                <label for="max_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                    حداکثر موجودی
                                </label>
                                <input type="number"
                                       step="0.001"
                                       min="0"
                                       x-model="form.max_stock"
                                       @input="validateStockLimits"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       :class="{'border-red-500': stockError}"
                                       id="max_stock"
                                       name="max_stock"
                                       placeholder="خالی = بدون محدودیت">
                                <template x-if="stockError">
                                    <p class="text-red-500 text-xs mt-1" x-text="stockError"></p>
                                </template>
                                <template x-if="errors.max_stock">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.max_stock"></p>
                                </template>
                            </div>

                            <div>
                                <label for="reorder_point" class="block text-sm font-medium text-gray-700 mb-2">
                                    نقطه سفارش مجدد
                                </label>
                                <input type="number"
                                       step="0.001"
                                       min="0"
                                       x-model="form.reorder_point"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       id="reorder_point"
                                       name="reorder_point"
                                       placeholder="خالی = حداقل موجودی">
                                <template x-if="errors.reorder_point">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.reorder_point"></p>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات تکمیلی -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            اطلاعات تکمیلی
                        </h3>
                        <div class="grid grid-cols-1 gap-6">
                            <div>
                                <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    تامین‌کننده
                                </label>
                                <select x-model="form.supplier_id"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        id="supplier_id"
                                        name="supplier_id">
                                    <option value="">انتخاب تامین‌کننده</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}">
                                            {{ $supplier->name }} - {{ $supplier->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <template x-if="errors.supplier_id">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.supplier_id"></p>
                                </template>
                            </div>

                            <!-- تصویر محصول -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    تصویر محصول
                                </label>
                                <div class="border-2 border-dashed border-gray-300 rounded-lg p-4 transition-colors hover:border-blue-400"
                                     @dragover.prevent="dragover = true"
                                     @dragleave="dragover = false"
                                     @drop.prevent="handleDrop($event)"
                                     :class="{'border-blue-400': dragover}">
                                    <input type="file"
                                           x-ref="imageInput"
                                           @change="previewImage"
                                           class="hidden"
                                           id="image"
                                           name="image"
                                           accept="image/jpeg,image/png,image/jpg,image/gif">

                                    <template x-if="!imagePreview">
                                        <div class="text-center py-8">
                                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                            <p class="mt-2 text-sm text-gray-500">
                                                <button type="button"
                                                        @click="$refs.imageInput.click()"
                                                        class="text-blue-600 hover:text-blue-800 font-medium">
                                                    انتخاب تصویر
                                                </button>
                                                یا کشیدن و رها کردن
                                            </p>
                                            <p class="text-xs text-gray-400 mt-1">فرمت‌های مجاز: JPEG, PNG, JPG, GIF - حداکثر سایز: 2MB</p>
                                        </div>
                                    </template>

                                    <template x-if="imagePreview">
                                        <div class="relative">
                                            <img :src="imagePreview" alt="پیش‌نمایش تصویر" class="mx-auto max-w-full h-48 object-contain rounded-lg">
                                            <button type="button"
                                                    @click="removeImage"
                                                    class="absolute top-2 right-2 bg-red-500 text-white p-1 rounded-full hover:bg-red-600 transition-colors">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </template>
                                </div>
                                <template x-if="errors.image">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.image"></p>
                                </template>
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">توضیحات محصول</label>
                                <textarea x-model="form.description"
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                          rows="4"
                                          id="description"
                                          name="description"
                                          placeholder="توضیحات کامل درباره محصول..."></textarea>
                                <template x-if="errors.description">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.description"></p>
                                </template>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت‌ها</label>
                                <textarea x-model="form.notes"
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                          rows="3"
                                          id="notes"
                                          name="notes"
                                          placeholder="یادداشت‌های داخلی..."></textarea>
                                <template x-if="errors.notes">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.notes"></p>
                                </template>
                            </div>
                        </div>
                    </div>

                    <!-- تنظیمات وضعیت -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-amber-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                            </svg>
                            تنظیمات وضعیت
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                    وضعیت محصول <span class="text-red-500">*</span>
                                </label>
                                <select x-model="form.status"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                        id="status"
                                        name="status"
                                        required>
                                    <option value="active">فعال</option>
                                    <option value="inactive">غیرفعال</option>
                                    <option value="discontinued">متوقف شده</option>
                                </select>
                                <div class="mt-2">
                                    <template x-if="form.status === 'active'">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                        فعال - قابل سفارش
                                    </span>
                                    </template>
                                    <template x-if="form.status === 'inactive'">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        غیرفعال - نمایش داده نمی‌شود
                                    </span>
                                    </template>
                                    <template x-if="form.status === 'discontinued'">
                                    <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        متوقف شده - غیرقابل سفارش
                                    </span>
                                    </template>
                                </div>
                                <template x-if="errors.status">
                                    <p class="text-red-500 text-xs mt-1" x-text="errors.status"></p>
                                </template>
                            </div>

                            <div class="flex items-center">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox"
                                           x-model="form.is_trackable"
                                           @change="toggleWarehouseSection"
                                           class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                    <span class="mr-3 text-sm font-medium text-gray-900">
                                    ردیابی موجودی فعال باشد
                                </span>
                                </label>
                            </div>
                        </div>
                        <p class="text-xs text-gray-500 mt-3">محصولات غیرفعال در لیست‌ها نمایش داده نمی‌شوند و محصولات متوقف شده قابل سفارش نیستند</p>
                    </div>

                    <!-- فعال‌سازی بخش انبار -->
                    <div class="mb-8 pb-6 border-b border-gray-200">
                        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">
                            <div>
                                <h3 class="text-lg font-semibold text-gray-800 mb-1 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"/>
                                    </svg>
                                    عملیات انبار
                                </h3>
                                <p class="text-gray-600 text-sm">
                                    آیا می‌خواهید همزمان با ایجاد محصول، آن را به انبار نیز اضافه کنید؟
                                </p>
                            </div>
                            <div class="flex items-center">
                                <label class="flex items-center cursor-pointer">
                                    <div class="toggle-switch">
                                        <input type="checkbox"
                                               x-model="form.add_to_warehouse"
                                               @change="toggleWarehouseSection"
                                               :disabled="!form.is_trackable"
                                               class="sr-only">
                                        <span class="toggle-slider"></span>
                                    </div>
                                    <span class="mr-3 text-sm font-medium text-gray-900">
                                    ورود مستقیم به انبار
                                </span>
                                </label>
                            </div>
                        </div>
                        <template x-if="!form.is_trackable && form.add_to_warehouse">
                            <div class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg">
                                <p class="text-yellow-700 text-sm flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                    </svg>
                                    برای ورود به انبار، باید ردیابی موجودی فعال باشد.
                                </p>
                            </div>
                        </template>
                    </div>

                    <!-- بخش ورود مستقیم به انبار -->
                    <div x-show="form.add_to_warehouse && form.is_trackable"
                         x-transition.opacity.duration.200ms
                         class="mb-8">
                        <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                            <div class="flex justify-between items-center mb-4">
                                <h3 class="text-lg font-semibold text-blue-800 flex items-center gap-2">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    ورود مستقیم به انبار
                                </h3>
                                <span class="bg-blue-100 text-blue-800 text-xs font-medium px-2.5 py-0.5 rounded-full">
                                اختیاری
                            </span>
                            </div>

                            <p class="text-gray-600 mb-6 text-sm">
                                می‌توانید محصول را همزمان با ایجاد، به انبار نیز اضافه کنید. این کار یک بچ اولیه برای محصول ایجاد می‌کند.
                            </p>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <!-- انتخاب انبار -->
                                <div>
                                    <label for="warehouse_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        انبار مقصد <span class="text-red-500">*</span>
                                    </label>
                                    <select x-model="form.warehouse_id"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            :class="{'border-red-500': warehouseErrors.warehouse_id}"
                                            id="warehouse_id"
                                            name="warehouse_id">
                                        <option value="">انتخاب انبار</option>
                                        @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}">
                                                {{ $warehouse->name }} ({{ $warehouse->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <template x-if="warehouseErrors.warehouse_id">
                                        <p class="text-red-500 text-xs mt-1" x-text="warehouseErrors.warehouse_id"></p>
                                    </template>
                                </div>

                                <!-- تامین‌کننده (اختیاری) -->
                                <div>
                                    <label for="warehouse_supplier_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        تامین‌کننده (برای ورود انبار)
                                    </label>
                                    <select x-model="form.warehouse_supplier_id"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            id="warehouse_supplier_id"
                                            name="warehouse_supplier_id">
                                        <option value="">همان تامین‌کننده محصول</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}">
                                                {{ $supplier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                                <!-- مقدار اولیه -->
                                <div>
                                    <label for="initial_quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                        مقدار اولیه <span class="text-red-500">*</span>
                                        <span class="text-xs text-gray-500" x-text="'(' + form.unit + ')'"></span>
                                    </label>
                                    <input type="number"
                                           step="0.001"
                                           min="0.001"
                                           x-model="form.initial_quantity"
                                           @input="calculateTotalValue"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           :class="{'border-red-500': warehouseErrors.initial_quantity}"
                                           id="initial_quantity"
                                           name="initial_quantity"
                                           placeholder="0.000">
                                    <p class="text-xs text-gray-500 mt-1">حداقل: 0.001</p>
                                    <template x-if="warehouseErrors.initial_quantity">
                                        <p class="text-red-500 text-xs mt-1" x-text="warehouseErrors.initial_quantity"></p>
                                    </template>
                                </div>

                                <!-- هزینه واحد -->
                                <div>
                                    <label for="unit_cost" class="block text-sm font-medium text-gray-700 mb-2">
                                        هزینه واحد <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="number"
                                               step="0.01"
                                               min="0"
                                               x-model="form.unit_cost"
                                               @input="calculateTotalValue"
                                               class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               :class="{'border-red-500': warehouseErrors.unit_cost}"
                                               id="unit_cost"
                                               name="unit_cost"
                                               placeholder="0.00">
                                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">تومان</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">قیمت تمام شده</p>
                                    <template x-if="warehouseErrors.unit_cost">
                                        <p class="text-red-500 text-xs mt-1" x-text="warehouseErrors.unit_cost"></p>
                                    </template>
                                </div>

                                <!-- ارزش کل -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        ارزش کل ورودی
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                               x-model="form.total_value_formatted"
                                               readonly
                                               class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-700">
                                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">تومان</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">محاسبه خودکار</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                                <!-- شماره بچ -->
                                <div>
                                    <label for="batch_number" class="block text-sm font-medium text-gray-700 mb-2">
                                        شماره بچ (اختیاری)
                                    </label>
                                    <input type="text"
                                           x-model="form.batch_number"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           id="batch_number"
                                           name="batch_number"
                                           placeholder="خودکار ایجاد می‌شود">
                                    <template x-if="warehouseErrors.batch_number">
                                        <p class="text-red-500 text-xs mt-1" x-text="warehouseErrors.batch_number"></p>
                                    </template>
                                </div>

                                <!-- تاریخ دریافت -->
                                <div>
                                    <label for="received_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        تاریخ دریافت
                                    </label>
                                    <input type="date"
                                           x-model="form.received_date"
                                           @change="updateExpiryMinDate"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           id="received_date"
                                           name="received_date">
                                    <template x-if="warehouseErrors.received_date">
                                        <p class="text-red-500 text-xs mt-1" x-text="warehouseErrors.received_date"></p>
                                    </template>
                                </div>
                            </div>

                            <!-- تاریخ انقضا -->
                            <div class="mb-6">
                                <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">
                                    تاریخ انقضا (اختیاری)
                                </label>
                                <input type="date"
                                       x-model="form.expiry_date"
                                       :min="form.received_date"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       id="expiry_date"
                                       name="expiry_date">
                                <template x-if="warehouseErrors.expiry_date">
                                    <p class="text-red-500 text-xs mt-1" x-text="warehouseErrors.expiry_date"></p>
                                </template>
                            </div>

                            <!-- اطلاعات اضافی -->
                            <div class="bg-blue-100 border border-blue-200 rounded-lg p-4">
                                <h4 class="text-sm font-medium text-blue-800 mb-2">اطلاعات اضافی</h4>
                                <div class="text-xs text-blue-600 space-y-1">
                                    <p>• این عملیات یک تراکنش "دریافت" در تاریخچه انبار ثبت می‌کند</p>
                                    <p>• بچ اولیه با روش FIFO مدیریت خواهد شد</p>
                                    <p>• موجودی محصول بلافاصله پس از ثبت قابل مشاهده است</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- دکمه‌های اقدام -->
                    <div class="pt-6 border-t border-gray-200">
                        <div class="flex flex-col sm:flex-row justify-end gap-3">
                            <a href="{{ route('products.index') }}"
                               class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2.5 px-6 rounded-lg transition-all shadow hover:shadow-lg text-center">
                                انصراف
                            </a>
                            <button type="submit"
                                    :disabled="isSubmitting"
                                    class="bg-blue-600 hover:bg-blue-700 disabled:bg-blue-400 disabled:cursor-not-allowed text-white font-medium py-2.5 px-6 rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center gap-2">
                                <svg x-show="!isSubmitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <svg x-show="isSubmitting" class="animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span x-text="isSubmitting ? 'در حال ثبت...' : 'ایجاد محصول'"></span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        <!-- Modal برای نمایش خطاها -->
        <div style="display: none"  x-show="showErrorModal"
             x-transition.opacity.duration.200ms
             class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50 p-4">
            <div class="bg-white rounded-lg shadow-xl w-full max-w-md">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-red-600">
                            خطا در ثبت فرم
                        </h3>
                        <button @click="showErrorModal = false" class="text-gray-400 hover:text-gray-600 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                        </button>
                    </div>

                    <div class="space-y-2 max-h-60 overflow-y-auto pr-2">
                        <template x-for="(error, field) in modalErrors" :key="field">
                            <div class="p-3 bg-red-50 border border-red-100 rounded">
                                <p class="text-sm font-medium text-red-800" x-text="field + ': ' + error"></p>
                            </div>
                        </template>
                    </div>

                    <div class="mt-6 flex justify-end">
                        <button @click="showErrorModal = false"
                                class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                            متوجه شدم
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Toast Notification -->
        <div x-show="showToast"
             x-transition.opacity.duration.200ms
             x-text="toastMessage"
             :class="toastType === 'success' ? 'bg-green-600' : 'bg-red-600'"
             class="fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white">
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
    <script src="https://cdn.jsdelivr.net/npm/flatpickr/dist/l10n/fa.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('productForm', () => ({
                // State
                form: {
                    name: '',
                    sku: '',
                    barcode: '',
                    category_id: '',
                    unit: '',
                    price: '',
                    min_stock: '0',
                    max_stock: '',
                    reorder_point: '',
                    supplier_id: '',
                    description: '',
                    notes: '',
                    status: 'active',
                    is_trackable: true,
                    add_to_warehouse: false,
                    warehouse_id: '',
                    warehouse_supplier_id: '',
                    initial_quantity: '0',
                    unit_cost: '0',
                    total_value_formatted: '0',
                    batch_number: '',
                    received_date: new Date().toISOString().split('T')[0],
                    expiry_date: ''
                },

                imagePreview: null,
                stockError: '',
                isSubmitting: false,
                errors: {},
                warehouseErrors: {},
                modalErrors: {},
                showErrorModal: false,
                showToast: false,
                toastMessage: '',
                toastType: 'info',
                dragover: false,

                // Lifecycle
                init() {
                    this.loadOldValues();
                    this.calculateTotalValue();
                    this.initDatePickers();
                },

                loadOldValues() {
                    @if(old('name'))
                        this.form.name = '{{ old("name") }}';
                    @endif
                        @if(old('sku'))
                        this.form.sku = '{{ old("sku") }}';
                    @endif
                        @if(old('barcode'))
                        this.form.barcode = '{{ old("barcode") }}';
                    @endif
                        @if(old('category_id'))
                        this.form.category_id = '{{ old("category_id") }}';
                    @endif
                        @if(old('unit'))
                        this.form.unit = '{{ old("unit") }}';
                    @endif
                        @if(old('price'))
                        this.form.price = '{{ old("price") }}';
                    @endif
                        @if(old('min_stock'))
                        this.form.min_stock = '{{ old("min_stock") }}';
                    @endif
                        @if(old('max_stock'))
                        this.form.max_stock = '{{ old("max_stock") }}';
                    @endif
                        @if(old('reorder_point'))
                        this.form.reorder_point = '{{ old("reorder_point") }}';
                    @endif
                        @if(old('supplier_id'))
                        this.form.supplier_id = '{{ old("supplier_id") }}';
                    @endif
                        @if(old('description'))
                        this.form.description = '{{ old("description") }}';
                    @endif
                        @if(old('notes'))
                        this.form.notes = '{{ old("notes") }}';
                    @endif
                        @if(old('status'))
                        this.form.status = '{{ old("status") }}';
                    @endif
                        @if(old('is_trackable'))
                        this.form.is_trackable = {{ old('is_trackable') ? 'true' : 'false' }};
                    @endif
                        @if(old('add_to_warehouse'))
                        this.form.add_to_warehouse = {{ old('add_to_warehouse') ? 'true' : 'false' }};
                    @endif
                },

                initDatePickers() {
                    // تاریخ دریافت
                    const receivedDatePicker = flatpickr('#received_date', {
                        locale: 'fa',
                        dateFormat: 'Y-m-d',
                        defaultDate: this.form.received_date,
                        onChange: (selectedDates, dateStr) => {
                            this.form.received_date = dateStr;
                            this.updateExpiryMinDate();
                        }
                    });

                    // تاریخ انقضا
                    const expiryDatePicker = flatpickr('#expiry_date', {
                        locale: 'fa',
                        dateFormat: 'Y-m-d',
                        minDate: this.form.received_date
                    });

                    // تنظیم minDate برای تاریخ انقضا
                    this.updateExpiryMinDate();
                },

                // Methods
                toggleWarehouseSection() {
                    if (!this.form.is_trackable && this.form.add_to_warehouse) {
                        this.form.add_to_warehouse = false;
                    }
                },

                handleDrop(event) {
                    this.dragover = false;
                    const file = event.dataTransfer.files[0];
                    if (file) {
                        this.processImageFile(file);
                    }
                },

                previewImage(event) {
                    const file = event.target.files[0];
                    if (file) {
                        this.processImageFile(file);
                    }
                },

                processImageFile(file) {
                    // اعتبارسنجی سایز
                    if (file.size > 2 * 1024 * 1024) {
                        this.showToastMessage('حجم تصویر نباید بیشتر از 2MB باشد.', 'error');
                        return;
                    }

                    // اعتبارسنجی نوع فایل
                    const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                    if (!validTypes.includes(file.type)) {
                        this.showToastMessage('فرمت تصویر معتبر نیست. فقط JPEG, PNG, JPG, GIF مجاز است.', 'error');
                        return;
                    }

                    const reader = new FileReader();
                    reader.onload = (e) => {
                        this.imagePreview = e.target.result;
                    };
                    reader.readAsDataURL(file);
                },

                removeImage() {
                    this.imagePreview = null;
                    this.$refs.imageInput.value = '';
                },

                validatePrice() {
                    const price = parseFloat(this.form.price);
                    if (price && price < 0) {
                        this.errors.price = 'قیمت باید بزرگتر یا مساوی صفر باشد';
                        return false;
                    }
                    delete this.errors.price;
                    return true;
                },

                validateStockLimits() {
                    const minStock = parseFloat(this.form.min_stock) || 0;
                    const maxStock = parseFloat(this.form.max_stock) || null;

                    if (maxStock !== null && maxStock < minStock) {
                        this.stockError = 'حداکثر موجودی باید بزرگتر یا مساوی حداقل موجودی باشد';
                        return false;
                    }

                    this.stockError = '';
                    return true;
                },

                calculateTotalValue() {
                    const quantity = parseFloat(this.form.initial_quantity) || 0;
                    const unitCost = parseFloat(this.form.unit_cost) || 0;
                    const totalValue = quantity * unitCost;

                    // فرمت فارسی با جداکننده هزارگان
                    this.form.total_value_formatted = new Intl.NumberFormat('fa-IR', {
                        minimumFractionDigits: 0,
                        maximumFractionDigits: 0
                    }).format(totalValue);
                },

                updateExpiryMinDate() {
                    if (this.form.received_date) {
                        const expiryInput = document.getElementById('expiry_date');
                        if (expiryInput) {
                            expiryInput.min = this.form.received_date;
                            if (this.form.expiry_date && this.form.expiry_date < this.form.received_date) {
                                this.form.expiry_date = '';
                            }
                        }
                    }
                },

                validateForm() {
                    let isValid = true;
                    this.errors = {};
                    this.warehouseErrors = {};

                    // اعتبارسنجی فیلدهای اصلی
                    if (!this.form.name.trim()) {
                        this.errors.name = 'نام محصول الزامی است';
                        isValid = false;
                    }

                    if (!this.form.unit.trim()) {
                        this.errors.unit = 'واحد اندازه‌گیری الزامی است';
                        isValid = false;
                    }

                    const price = parseFloat(this.form.price);
                    if (!price || price <= 0) {
                        this.errors.price = 'قیمت فروش باید بزرگتر از صفر باشد';
                        isValid = false;
                    }

                    if (!this.validateStockLimits()) {
                        isValid = false;
                    }

                    // اعتبارسنجی بخش انبار
                    if (this.form.add_to_warehouse && this.form.is_trackable) {
                        if (!this.form.warehouse_id) {
                            this.warehouseErrors.warehouse_id = 'انتخاب انبار الزامی است';
                            isValid = false;
                        }

                        const initialQuantity = parseFloat(this.form.initial_quantity);
                        if (!initialQuantity || initialQuantity < 0.001) {
                            this.warehouseErrors.initial_quantity = 'مقدار اولیه باید حداقل 0.001 باشد';
                            isValid = false;
                        }

                        const unitCost = parseFloat(this.form.unit_cost);
                        if (!unitCost || unitCost < 0) {
                            this.warehouseErrors.unit_cost = 'هزینه واحد باید بزرگتر یا مساوی صفر باشد';
                            isValid = false;
                        }

                        // اعتبارسنجی تاریخ انقضا
                        if (this.form.expiry_date && this.form.received_date) {
                            const expiryDate = new Date(this.form.expiry_date);
                            const receivedDate = new Date(this.form.received_date);
                            if (expiryDate <= receivedDate) {
                                this.warehouseErrors.expiry_date = 'تاریخ انقضا باید بعد از تاریخ دریافت باشد';
                                isValid = false;
                            }
                        }
                    }

                    return isValid;
                },

                async submitForm() {
                    if (!this.validateForm()) {
                        this.showValidationErrors();
                        return;
                    }

                    this.isSubmitting = true;

                    try {
                        // اگر SKU خالی بود، یک SKU خودکار ایجاد کن
                        if (!this.form.sku.trim()) {
                            this.form.sku = this.generateAutoSKU();
                        }

                        // اگر شماره بچ خالی بود، یک شماره خودکار ایجاد کن
                        if (this.form.add_to_warehouse && !this.form.batch_number.trim()) {
                            this.form.batch_number = this.generateBatchNumber();
                        }

                        // ارسال فرم
                        const formElement = document.getElementById('productForm');
                        const formData = new FormData(formElement);

                        // اضافه کردن مقادیر dynamic به FormData
                        formData.set('sku', this.form.sku);
                        formData.set('batch_number', this.form.batch_number);

                        const response = await fetch(formElement.action, {
                            method: 'POST',
                            body: formData,
                            headers: {
                                'X-Requested-With': 'XMLHttpRequest',
                                'X-CSRF-TOKEN': '{{ csrf_token() }}'
                            }
                        });

                        const data = await response.json();

                        if (response.ok) {
                            this.showToastMessage('محصول با موفقیت ایجاد شد.', 'success');

                            // ریدایرکت به صفحه نمایش محصول
                            setTimeout(() => {
                                window.location.href = data.redirect || '{{ route("products.index") }}';
                            }, 1500);
                        } else {
                            if (data.errors) {
                                this.handleServerErrors(data.errors);
                            } else {
                                this.showToastMessage(data.message || 'خطا در ایجاد محصول', 'error');
                            }
                        }
                    } catch (error) {
                        console.error('Error:', error);
                        this.showToastMessage('خطای ارتباط با سرور', 'error');
                    } finally {
                        this.isSubmitting = false;
                    }
                },

                generateAutoSKU() {
                    const timestamp = Date.now().toString().slice(-8);
                    const random = Math.random().toString(36).substring(2, 6).toUpperCase();
                    return `PRD-${timestamp}-${random}`;
                },

                generateBatchNumber() {
                    const today = new Date().toISOString().slice(0, 10).replace(/-/g, '');
                    const random = Math.random().toString(36).substring(2, 8).toUpperCase();
                    return `INIT-${today}-${random}`;
                },

                showValidationErrors() {
                    this.modalErrors = {};

                    // ترکیب خطاها
                    Object.entries(this.errors).forEach(([key, value]) => {
                        this.modalErrors[key] = value;
                    });

                    Object.entries(this.warehouseErrors).forEach(([key, value]) => {
                        this.modalErrors[`warehouse_${key}`] = value;
                    });

                    if (Object.keys(this.modalErrors).length > 0) {
                        this.showErrorModal = true;
                    }
                },

                handleServerErrors(errors) {
                    this.modalErrors = errors;
                    this.showErrorModal = true;

                    // همچنین خطاها را به فیلدهای مربوطه اختصاص بده
                    this.errors = {};
                    this.warehouseErrors = {};

                    Object.entries(errors).forEach(([field, messages]) => {
                        if (field.startsWith('warehouse_')) {
                            const cleanField = field.replace('warehouse_', '');
                            this.warehouseErrors[cleanField] = Array.isArray(messages) ? messages[0] : messages;
                        } else {
                            this.errors[field] = Array.isArray(messages) ? messages[0] : messages;
                        }
                    });
                },

                showToastMessage(message, type = 'info') {
                    this.toastMessage = message;
                    this.toastType = type;
                    this.showToast = true;

                    setTimeout(() => {
                        this.showToast = false;
                    }, 3000);
                }
            }));
        });
    </script>
@endpush

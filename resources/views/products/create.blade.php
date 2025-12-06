@extends('layouts.sidebar')
@section('title', 'ایجاد محصول جدید')
@section('page-title', 'ایجاد محصول جدید')

@push('styles')
    <link rel="stylesheet" href="{{ asset('css/persian-datepicker.min.css') }}">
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

        /* استایل‌های جدید */
        .error-message {
            color: #dc2626;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

        .error-border {
            border-color: #dc2626 !important;
        }

        .success-message {
            color: #059669;
            font-size: 0.875rem;
            margin-top: 0.25rem;
            display: none;
        }

        .toast {
            position: fixed;
            top: 1rem;
            right: 1rem;
            z-index: 1000;
            padding: 1rem 1.5rem;
            border-radius: 0.5rem;
            color: white;
            display: none;
            animation: slideIn 0.3s ease;
        }

        .toast.success {
            background-color: #059669;
        }

        .toast.error {
            background-color: #dc2626;
        }

        .toast.info {
            background-color: #3b82f6;
        }

        @keyframes slideIn {
            from {
                transform: translateX(100%);
                opacity: 0;
            }
            to {
                transform: translateX(0);
                opacity: 1;
            }
        }

        .modal {
            display: none;
            position: fixed;
            z-index: 1001;
            left: 0;
            top: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0, 0, 0, 0.5);
        }

        .modal-content {
            background-color: white;
            margin: 5% auto;
            padding: 1.5rem;
            border-radius: 0.5rem;
            width: 90%;
            max-width: 500px;
            max-height: 80vh;
            overflow-y: auto;
        }

        .file-upload-area {
            border: 2px dashed #d1d5db;
            border-radius: 0.5rem;
            padding: 2rem;
            text-align: center;
            cursor: pointer;
            transition: all 0.3s;
        }

        .file-upload-area:hover {
            border-color: #3b82f6;
        }

        .file-upload-area.dragover {
            border-color: #3b82f6;
            background-color: #eff6ff;
        }

        .image-preview {
            max-width: 100%;
            max-height: 200px;
            margin: 0 auto;
            display: block;
            border-radius: 0.5rem;
        }

        .remove-image-btn {
            position: absolute;
            top: 0.5rem;
            right: 0.5rem;
            background-color: #dc2626;
            color: white;
            border: none;
            border-radius: 50%;
            width: 2rem;
            height: 2rem;
            cursor: pointer;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .warehouse-section {
            display: none;
        }

        .warehouse-section.show {
            display: block;
        }
    </style>
@endpush

@section('content')
    <div class="space-y-6">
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
                <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data" id="productForm">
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
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all duration-200"
                                       id="name"
                                       name="name"
                                       value="{{ old('name') }}"
                                       placeholder="نام کامل محصول"
                                       required>
                                <div class="error-message" id="name-error"></div>
                            </div>

                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700 mb-2">
                                    کد SKU
                                </label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       id="sku"
                                       name="sku"
                                       value="{{ old('sku') }}"
                                       placeholder="خالی بگذارید تا خودکار ایجاد شود">
                                <div class="error-message" id="sku-error"></div>
                            </div>

                            <div>
                                <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">
                                    بارکد
                                </label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       id="barcode"
                                       name="barcode"
                                       value="{{ old('barcode') }}"
                                       placeholder="بارکد محصول">
                                <div class="error-message" id="barcode-error"></div>
                            </div>

                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    دسته‌بندی
                                </label>
                                <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        id="category_id"
                                        name="category_id">
                                    <option value="">انتخاب دسته‌بندی</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="error-message" id="category_id-error"></div>
                            </div>

                            <div>
                                <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                                    واحد اندازه‌گیری <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       id="unit"
                                       name="unit"
                                       value="{{ old('unit') }}"
                                       placeholder="مثال: عدد، کیلوگرم، متر"
                                       required>
                                <div class="error-message" id="unit-error"></div>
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
                                    <input type="text"
                                           class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                           id="price"
                                           name="price"
                                           value="{{ old('price') }}"
                                           placeholder="0.00"
                                           required>
                                    <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">تومان</span>
                                </div>
                                <div class="error-message" id="price-error"></div>
                            </div>

                            <div>
                                <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                    حداقل موجودی <span class="text-red-500">*</span>
                                </label>
                                <input type="text"

                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       id="min_stock"
                                       name="min_stock"
                                       value="{{ old('min_stock', 0) }}"
                                       placeholder="0"
                                       required>
                                <div class="error-message" id="min_stock-error"></div>
                            </div>

                            <div>
                                <label for="max_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                    حداکثر موجودی
                                </label>
                                <input type="text"

                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       id="max_stock"
                                       name="max_stock"
                                       value="{{ old('max_stock') }}"
                                       placeholder="خالی = بدون محدودیت">
                                <div class="error-message" id="max_stock-error"></div>
                                <div class="error-message" id="stock-limits-error"></div>
                            </div>

                            <div>
                                <label for="reorder_point" class="block text-sm font-medium text-gray-700 mb-2">
                                    نقطه سفارش مجدد
                                </label>
                                <input type="text"

                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 focus:border-transparent"
                                       id="reorder_point"
                                       name="reorder_point"
                                       value="{{ old('reorder_point') }}"
                                       placeholder="خالی = حداقل موجودی">
                                <div class="error-message" id="reorder_point-error"></div>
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
                                <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                        id="supplier_id"
                                        name="supplier_id"
                                required
                                >
                                    <option value="">انتخاب تامین‌کننده</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }} - {{ $supplier->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                                <div class="error-message" id="supplier_id-error"></div>
                            </div>

                            <!-- تصویر محصول -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    تصویر محصول
                                </label>
                                <div class="file-upload-area" id="fileUploadArea">
                                    <input type="file"
                                           class="hidden"
                                           id="image"
                                           name="image"
                                           accept="image/jpeg,image/png,image/jpg,image/gif">

                                    <div id="uploadPlaceholder">
                                        <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <p class="mt-2 text-sm text-gray-500">
                                            <button type="button"
                                                    id="selectImageBtn"
                                                    class="text-blue-600 hover:text-blue-800 font-medium">
                                                انتخاب تصویر
                                            </button>
                                            یا کشیدن و رها کردن
                                        </p>
                                        <p class="text-xs text-gray-400 mt-1">فرمت‌های مجاز: JPEG, PNG, JPG, GIF - حداکثر سایز: 2MB</p>
                                    </div>

                                    <div id="imagePreviewContainer" class="hidden">
                                        <div class="relative">
                                            <img id="imagePreview" class="image-preview" src="" alt="پیش‌نمایش تصویر">
                                            <button type="button" id="removeImageBtn" class="remove-image-btn">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <div class="error-message" id="image-error"></div>
                            </div>

                            <div>
                                <label for="description" class="block text-sm font-medium text-gray-700 mb-2">توضیحات محصول</label>
                                <textarea class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                          rows="4"
                                          id="description"
                                          name="description"
                                          placeholder="توضیحات کامل درباره محصول...">{{ old('description') }}</textarea>
                                <div class="error-message" id="description-error"></div>
                            </div>

                            <div>
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت‌ها</label>
                                <textarea class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-purple-500 focus:border-transparent"
                                          rows="3"
                                          id="notes"
                                          name="notes"
                                          placeholder="یادداشت‌های داخلی...">{{ old('notes') }}</textarea>
                                <div class="error-message" id="notes-error"></div>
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
                                <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent"
                                        id="status"
                                        name="status"
                                        required>
                                    <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>فعال</option>
                                    <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                                    <option value="discontinued" {{ old('status') == 'discontinued' ? 'selected' : '' }}>متوقف شده</option>
                                </select>
                                <div id="statusIndicator" class="mt-2">
                                    @if(old('status', 'active') == 'active')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                            فعال - قابل سفارش
                                        </span>
                                    @elseif(old('status') == 'inactive')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                            غیرفعال - نمایش داده نمی‌شود
                                        </span>
                                    @elseif(old('status') == 'discontinued')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                            متوقف شده - غیرقابل سفارش
                                        </span>
                                    @endif
                                </div>
                                <div class="error-message" id="status-error"></div>
                            </div>

                            <div class="flex items-center">
                                <label class="flex items-center cursor-pointer">
                                    <input type="checkbox"
                                           id="is_trackable"
                                           name="is_trackable"
                                           value="1"
                                           {{ old('is_trackable', true) ? 'checked' : '' }}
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
                                               id="add_to_warehouse"
                                               name="add_to_warehouse"
                                               value="1"
                                               {{ old('add_to_warehouse') ? 'checked' : '' }}
                                               class="sr-only">
                                        <span class="toggle-slider"></span>
                                    </div>
                                    <span class="mr-3 text-sm font-medium text-gray-900">
                                        ورود مستقیم به انبار
                                    </span>
                                </label>
                            </div>
                        </div>
                        <div id="warehouseWarning" class="mt-4 p-3 bg-yellow-50 border border-yellow-200 rounded-lg hidden">
                            <p class="text-yellow-700 text-sm flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.698-.833-2.464 0L4.732 16.5c-.77.833.192 2.5 1.732 2.5z"/>
                                </svg>
                                برای ورود به انبار، باید ردیابی موجودی فعال باشد.
                            </p>
                        </div>
                    </div>

                    <!-- بخش ورود مستقیم به انبار -->
                    <div id="warehouseSection" class="warehouse-section">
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
                                    <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            id="warehouse_id"
                                            name="warehouse_id">
                                        <option value="">انتخاب انبار</option>
                                        @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->name }} ({{ $warehouse->code }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <div class="error-message" id="warehouse_id-error"></div>
                                </div>

                                <!-- تامین‌کننده (اختیاری) -->
                                <div>
                                    <label for="warehouse_supplier_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        تامین‌کننده (برای ورود انبار)
                                    </label>
                                    <select class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                            id="warehouse_supplier_id"
                                            name="warehouse_supplier_id">
                                        <option value="">همان تامین‌کننده محصول</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ old('warehouse_supplier_id') == $supplier->id ? 'selected' : '' }}>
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
                                        <span id="quantityUnit" class="text-xs text-gray-500">()</span>
                                    </label>
                                    <input type="text"

                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           id="initial_quantity"
                                           name="initial_quantity"
                                           value="{{ old('initial_quantity', 1) }}"
                                           placeholder="0.000">
                                    <p class="text-xs text-gray-500 mt-1">حداقل: 0.001</p>
                                    <div class="error-message" id="initial_quantity-error"></div>
                                </div>

                                <!-- هزینه واحد -->
                                <div>
                                    <label for="unit_cost" class="block text-sm font-medium text-gray-700 mb-2">
                                        هزینه واحد <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text"

                                               class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               id="unit_cost"
                                               name="unit_cost"
                                               value="{{ old('unit_cost', 1) }}"
                                               placeholder="0.00">
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">قیمت تمام شده</p>
                                    <div class="error-message" id="unit_cost-error"></div>
                                </div>

                                <!-- ارزش کل -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        ارزش کل ورودی
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                               id="total_value"
                                               readonly
                                               class="w-full pl-12 pr-4 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-700"
                                               value="0">
                                        <span class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-500">تومان</span>
                                    </div>
                                    <p class="text-xs text-gray-500 mt-1">محاسبه خودکار</p>
                                </div>
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                                <!-- شماره بچ -->
                                <div>
                                    <label for="batch_number" class="block text-sm font-medium text-gray-700 mb-2">
                                        شماره بچ (اختیاری)
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           id="batch_number"
                                           name="batch_number"
                                           value="{{ old('batch_number') }}"
                                           placeholder="خودکار ایجاد می‌شود">
                                    <div class="error-message" id="batch_number-error"></div>
                                </div>

                                <!-- تاریخ دریافت -->
                                <div>
                                    <label for="received_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        تاریخ دریافت
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           id="received_date"
                                           name="received_date"
                                           value="{{ old('received_date') }}"
                                           placeholder="تاریخ دریافت">
                                    <div class="error-message" id="received_date-error"></div>
                                </div>

                                <!-- تاریخ تولید -->
                                <div>
                                    <label for="manufactured_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        تاریخ تولید (اختیاری)
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           id="manufactured_date"
                                           name="manufactured_date"
                                           value="{{ old('manufactured_date') }}"
                                           placeholder="تاریخ تولید">
                                    <div class="error-message" id="manufactured_date-error"></div>
                                </div>
                                <!-- تاریخ انقضا -->
                                <div class="">
                                    <label for="expiry_date" class="block text-sm font-medium text-gray-700 mb-2">
                                        تاریخ انقضا (اختیاری)
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           id="expiry_date"
                                           name="expiry_date"
                                           value="{{ old('expiry_date') }}"
                                           placeholder="تاریخ انقضا">
                                    <div class="error-message" id="expiry_date-error"></div>
                                </div>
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
                                    id="submitBtn"
                                    class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg transition-all shadow hover:shadow-lg flex items-center justify-center gap-2">
                                <svg id="submitIcon" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <svg id="spinnerIcon" class="hidden animate-spin h-5 w-5 text-white" fill="none" viewBox="0 0 24 24">
                                    <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                    <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                                </svg>
                                <span id="submitText">ایجاد محصول</span>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Modal برای نمایش خطاها -->
    <div id="errorModal" class="modal">
        <div class="modal-content">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-red-600">
                    خطا در ثبت فرم
                </h3>
                <button id="closeModalBtn" class="text-gray-400 hover:text-gray-600 transition-colors">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div id="modalErrors" class="space-y-2 max-h-60 overflow-y-auto pr-2">
                <!-- خطاها اینجا نمایش داده می‌شوند -->
            </div>

            <div class="mt-6 flex justify-end">
                <button id="modalConfirmBtn"
                        class="px-4 py-2 bg-red-600 text-white rounded-lg hover:bg-red-700 transition-colors">
                    متوجه شدم
                </button>
            </div>
        </div>
    </div>

    <!-- Toast Notification -->
    <div id="toast" class="toast"></div>
@endsection

@push('scripts')
    <script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
    <script src="{{ asset('js/persian-date.min.js') }}"></script>
    <script src="{{ asset('js/persian-datepicker.min.js') }}"></script>

    <script>
        function convertPersianToEnglishDigits(str) {
            if (!str) return str;
            const persianDigits = ['۰', '۱', '۲', '۳', '۴', '۵', '۶', '۷', '۸', '۹'];
            const arabicDigits = ['٠', '١', '٢', '٣', '٤', '٥', '٦', '٧', '٨', '٩'];
            let result = str;
            for (let i = 0; i < 10; i++) {
                result = result.replace(new RegExp(persianDigits[i], 'g'), i);
                result = result.replace(new RegExp(arabicDigits[i], 'g'), i);
            }
            return result;
        }
        $(document).ready(function() {
            // === توابع کمکی ===
            // تبدیل عدد به حروف فارسی
            function numberToWords(num) {
                if (num === 0) return 'صفر';
                if (num < 0) return 'منفی ' + numberToWords(-num);

                const ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
                const teens = ['ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
                const tens = ['', '', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
                const hundreds = ['', 'صد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
                const bigs = ['', 'هزار', 'میلیون', 'میلیارد'];

                function convertUnder1000(n) {
                    let str = '';
                    if (n >= 100) {
                        str += hundreds[Math.floor(n / 100)];
                        n %= 100;
                        if (n !== 0) str += ' و ';
                    }
                    if (n >= 20) {
                        str += tens[Math.floor(n / 10)];
                        if (n % 10 !== 0) str += ' و ' + ones[n % 10];
                    } else if (n >= 10) {
                        str += teens[n - 10];
                    } else if (n > 0) {
                        str += ones[n];
                    }
                    return str;
                }

                let parts = [];
                let i = 0;
                while (num > 0) {
                    if (num % 1000 !== 0) {
                        parts.unshift(convertUnder1000(num % 1000) + (bigs[i] ? ' ' + bigs[i] : ''));
                    }
                    num = Math.floor(num / 1000);
                    i++;
                }
                return parts.join(' و ');
            }

            // حذف جداکننده‌ها و تبدیل به عدد
            function cleanNumber(str) {
                return str.replace(/[,،\s]/g, '');
            }

            // فرمت عدد با جداکننده هزارگان (انگلیسی)
            function formatNumber(num) {
                if (num === '' || isNaN(num)) return '';
                return new Intl.NumberFormat('en-US').format(num);
            }

            // === عناصر فرم ===
            const productForm = $('#productForm');
            const numericFields = [
                { id: 'price', wordId: 'price-words' },
                { id: 'min_stock', wordId: 'min_stock-words' },
                { id: 'max_stock', wordId: 'max_stock-words' },
                { id: 'reorder_point', wordId: 'reorder_point-words' },
                { id: 'initial_quantity', wordId: 'initial_quantity-words' },
                { id: 'unit_cost', wordId: 'unit_cost-words' }
            ];

            // ایجاد ظرف نمایش حروف
            numericFields.forEach(field => {
                const input = $(`#${field.id}`);
                const wordContainer = $(`<div id="${field.wordId}" class="text-xs text-gray-600 mt-1"></div>`);
                input.after(wordContainer);
            });

            // رویدادهای فرمت و تبدیل به حروف
            numericFields.forEach(field => {
                const $input = $(`#${field.id}`);
                const $word = $(`#${field.wordId}`);

                $input.on('input', function () {
                    let rawValue = $(this).val();
                    let cleanVal = cleanNumber(rawValue);
                    let num = parseFloat(cleanVal);

                    // فرمت عدد
                    if (!isNaN(num)) {
                        let formatted = formatNumber(Math.floor(num));
                        if (cleanVal.includes('.')) {
                            let decimalPart = cleanVal.split('.')[1];
                            formatted += '.' + decimalPart;
                        }
                        $(this).val(formatted);
                        // نمایش حروف (فقط بخش صحیح)
                        $word.text(numberToWords(Math.floor(num)) + (num > Math.floor(num) ? ' و کسری' : ''));
                    } else if (cleanVal === '') {
                        $(this).val('');
                        $word.text('');
                    }
                    // اگر مقدار نامعتبر باشد، پاک می‌شود ولی کاربر می‌تواند دوباره تایپ کند
                });
            });

            // === قبل از ارسال فرم، جداکننده‌ها را حذف کن ===
            productForm.on('submit', function(e) {
                e.preventDefault();

                // تبدیل ارقام فارسی/عربی تاریخ‌ها به انگلیسی
                const receivedDate = $('#received_date');
                const expiryDate = $('#expiry_date');
                const productionDate = $('#manufactured_date');

                if (receivedDate.val()) {
                    receivedDate.val(convertPersianToEnglishDigits(receivedDate.val()));
                }
                if (expiryDate.val()) {
                    expiryDate.val(convertPersianToEnglishDigits(expiryDate.val()));
                }
                if (productionDate.val()) {
                    productionDate.val(convertPersianToEnglishDigits(productionDate.val()));
                }

                // تمیز کردن جداکننده‌های عددی (از کد قبلی شما)
                numericFields.forEach(field => {
                    const $input = $(`#${field.id}`);
                    let raw = $input.val();
                    let clean = cleanNumber(raw);
                    $input.val(clean);
                });

                // حالا فرم را ارسال کن
                submitForm();
            });

            // === بقیه توابع اصلی شما ===
            const submitBtn = $('#submitBtn');
            const submitText = $('#submitText');
            const submitIcon = $('#submitIcon');
            const spinnerIcon = $('#spinnerIcon');
            const addToWarehouseCheckbox = $('#add_to_warehouse');
            const isTrackableCheckbox = $('#is_trackable');
            const warehouseSection = $('#warehouseSection');
            const warehouseWarning = $('#warehouseWarning');
            const imageInput = $('#image');
            const selectImageBtn = $('#selectImageBtn');
            const fileUploadArea = $('#fileUploadArea');
            const uploadPlaceholder = $('#uploadPlaceholder');
            const imagePreviewContainer = $('#imagePreviewContainer');
            const imagePreview = $('#imagePreview');
            const removeImageBtn = $('#removeImageBtn');
            const receivedDateInput = $('#received_date');
            const productionDateInput = $('#manufactured_date');
            const expiryDateInput = $('#expiry_date');
            const initialQuantityInput = $('#initial_quantity');
            const unitCostInput = $('#unit_cost');
            const totalValueInput = $('#total_value');
            const unitInput = $('#unit');
            const quantityUnit = $('#quantityUnit');
            const statusSelect = $('#status');
            const statusIndicator = $('#statusIndicator');
            const errorModal = $('#errorModal');
            const modalErrors = $('#modalErrors');
            const closeModalBtn = $('#closeModalBtn');
            const modalConfirmBtn = $('#modalConfirmBtn');
            const toast = $('#toast');

            function init() {
                loadOldValues();
                initDatePickers();
                toggleWarehouseSection();
                updateQuantityUnit();
                bindEvents();
                // اجرای اولیه برای فیلدهایی که مقدار دارند
                numericFields.forEach(field => {
                    const $input = $(`#${field.id}`);
                    if ($input.val()) {
                        $input.trigger('input');
                    }
                });
            }

            function loadOldValues() {}

            function initDatePickers() {
                receivedDateInput.pDatepicker({
                    format: 'YYYY-MM-DD',
                    initialValue: false,
                    autoClose: true,
                    calendar: { persian: { locale: 'fa' } },
                    toolbox: { calendarSwitch: { enabled: false } }
                });
                expiryDateInput.pDatepicker({
                    format: 'YYYY-MM-DD',
                    initialValue: false,
                    autoClose: true,
                    calendar: { persian: { locale: 'fa' } },
                    toolbox: { calendarSwitch: { enabled: false } }
                });
                productionDateInput.pDatepicker({
                    format: 'YYYY-MM-DD',
                    initialValue: false,
                    autoClose: true,
                    calendar: { persian: { locale: 'fa' } },
                    toolbox: { calendarSwitch: { enabled: false } }
                });
            }

            function bindEvents() {
                statusSelect.on('change', updateStatusIndicator);
                addToWarehouseCheckbox.on('change', toggleWarehouseSection);
                isTrackableCheckbox.on('change', toggleWarehouseSection);

                selectImageBtn.on('click', () => imageInput.click());
                imageInput.on('change', previewImage);
                fileUploadArea.on('dragover', e => { e.preventDefault(); $(e.target).closest('.file-upload-area').addClass('dragover'); });
                fileUploadArea.on('dragleave', () => fileUploadArea.removeClass('dragover'));
                fileUploadArea.on('drop', function(e) {
                    e.preventDefault();
                    $(this).removeClass('dragover');
                    const files = e.originalEvent.dataTransfer.files;
                    if (files.length > 0) processImageFile(files[0]);
                });
                removeImageBtn.on('click', removeImage);

                // همچنان برای محاسبه total_value نیاز به رویداد
                initialQuantityInput.add(unitCostInput).on('input', calculateTotalValue);
                unitInput.on('input', updateQuantityUnit);

                closeModalBtn.add(modalConfirmBtn).on('click', hideErrorModal);
                $(window).on('click', e => { if ($(e.target).is(errorModal)) hideErrorModal(); });
                // productForm.on('submit', e => { e.preventDefault(); submitForm(); });
            }

            function updateStatusIndicator() {
                const status = statusSelect.val();
                let html = '';
                switch (status) {
                    case 'active': html = '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-green-100 text-green-800">فعال - قابل سفارش</span>'; break;
                    case 'inactive': html = '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">غیرفعال - نمایش داده نمی‌شود</span>'; break;
                    case 'discontinued': html = '<span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-red-100 text-red-800">متوقف شده - غیرقابل سفارش</span>'; break;
                }
                statusIndicator.html(html);
            }

            function toggleWarehouseSection() {
                const isTrackable = isTrackableCheckbox.is(':checked');
                const addToWarehouse = addToWarehouseCheckbox.is(':checked');
                if (!isTrackable) {
                    addToWarehouseCheckbox.prop('checked', false).prop('disabled', true);
                    warehouseWarning.removeClass('hidden');
                } else {
                    addToWarehouseCheckbox.prop('disabled', false);
                    warehouseWarning.addClass('hidden');
                }
                warehouseSection.toggleClass('show', addToWarehouse && isTrackable);
            }

            function updateQuantityUnit() {
                quantityUnit.text(`(${unitInput.val() || 'واحد'})`);
            }

            function previewImage(e) {
                const file = e.target.files[0];
                if (file) processImageFile(file);
            }

            function processImageFile(file) {
                if (file.size > 2 * 1024 * 1024) {
                    showToast('حجم تصویر نباید بیشتر از 2MB باشد.', 'error');
                    return;
                }
                if (!['image/jpeg', 'image/png', 'image/jpg', 'image/gif'].includes(file.type)) {
                    showToast('فرمت تصویر معتبر نیست.', 'error');
                    return;
                }
                const reader = new FileReader();
                reader.onload = e => {
                    imagePreview.attr('src', e.target.result);
                    uploadPlaceholder.addClass('hidden');
                    imagePreviewContainer.removeClass('hidden');
                };
                reader.readAsDataURL(file);
            }

            function removeImage() {
                imageInput.val('');
                uploadPlaceholder.removeClass('hidden');
                imagePreviewContainer.addClass('hidden');
                imagePreview.attr('src', '');
            }

            function calculateTotalValue() {
                const q = parseFloat(cleanNumber(initialQuantityInput.val())) || 0;
                const c = parseFloat(cleanNumber(unitCostInput.val())) || 0;
                const total = q * c;
                totalValueInput.val(formatNumber(Math.round(total)));
            }

            function validateForm() {
                let valid = true;
                $('.error-message').hide().prev('input,select,textarea').removeClass('error-border');

                if (!$('#name').val().trim()) { showError('name', 'نام محصول الزامی است'); valid = false; }
                if (!$('#unit').val().trim()) { showError('unit', 'واحد اندازه‌گیری الزامی است'); valid = false; }

                const price = parseFloat(cleanNumber($('#price').val()));
                if (!price || price <= 0) { showError('price', 'قیمت باید بزرگتر از صفر باشد'); valid = false; }

                const min = parseFloat(cleanNumber($('#min_stock').val())) || 0;
                const max = cleanNumber($('#max_stock').val());
                const maxNum = max ? parseFloat(max) : null;
                if (maxNum !== null && maxNum < min) {
                    showError('stock-limits', 'حداکثر موجودی باید ≥ حداقل باشد');
                    valid = false;
                }

                if (addToWarehouseCheckbox.is(':checked') && isTrackableCheckbox.is(':checked')) {
                    if (!$('#warehouse_id').val()) { showError('warehouse_id', 'انتخاب انبار الزامی است'); valid = false; }
                    const iq = parseFloat(cleanNumber($('#initial_quantity').val()));
                    if (!iq || iq < 0.001) { showError('initial_quantity', 'مقدار اولیه حداقل 0.001'); valid = false; }
                    const uc = parseFloat(cleanNumber($('#unit_cost').val()));
                    if (isNaN(uc) || uc < 0) { showError('unit_cost', 'هزینه واحد نامعتبر'); valid = false; }

                    const rd = $('#received_date').val(), ed = $('#expiry_date').val();
                    if (rd && ed && new Date(ed) <= new Date(rd)) {
                        showError('expiry_date', 'تاریخ انقضا باید بعد از دریافت باشد');
                        valid = false;
                    }
                }
                return valid;
            }

            function showError(id, msg) {
                $(`#${id}-error`).text(msg).show();
                $(`#${id}`).addClass('error-border');
            }

            async function submitForm() {
                if (!validateForm()) return;
                setSubmitting(true);
                try {
                    if (addToWarehouseCheckbox.is(':checked') && !$('#batch_number').val().trim()) {
                        $('#batch_number').val(generateBatchNumber());
                    }

                    const formData = new FormData(productForm[0]);
                    const response = await fetch(productForm.attr('action'), {
                        method: 'POST',
                        body: formData,
                        headers: { 'X-Requested-With': 'XMLHttpRequest', 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') }
                    });
                    const data = await response.json();
                    if (response.ok) {
                        showToast('محصول با موفقیت ایجاد شد.', 'success');
                        setTimeout(() => window.location.href = data.redirect || '{{ route("products.index") }}', 1500);
                    } else {
                        if (data.errors) handleServerErrors(data.errors);
                        else showToast(data.message || 'خطا در ایجاد محصول', 'error');
                    }
                } catch (err) {
                    showToast('خطای ارتباط با سرور', 'error');
                } finally {
                    setSubmitting(false);
                }
            }

            function generateBatchNumber() {
                return `INIT-${new Date().toISOString().slice(0,10).replace(/-/g,'')}-${Math.random().toString(36).substring(2,8).toUpperCase()}`;
            }

            function handleServerErrors(errors) {
                modalErrors.empty();
                for (const [field, msgs] of Object.entries(errors)) {
                    const msg = Array.isArray(msgs) ? msgs[0] : msgs;
                    modalErrors.append(`<div class="p-3 bg-red-50 border border-red-100 rounded"><p class="text-sm text-red-800">${field}: ${msg}</p></div>`);
                    const clean = field.startsWith('warehouse_') ? field.replace('warehouse_', '') : field;
                    showError(clean, msg);
                }
                showErrorModal();
            }

            function showErrorModal() { errorModal.show(); }
            function hideErrorModal() { errorModal.hide(); }

            function showToast(msg, type = 'info') {
                toast.removeClass('success error info').addClass(type).text(msg).show();
                setTimeout(() => toast.hide(), 3000);
            }

            function setSubmitting(s) {
                submitBtn.prop('disabled', s);
                submitIcon.toggleClass('hidden', s);
                spinnerIcon.toggleClass('hidden', !s);
                submitText.text(s ? 'در حال ثبت...' : 'ایجاد محصول');
            }

            init();
            updateStatusIndicator();
            calculateTotalValue();
        });
    </script>
@endpush

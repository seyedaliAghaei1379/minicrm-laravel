@extends('layouts.sidebar')
@section('title', 'ایجاد محصول جدید')
@section('page-title', 'ایجاد محصول جدید')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ایجاد محصول جدید</h2>
                <p class="text-gray-600 mt-1">اطلاعات محصول جدید را وارد کنید</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('products.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- فرم اصلی با max-width -->
        <div class="max-w-5xl mx-auto">
            <div class="bg-white rounded-xl shadow-lg overflow-hidden border border-gray-200">
                <div class="p-6">
                    <form action="{{ route('products.store') }}" method="POST" enctype="multipart/form-data">
                        @csrf

                        <!-- اطلاعات اصلی -->
                        <div class="bg-gradient-to-br from-slate-50 to-slate-100 rounded-xl p-5 mb-6 border border-slate-200">
                            <h3 class="text-lg font-semibold text-slate-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-slate-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                اطلاعات اصلی
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div class="md:col-span-2">
                                    <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                        نام محصول <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                           id="name" name="name" value="{{ old('name') }}"
                                           placeholder="نام کامل محصول" required>
                                    @error('name')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="sku" class="block text-sm font-medium text-gray-700 mb-2">
                                        کد SKU
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('sku') border-red-500 @enderror"
                                           id="sku" name="sku" value="{{ old('sku') }}"
                                           placeholder="خالی بگذارید تا خودکار ایجاد شود">
                                    @error('sku')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">
                                        بارکد
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('barcode') border-red-500 @enderror"
                                           id="barcode" name="barcode" value="{{ old('barcode') }}"
                                           placeholder="بارکد محصول">
                                    @error('barcode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        دسته‌بندی
                                    </label>
                                    <select name="category_id"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('category_id') border-red-500 @enderror">
                                        <option value="">انتخاب دسته‌بندی</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                                {{ $category->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                                        واحد اندازه‌گیری <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('unit') border-red-500 @enderror"
                                           id="unit" name="unit" value="{{ old('unit') }}"
                                           placeholder="مثال: عدد، کیلوگرم، متر" required>
                                    @error('unit')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- قیمت‌گذاری و موجودی -->
                        <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl p-5 mb-6 border border-emerald-200">
                            <h3 class="text-lg font-semibold text-emerald-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                قیمت‌گذاری و موجودی
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                        قیمت فروش <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent @error('price') border-red-500 @enderror"
                                           id="price" name="price" value="{{ old('price') }}"
                                           placeholder="0.00" required>
                                    @error('price')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                        حداقل موجودی <span class="text-red-500">*</span>
                                    </label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent @error('min_stock') border-red-500 @enderror"
                                           id="min_stock" name="min_stock" value="{{ old('min_stock', 0) }}"
                                           placeholder="0" required>
                                    @error('min_stock')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="max_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                        حداکثر موجودی
                                    </label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent @error('max_stock') border-red-500 @enderror"
                                           id="max_stock" name="max_stock" value="{{ old('max_stock') }}"
                                           placeholder="خالی = بدون محدودیت">
                                    @error('max_stock')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="reorder_point" class="block text-sm font-medium text-gray-700 mb-2">
                                        نقطه سفارش مجدد
                                    </label>
                                    <input type="number"
                                           step="0.01"
                                           min="0"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent @error('reorder_point') border-red-500 @enderror"
                                           id="reorder_point" name="reorder_point" value="{{ old('reorder_point') }}"
                                           placeholder="خالی = حداقل موجودی">
                                    @error('reorder_point')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- اطلاعات تکمیلی -->
                        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-5 mb-6 border border-indigo-200">
                            <h3 class="text-lg font-semibold text-indigo-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                اطلاعات تکمیلی
                            </h3>
                            <div class="grid grid-cols-1 gap-4">
                                <div>
                                    <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        تامین‌کننده
                                    </label>
                                    <select name="supplier_id"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('supplier_id') border-red-500 @enderror">
                                        <option value="">انتخاب تامین‌کننده</option>
                                        @foreach($suppliers as $supplier)
                                            <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                                {{ $supplier->name }} - {{ $supplier->company_name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                        تصویر محصول
                                    </label>
                                    <input type="file"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('image') border-red-500 @enderror"
                                           id="image" name="image" accept="image/jpeg,image/png,image/jpg,image/gif">
                                    <p class="text-xs text-gray-500 mt-1">فرمت‌های مجاز: JPEG, PNG, JPG, GIF - حداکثر سایز: 2MB</p>
                                    @error('image')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="description" class="block text-sm font-medium text-gray-700 mb-2">توضیحات محصول</label>
                                    <textarea name="description"
                                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('description') border-red-500 @enderror"
                                              rows="4"
                                              placeholder="توضیحات کامل درباره محصول...">{{ old('description') }}</textarea>
                                    @error('description')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت‌ها</label>
                                    <textarea name="notes"
                                              class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:border-transparent @error('notes') border-red-500 @enderror"
                                              rows="3"
                                              placeholder="یادداشت‌های داخلی...">{{ old('notes') }}</textarea>
                                    @error('notes')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- تنظیمات وضعیت -->
                        <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-5 mb-6 border border-amber-200">
                            <h3 class="text-lg font-semibold text-amber-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                </svg>
                                تنظیمات وضعیت
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                        وضعیت محصول <span class="text-red-500">*</span>
                                    </label>
                                    <select name="status"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('status') border-red-500 @enderror"
                                            required>
                                        <option value="active" {{ old('status', 'active') == 'active' ? 'selected' : '' }}>فعال</option>
                                        <option value="inactive" {{ old('status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                                        <option value="discontinued" {{ old('status') == 'discontinued' ? 'selected' : '' }}>متوقف شده</option>
                                    </select>
                                    @error('status')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex items-center justify-start pt-6">
                                    <input type="checkbox"
                                           id="is_trackable"
                                           name="is_trackable"
                                           value="1"
                                           {{ old('is_trackable', true) ? 'checked' : '' }}
                                           class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                    <label for="is_trackable" class="mr-3 text-sm font-medium text-gray-900">
                                        ردیابی موجودی فعال باشد
                                    </label>
                                </div>
                            </div>
                            <p class="text-xs text-gray-500 mt-3">محصولات غیرفعال در لیست‌ها نمایش داده نمی‌شوند و محصولات متوقف شده قابل سفارش نیستند</p>
                        </div>

                        <!-- دکمه‌های اقدام -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-5 rounded-xl border border-gray-200">
                            <div class="flex flex-col sm:flex-row justify-end gap-3">
                                <a href="{{ route('products.index') }}"
                                   class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg text-center">
                                    انصراف
                                </a>
                                <button type="submit"
                                        class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                    </svg>
                                    ایجاد محصول
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // اعتبارسنجی max_stock باید بزرگتر یا مساوی min_stock باشد
            const minStockInput = document.getElementById('min_stock');
            const maxStockInput = document.getElementById('max_stock');

            function validateStockLimits() {
                const minStock = parseFloat(minStockInput.value) || 0;
                const maxStock = parseFloat(maxStockInput.value);

                if (maxStock && maxStock < minStock) {
                    maxStockInput.setCustomValidity('حداکثر موجودی باید بزرگتر یا مساوی حداقل موجودی باشد');
                    maxStockInput.classList.add('border-red-500');
                } else {
                    maxStockInput.setCustomValidity('');
                    maxStockInput.classList.remove('border-red-500');
                }
            }

            minStockInput.addEventListener('change', validateStockLimits);
            maxStockInput.addEventListener('input', validateStockLimits);

            // پیش‌نمایش تصویر آپلود شده
            const imageInput = document.getElementById('image');
            imageInput.addEventListener('change', function(e) {
                const file = e.target.files[0];
                if (file) {
                    // در اینجا می‌توانید کد پیش‌نمایش تصویر را اضافه کنید
                    console.log('تصویر انتخاب شد:', file.name);
                }
            });
        });
    </script>
@endsection

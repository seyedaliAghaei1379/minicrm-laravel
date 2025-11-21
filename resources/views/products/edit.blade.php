@extends('layouts.sidebar')
@section('title', 'ویرایش محصول - ' . $product->name)
@section('page-title', 'ویرایش محصول')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ویرایش محصول</h2>
                <p class="text-gray-600 mt-1">ویرایش اطلاعات محصول: {{ $product->name }}</p>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('products.show', $product->id) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                    </svg>
                    مشاهده محصول
                </a>
                <a href="{{ route('products.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        @if($errors->any())
            <div class="bg-red-50 border border-red-200 text-red-700 px-4 py-3 rounded-lg">
                <ul class="list-disc list-inside">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- Main Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data" id="productForm">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-8">
                    <!-- Basic Information -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-3">اطلاعات پایه محصول</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    نام محصول <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="name" id="name" value="{{ old('name', $product->name) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="نام کامل محصول"
                                       required>
                            </div>

                            <!-- SKU -->
                            <div>
                                <label for="sku" class="block text-sm font-medium text-gray-700 mb-2">
                                    کد SKU
                                </label>
                                <input type="text" name="sku" id="sku" value="{{ old('sku', $product->sku) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="کد شناسایی محصول">
                            </div>

                            <!-- Barcode -->
                            <div>
                                <label for="barcode" class="block text-sm font-medium text-gray-700 mb-2">
                                    بارکد
                                </label>
                                <input type="text" name="barcode" id="barcode" value="{{ old('barcode', $product->barcode) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="بارکد محصول">
                            </div>

                            <!-- Unit -->
                            <div>
                                <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                                    واحد اندازه‌گیری <span class="text-red-500">*</span>
                                </label>
                                <select name="unit" id="unit"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                        required>
                                    <option value="">انتخاب واحد</option>
                                    <option value="عدد" {{ old('unit', $product->unit) == 'عدد' ? 'selected' : '' }}>عدد</option>
                                    <option value="کیلوگرم" {{ old('unit', $product->unit) == 'کیلوگرم' ? 'selected' : '' }}>کیلوگرم</option>
                                    <option value="گرم" {{ old('unit', $product->unit) == 'گرم' ? 'selected' : '' }}>گرم</option>
                                    <option value="لیتر" {{ old('unit', $product->unit) == 'لیتر' ? 'selected' : '' }}>لیتر</option>
                                    <option value="متر" {{ old('unit', $product->unit) == 'متر' ? 'selected' : '' }}>متر</option>
                                    <option value="کارتن" {{ old('unit', $product->unit) == 'کارتن' ? 'selected' : '' }}>کارتن</option>
                                    <option value="بسته" {{ old('unit', $product->unit) == 'بسته' ? 'selected' : '' }}>بسته</option>
                                    <option value="جعبه" {{ old('unit', $product->unit) == 'جعبه' ? 'selected' : '' }}>جعبه</option>
                                </select>
                            </div>
                        </div>

                        <!-- Description -->
                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                توضیحات محصول
                            </label>
                            <textarea name="description" id="description" rows="3"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                      placeholder="توضیحات کامل درباره محصول">{{ old('description', $product->description) }}</textarea>
                        </div>
                    </div>

                    <!-- Categories & Suppliers -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-3">دسته‌بندی و تأمین‌کننده</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Category -->
                            <div>
                                <label for="category_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    دسته‌بندی
                                </label>
                                <select name="category_id" id="category_id"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">انتخاب دسته‌بندی</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ old('category_id', $product->category_id) == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Supplier -->
                            <div>
                                <label for="supplier_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    تأمین‌کننده
                                </label>
                                <select name="supplier_id" id="supplier_id"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">انتخاب تأمین‌کننده</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }} - {{ $supplier->company_name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Pricing & Inventory -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-3">قیمت‌گذاری و موجودی</h3>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Price -->
                            <div>
                                <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                    قیمت فروش (تومان) <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="price" id="price" value="{{ old('price', $product->price) }}"
                                       class="formatted-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       data-original-value="{{ $product->price }}"
                                       placeholder="0"
                                       required>
                            </div>

                            <!-- Min Stock -->
                            <div>
                                <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                    حداقل موجودی <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="min_stock" id="min_stock" value="{{ old('min_stock', $product->min_stock) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       min="0" step="0.01"
                                       required>
                            </div>

                            <!-- Max Stock -->
                            <div>
                                <label for="max_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                    حداکثر موجودی
                                </label>
                                <input type="number" name="max_stock" id="max_stock" value="{{ old('max_stock', $product->max_stock) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       min="0" step="0.01"
                                       placeholder="اختیاری">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Reorder Point -->
                            <div>
                                <label for="reorder_point" class="block text-sm font-medium text-gray-700 mb-2">
                                    نقطه سفارش مجدد
                                </label>
                                <input type="number" name="reorder_point" id="reorder_point" value="{{ old('reorder_point', $product->reorder_point) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       min="0" step="0.01"
                                       placeholder="اختیاری">
                                <p class="text-xs text-gray-500 mt-1">هنگامی که موجودی به این مقدار رسید، هشدار داده می‌شود</p>
                            </div>

                            <!-- Status -->
                            <div>
                                <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                    وضعیت <span class="text-red-500">*</span>
                                </label>
                                <select name="status" id="status"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                        required>
                                    <option value="active" {{ old('status', $product->status) == 'active' ? 'selected' : '' }}>فعال</option>
                                    <option value="inactive" {{ old('status', $product->status) == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                                    <option value="discontinued" {{ old('status', $product->status) == 'discontinued' ? 'selected' : '' }}>متوقف شده</option>
                                </select>
                            </div>
                        </div>
                    </div>

                    <!-- Additional Settings -->
                    <div class="space-y-6">
                        <h3 class="text-xl font-semibold text-gray-800 border-b border-gray-200 pb-3">تنظیمات اضافی</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Image -->
                            <div>
                                <label for="image" class="block text-sm font-medium text-gray-700 mb-2">
                                    تصویر محصول
                                </label>
                                <div class="flex items-center gap-4">
                                    <div class="flex-1">
                                        <input type="file" name="image" id="image" accept="image/*"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all file:mr-4 file:py-2 file:px-4 file:rounded-lg file:border-0 file:text-sm file:font-semibold file:bg-blue-50 file:text-blue-700 hover:file:bg-blue-100">
                                    </div>
                                    <div class="image-preview">
                                        @if($product->image)
                                            <img id="imagePreview" src="{{ Storage::url($product->image) }}" class="w-16 h-16 rounded-lg object-cover border border-gray-200">
                                        @else
                                            <div id="imagePreview" class="w-16 h-16 bg-gray-100 rounded-lg flex items-center justify-center border border-gray-200 hidden">
                                                <svg class="w-8 h-8 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                                </svg>
                                            </div>
                                        @endif
                                    </div>
                                </div>
                                <p class="text-xs text-gray-500 mt-1">فرمت‌های مجاز: JPEG, PNG, GIF - حداکثر سایز: 2MB</p>
                                @if($product->image)
                                    <div class="mt-2 flex items-center gap-2">
                                        <input type="checkbox" name="remove_image" id="remove_image" value="1"
                                               class="w-4 h-4 text-red-600 bg-gray-100 border-gray-300 rounded focus:ring-red-500 focus:ring-2">
                                        <label for="remove_image" class="text-sm text-red-600">حذف تصویر فعلی</label>
                                    </div>
                                @endif
                            </div>

                            <!-- Trackable -->
                            <div class="flex items-center">
                                <div class="flex items-center h-5">
                                    <input type="checkbox" name="is_trackable" id="is_trackable" value="1"
                                           {{ old('is_trackable', $product->is_trackable) ? 'checked' : '' }}
                                           class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                </div>
                                <label for="is_trackable" class="mr-2 text-sm font-medium text-gray-700">
                                    ردیابی موجودی این محصول
                                </label>
                            </div>
                        </div>

                        <!-- Notes -->
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                یادداشت‌ها
                            </label>
                            <textarea name="notes" id="notes" rows="3"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                      placeholder="یادداشت‌های داخلی درباره محصول">{{ old('notes', $product->notes) }}</textarea>
                        </div>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="bg-gray-50 px-6 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row gap-3 justify-end">
                        <a href="{{ route('products.show', $product->id) }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            انصراف
                        </a>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            بروزرسانی محصول
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Format number with thousand separators
            function formatNumber(num) {
                return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            // Parse formatted number
            function parseFormattedNumber(str) {
                return parseFloat(str.replace(/,/g, '')) || 0;
            }

            // Setup formatted inputs
            function setupFormattedInputs() {
                document.querySelectorAll('.formatted-input').forEach(input => {
                    // On focus
                    input.addEventListener('focus', function() {
                        const originalValue = this.getAttribute('data-original-value') || '0';
                        this.value = originalValue;
                    });

                    // On blur
                    input.addEventListener('blur', function() {
                        const numericValue = parseFloat(this.value) || 0;
                        this.setAttribute('data-original-value', numericValue.toString());
                        this.value = formatNumber(numericValue);
                    });

                    // Initialize
                    const initialValue = parseFloat(input.value) || 0;
                    input.setAttribute('data-original-value', initialValue.toString());
                    input.value = formatNumber(initialValue);
                });
            }

            // Image preview
            const imageInput = document.getElementById('image');
            const imagePreview = document.getElementById('imagePreview');
            const removeImageCheckbox = document.getElementById('remove_image');

            if (imageInput) {
                imageInput.addEventListener('change', function(e) {
                    const file = e.target.files[0];
                    if (file) {
                        const reader = new FileReader();
                        reader.onload = function(e) {
                            if (!imagePreview.src) {
                                imagePreview.classList.remove('hidden');
                                imagePreview.classList.add('object-cover');
                            }
                            imagePreview.src = e.target.result;
                        }
                        reader.readAsDataURL(file);
                    }
                });
            }

            if (removeImageCheckbox) {
                removeImageCheckbox.addEventListener('change', function() {
                    if (this.checked) {
                        imagePreview.style.opacity = '0.5';
                    } else {
                        imagePreview.style.opacity = '1';
                    }
                });
            }

            // Form validation
            const form = document.getElementById('productForm');
            if (form) {
                form.addEventListener('submit', function(e) {
                    // Convert formatted inputs to numbers before submission
                    document.querySelectorAll('.formatted-input').forEach(input => {
                        const numericValue = parseFormattedNumber(input.value);
                        input.value = numericValue;
                    });

                    // Basic validation
                    const requiredFields = form.querySelectorAll('[required]');
                    let isValid = true;

                    requiredFields.forEach(field => {
                        if (!field.value.trim()) {
                            isValid = false;
                            field.classList.add('border-red-500');
                        } else {
                            field.classList.remove('border-red-500');
                        }
                    });

                    if (!isValid) {
                        e.preventDefault();
                        alert('لطفاً تمام فیلدهای الزامی را پر کنید.');
                        return false;
                    }
                });
            }

            // Initialize
            setupFormattedInputs();
        });
    </script>
@endsection

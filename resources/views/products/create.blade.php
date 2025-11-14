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
                                        کد SKU <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('sku') border-red-500 @enderror"
                                           id="sku" name="sku" value="{{ old('sku') }}"
                                           placeholder="مثال: PROD-001" required>
                                    @error('sku')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="category" class="block text-sm font-medium text-gray-700 mb-2">
                                        دسته‌بندی
                                    </label>
                                    <select name="category"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('category') border-red-500 @enderror">
                                        <option value="">انتخاب دسته‌بندی</option>
                                        @foreach($categories as $category)
                                            <option value="{{ $category }}" {{ old('category') == $category ? 'selected' : '' }}>
                                                {{ $category }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('category')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- قیمت‌گذاری -->
                        <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 rounded-xl p-5 mb-6 border border-emerald-200">
                            <h3 class="text-lg font-semibold text-emerald-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                قیمت‌گذاری
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="price" class="block text-sm font-medium text-gray-700 mb-2">
                                        قیمت فروش (تومان) <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent number-input @error('price') border-red-500 @enderror"
                                           id="price"
                                           data-name="price"
                                           value="{{ old('price') }}"
                                           placeholder="0"
                                           required>
                                    <input type="hidden" name="price" id="price_hidden">
                                    <p id="price-words" class="text-xs text-emerald-600 mt-1 font-medium"></p>
                                    @error('price')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="cost_price" class="block text-sm font-medium text-gray-700 mb-2">
                                        قیمت تمام شده (تومان)
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:border-transparent number-input @error('cost_price') border-red-500 @enderror"
                                           id="cost_price"
                                           data-name="cost_price"
                                           value="{{ old('cost_price') }}"
                                           placeholder="0">
                                    <input type="hidden" name="cost_price" id="cost_price_hidden">
                                    <p id="cost-price-words" class="text-xs text-emerald-600 mt-1 font-medium"></p>
                                    @error('cost_price')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <!-- مدیریت موجودی و انبار -->
                        <div class="bg-gradient-to-br from-amber-50 to-amber-100 rounded-xl p-5 mb-6 border border-amber-200">
                            <h3 class="text-lg font-semibold text-amber-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-amber-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                </svg>
                                مدیریت موجودی و انبار
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <div>
                                    <label for="warehouse_id" class="block text-sm font-medium text-gray-700 mb-2">
                                        انبار <span class="text-red-500">*</span>
                                    </label>
                                    <select name="warehouse_id"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('warehouse_id') border-red-500 @enderror"
                                            required>
                                        <option value="">انتخاب انبار</option>
                                        @foreach($locations as $warehouse)
                                            <option value="{{ $warehouse }}" {{ old('warehouse_id') == $warehouse ? 'selected' : '' }}>
                                                {{ $warehouse }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="unit" class="block text-sm font-medium text-gray-700 mb-2">
                                        واحد اندازه‌گیری <span class="text-red-500">*</span>
                                    </label>
                                    <select name="unit"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent @error('unit') border-red-500 @enderror"
                                            required>
                                        @foreach($units as $unit)
                                            <option value="{{ $unit }}" {{ old('unit', 'عدد') == $unit ? 'selected' : '' }}>
                                                {{ $unit }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('unit')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="stock_quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                        موجودی اولیه <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent number-input @error('stock_quantity') border-red-500 @enderror"
                                           id="stock_quantity"
                                           data-name="stock_quantity"
                                           value="{{ old('stock_quantity', '0') }}"
                                           placeholder="0"
                                           required>
                                    <input type="hidden" name="stock_quantity" id="stock_quantity_hidden">
                                    <p id="stock-quantity-words" class="text-xs text-amber-600 mt-1 font-medium"></p>
                                    @error('stock_quantity')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <label for="min_stock" class="block text-sm font-medium text-gray-700 mb-2">
                                        حداقل موجودی هشدار <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-amber-500 focus:border-transparent number-input @error('min_stock') border-red-500 @enderror"
                                           id="min_stock"
                                           data-name="min_stock"
                                           value="{{ old('min_stock', '5') }}"
                                           placeholder="0"
                                           required>
                                    <input type="hidden" name="min_stock" id="min_stock_hidden">
                                    <p id="min-stock-words" class="text-xs text-amber-600 mt-1 font-medium"></p>
                                    @error('min_stock')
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
                                                {{ $supplier->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('supplier_id')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div>
                                    <x-image-upload name="image" label="تصویر محصول" />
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

                                <div class="flex items-center bg-white rounded-lg p-3 border border-gray-200">
                                    <input type="checkbox"
                                           id="is_active"
                                           name="is_active"
                                           value="1"
                                           {{ old('is_active', true) ? 'checked' : '' }}
                                           class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                                    <label for="is_active" class="mr-3 text-sm font-medium text-gray-900">
                                        محصول فعال است
                                    </label>
                                </div>
                                <p class="text-xs text-gray-500">محصولات غیرفعال در فروشگاه نمایش داده نمی‌شوند</p>
                            </div>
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
            // تابع فرمت اعداد با جداکننده سه رقمی
            function formatNumber(num) {
                return num.toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }

            // تابع حذف جداکننده‌ها
            function unformatNumber(str) {
                return str.replace(/,/g, '');
            }

            // تابع تبدیل عدد به حروف فارسی
            function numberToWords(num) {
                if (num === 0) return 'صفر';
                if (!num || isNaN(num)) return '';

                num = Math.floor(num);

                const ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
                const tens = ['', '', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
                const hundreds = ['', 'یکصد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
                const teens = ['ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
                const scale = ['', 'هزار', 'میلیون', 'میلیارد', 'بیلیون'];

                function convertGroup(n) {
                    if (n === 0) return '';

                    let result = '';
                    const h = Math.floor(n / 100);
                    const t = Math.floor((n % 100) / 10);
                    const o = n % 10;

                    if (h > 0) {
                        result += hundreds[h];
                    }

                    if (t === 1) {
                        if (result) result += ' و ';
                        result += teens[o];
                        return result;
                    }

                    if (t > 1) {
                        if (result) result += ' و ';
                        result += tens[t];
                    }

                    if (o > 0 && t !== 1) {
                        if (result) result += ' و ';
                        result += ones[o];
                    }

                    return result;
                }

                let result = '';
                let scaleIndex = 0;

                while (num > 0) {
                    const group = num % 1000;
                    if (group > 0) {
                        const groupWords = convertGroup(group);
                        if (scaleIndex > 0 && groupWords) {
                            if (result) {
                                result = groupWords + ' ' + scale[scaleIndex] + ' و ' + result;
                            } else {
                                result = groupWords + ' ' + scale[scaleIndex];
                            }
                        } else if (groupWords) {
                            if (result) {
                                result = groupWords + ' و ' + result;
                            } else {
                                result = groupWords;
                            }
                        }
                    }
                    num = Math.floor(num / 1000);
                    scaleIndex++;
                }

                return result;
            }

            // تبدیل عدد به حروف با واحد
            function numberToWordsWithUnit(num, unit = 'تومان') {
                const words = numberToWords(num);
                return words ? words + ' ' + unit : '';
            }

            // مدیریت inputهای عددی
            const numberInputs = document.querySelectorAll('.number-input');

            numberInputs.forEach(input => {
                const fieldName = input.getAttribute('data-name');
                const hiddenInput = document.getElementById(fieldName + '_hidden');
                const wordsElement = document.getElementById(fieldName.replace('_', '-') + '-words');

                // تعیین واحد بر اساس نوع فیلد
                let unit = 'تومان';
                if (fieldName === 'stock_quantity' || fieldName === 'min_stock') {
                    unit = 'عدد';
                }

                // مقداردهی اولیه
                if (input.value) {
                    const rawValue = unformatNumber(input.value);
                    if (rawValue) {
                        const numValue = parseFloat(rawValue);
                        input.value = formatNumber(rawValue);
                        if (hiddenInput) hiddenInput.value = rawValue;
                        if (wordsElement) wordsElement.textContent = numberToWordsWithUnit(numValue, unit);
                    }
                }

                // رویداد input
                input.addEventListener('input', function(e) {
                    let value = e.target.value;

                    // حذف همه کاراکترهای غیر عددی به جز اعشار
                    value = value.replace(/[^\d.]/g, '');

                    // حذف نقطه‌های اضافی
                    const parts = value.split('.');
                    if (parts.length > 2) {
                        value = parts[0] + '.' + parts.slice(1).join('');
                    }

                    // مقدار خام بدون جداکننده
                    const rawValue = value;

                    // فقط قسمت صحیح را فرمت کن
                    if (value) {
                        const valueParts = value.split('.');
                        valueParts[0] = formatNumber(valueParts[0]);
                        e.target.value = valueParts.join('.');
                    }

                    // ذخیره مقدار خام در hidden input
                    if (hiddenInput) {
                        hiddenInput.value = rawValue;
                    }

                    // به‌روزرسانی حروفی
                    if (wordsElement && rawValue) {
                        const numValue = parseFloat(rawValue);
                        wordsElement.textContent = numberToWordsWithUnit(numValue, unit);
                    } else if (wordsElement) {
                        wordsElement.textContent = '';
                    }
                });

                // حفظ موقعیت کرسر
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' || e.key === 'Delete') {
                        setTimeout(() => {
                            const value = unformatNumber(e.target.value);
                            if (value) {
                                const valueParts = value.split('.');
                                valueParts[0] = formatNumber(valueParts[0]);
                                e.target.value = valueParts.join('.');
                            }

                            if (hiddenInput) {
                                hiddenInput.value = value;
                            }

                            if (wordsElement && value) {
                                const numValue = parseFloat(value);
                                wordsElement.textContent = numberToWordsWithUnit(numValue, unit);
                            } else if (wordsElement) {
                                wordsElement.textContent = '';
                            }
                        }, 0);
                    }
                });
            });
        });
    </script>
@endsection

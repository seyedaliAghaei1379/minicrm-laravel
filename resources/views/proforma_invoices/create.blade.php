@extends('layouts.sidebar')
@section('title', 'ایجاد پیش‌فاکتور جدید')
@section('page-title', 'ایجاد پیش‌فاکتور جدید')

@section('content')
    <div class="space-y-6">
        <!-- هدر -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ایجاد پیش‌فاکتور جدید</h2>
                <p class="text-gray-600 mt-1">اطلاعات پیش‌فاکتور جدید را وارد کنید</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('proforma-invoices.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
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

        <!-- فرم اصلی -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <form action="{{ route('proforma-invoices.store') }}" method="POST" id="proformaForm">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- بخش اصلی -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- اطلاعات پیش‌فاکتور -->
                            <div class="bg-blue-50 rounded-xl p-5 border border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 mb-3">اطلاعات پیش‌فاکتور</h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-600">شماره پیش‌فاکتور:</span>
                                        <span class="font-mono font-bold text-blue-700">
                                        {{ \App\Models\ProformaInvoice::generateInvoiceNumber() }}
                                    </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-600">تاریخ:</span>
                                        <span class="font-medium text-gray-800">
                                        {{ \Morilog\Jalali\Jalalian::now()->format('Y/m/d H:i') }}
                                    </span>
                                    </div>
                                </div>
                            </div>

                            <!-- انتخاب مشتری -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">انتخاب مشتری</h3>
                                <div class="relative">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        جستجوی مشتری <span class="text-red-500">*</span>
                                    </label>
                                    <input type="text" id="customerSearch"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           placeholder="نام مشتری، نام شرکت، موبایل یا ایمیل را جستجو کنید..."
                                           autocomplete="off">
                                    <input type="hidden" name="customer_id" id="customer_id" value="{{ old('customer_id') }}">

                                    <div id="customerResults" class="hidden absolute z-40 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>

                                    <div id="customerError" class="hidden mt-2 text-sm text-red-600">
                                        لطفاً یک مشتری انتخاب کنید
                                    </div>

                                    <div id="selectedCustomerInfo" class="hidden mt-3 p-3 bg-green-50 border border-green-200 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-semibold text-green-800" id="customerName"></h4>
                                                <div class="text-sm text-green-600 mt-1" id="customerDetails"></div>
                                            </div>
                                            <button type="button" id="clearCustomer" class="text-red-500 hover:text-red-700 text-sm">
                                                حذف
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- آیتم‌های پیش‌فاکتور -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800">آیتم‌های پیش‌فاکتور</h3>
                                    <button type="button" id="addItem"
                                            class="bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        افزودن آیتم
                                    </button>
                                </div>

                                <div id="proformaItems" class="space-y-5">
                                    <!-- آیتم اول -->
                                    <div class="proforma-item bg-gray-50 p-5 rounded-xl border border-gray-200">
                                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                                            <div class="md:col-span-5 relative">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">محصول</label>
                                                <div class="relative">
                                                    <input type="text"
                                                           class="product-search w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                           placeholder="جستجو نام محصول یا کد کالا..."
                                                           autocomplete="off">
                                                    <select name="items[0][product_id]"
                                                            class="product-select hidden w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                            required>
                                                        <option value="">انتخاب محصول</option>
                                                        @foreach($products as $product)
                                                            <option value="{{ $product->id }}"
                                                                    data-search="{{ $product->name }} {{ $product->sku }}"
                                                                    data-price="{{ $product->price }}"
                                                                    data-cost="{{ $product->average_cost ?? 0 }}"
                                                                    data-stock="{{ $product->total_stock }}"
                                                                    data-sku="{{ $product->sku }}"
                                                                    data-name="{{ $product->name }}">
                                                                {{ $product->name }} ({{ $product->sku }}) - موجودی: {{ number_format($product->stock_quantity) }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="product-results hidden absolute z-40 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                                                </div>
                                                <div class="mt-2 flex flex-wrap gap-2">
                                                    <small class="stock-info text-xs px-2 py-1 rounded bg-gray-100 text-gray-600 hidden"></small>
                                                    <small class="sku-info text-xs px-2 py-1 rounded bg-blue-100 text-blue-700 hidden"></small>
                                                </div>
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">تعداد</label>
                                                <input type="number" name="items[0][quantity]"
                                                       class="quantity-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                       min="1" value="1" required>
                                            </div>
                                            <div class="md:col-span-3">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (تومان)</label>
                                                <input type="text" name="items[0][unit_price]"
                                                       class="price-input formatted-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                       data-original-value="0"
                                                       placeholder="0"
                                                       required>
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">قیمت کل</label>
                                                <div class="total-price w-full px-4 py-2.5 bg-blue-50 rounded-lg text-sm font-bold text-blue-700 text-center">
                                                    0 تومان
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3 flex justify-end">
                                            <button type="button" class="remove-item text-red-500 hover:text-red-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                حذف آیتم
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- تخفیف، مالیات، هزینه ارسال -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">هزینه‌های اضافی</h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">تخفیف (تومان)</label>
                                        <input type="text" name="discount" id="discount_input"
                                               class="formatted-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               data-original-value="0"
                                               placeholder="0">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">مالیات (تومان)</label>
                                        <input type="text" name="tax" id="tax_input"
                                               class="formatted-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               data-original-value="0"
                                               placeholder="0">
                                    </div>
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">هزینه ارسال (تومان)</label>
                                        <input type="text" name="shipping_cost" id="shipping_cost"
                                               class="formatted-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                               data-original-value="0"
                                               placeholder="0">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- سایدبار -->
                        <div class="space-y-6">
                            <!-- خلاصه پیش‌فاکتور -->
                            <div class="bg-green-50 p-5 rounded-xl border border-green-200 sticky top-4">
                                <h3 class="text-lg font-semibold text-green-800 mb-4">خلاصه پیش‌فاکتور</h3>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">جمع محصولات:</span>
                                        <span id="subtotal" class="font-bold text-gray-800">0 تومان</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">هزینه ارسال:</span>
                                        <span id="shipping-display" class="font-medium text-gray-800">0 تومان</span>
                                    </div>
                                    <div class="flex justify-between border-t border-gray-300 pt-2">
                                        <span class="text-gray-700">جمع پایه:</span>
                                        <span id="base-total" class="font-bold text-blue-600">0 تومان</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">مالیات:</span>
                                        <span id="tax-display" class="font-medium text-gray-800">0 تومان</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">تخفیف:</span>
                                        <span id="discount-display" class="font-medium text-red-600">0 تومان</span>
                                    </div>
                                    <div class="flex justify-between border-t border-green-300 pt-3 font-bold text-lg bg-green-100 -mx-3 -mb-3 px-3 py-3 rounded-b-xl">
                                        <span class="text-green-800">مبلغ نهایی:</span>
                                        <span id="final-price" class="text-green-600">0 تومان</span>
                                    </div>
                                </div>
                            </div>

                            <!-- اعتبار پیش‌فاکتور -->
                            <div class="bg-orange-50 p-5 rounded-xl border border-orange-200">
                                <h3 class="text-lg font-semibold text-orange-800 mb-4">اعتبار پیش‌فاکتور</h3>
                                <div>
                                    <label for="valid_until" class="block text-sm font-medium text-gray-700 mb-2">معتبر تا تاریخ</label>
                                    <input type="datetime-local" name="valid_until" id="valid_until"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                           value="{{ old('valid_until', \Carbon\Carbon::now()->addDays(30)->format('Y-m-d\TH:i')) }}">
                                    <div class="text-xs text-gray-500 mt-1">پیش‌فاکتور تا این تاریخ معتبر خواهد بود</div>
                                </div>
                            </div>

                            <!-- اطلاعات پرداخت -->
                            <div class="bg-blue-50 p-5 rounded-xl border border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 mb-4">اطلاعات پرداخت</h3>
                                <div>
                                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">روش پرداخت</label>
                                    <select name="payment_method" id="payment_method"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                        <option value="">انتخاب روش پرداخت</option>
                                        @foreach($paymentMethods as $method)
                                            <option value="{{ $method }}" {{ old('payment_method') == $method ? 'selected' : '' }}>
                                                {{ $method }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- آدرس‌ها -->
                            <div class="bg-purple-50 p-5 rounded-xl border border-purple-200">
                                <h3 class="text-lg font-semibold text-purple-800 mb-4">آدرس‌ها</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-2">آدرس ارسال</label>
                                        <textarea name="shipping_address" id="shipping_address"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                  rows="3" placeholder="آدرس کامل ارسال">{{ old('shipping_address') }}</textarea>
                                    </div>
                                    <div>
                                        <label for="billing_address" class="block text-sm font-medium text-gray-700 mb-2">آدرس صورتحساب</label>
                                        <textarea name="billing_address" id="billing_address"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                  rows="3" placeholder="آدرس صورتحساب">{{ old('billing_address') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- یادداشت‌ها -->
                            <div class="bg-yellow-50 p-5 rounded-xl border border-yellow-200">
                                <h3 class="text-lg font-semibold text-yellow-800 mb-4">یادداشت‌ها</h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت داخلی</label>
                                        <textarea name="notes" id="notes"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                  rows="3" placeholder="یادداشت‌های داخلی">{{ old('notes') }}</textarea>
                                    </div>
                                    <div>
                                        <label for="customer_notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت برای مشتری</label>
                                        <textarea name="customer_notes" id="customer_notes"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                  rows="3" placeholder="یادداشت‌هایی که مشتری می‌بیند">{{ old('customer_notes') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- دکمه‌های اقدام -->
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                <div class="space-y-3">
                                    <button type="submit"
                                            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        ایجاد پیش‌فاکتور
                                    </button>
                                    <a href="{{ route('proforma-invoices.index') }}"
                                       class="w-full bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-4 rounded-lg block text-center transition-all shadow-md hover:shadow-lg">
                                        انصراف
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemCount = 1;

            // فرمت عدد با جداکننده هزارگان
            function formatNumber(num) {
                return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ",");
            }

            // تبدیل رشته فرمت شده به عدد
            function parseFormattedNumber(str) {
                return parseFloat(str.replace(/,/g, '')) || 0;
            }

            // مدیریت اینپوت‌های فرمت شده
            function setupFormattedInputs() {
                document.querySelectorAll('.formatted-input').forEach(input => {
                    // هنگام فوکوس
                    input.addEventListener('focus', function() {
                        const originalValue = this.getAttribute('data-original-value') || '0';
                        this.value = originalValue;
                    });

                    // هنگام از دست دادن فوکوس
                    input.addEventListener('blur', function() {
                        const numericValue = parseFloat(this.value) || 0;
                        this.setAttribute('data-original-value', numericValue.toString());
                        this.value = formatNumber(numericValue);
                    });

                    // مقداردهی اولیه
                    const initialValue = parseFloat(input.value) || 0;
                    input.setAttribute('data-original-value', initialValue.toString());
                    input.value = formatNumber(initialValue);
                });
            }

            // محاسبه قیمت کل آیتم
            function calculateItemTotal(item) {
                const quantity = parseFloat(item.querySelector('.quantity-input').value) || 0;
                const priceInput = item.querySelector('.price-input');
                const price = parseFormattedNumber(priceInput.value) || 0;
                const total = quantity * price;

                item.querySelector('.total-price').textContent = formatNumber(total) + ' تومان';
                return total;
            }

            // محاسبه مجموع کل
            function calculateTotals() {
                let subtotal = 0;

                // جمع تمام آیتم‌ها
                document.querySelectorAll('.proforma-item').forEach(item => {
                    subtotal += calculateItemTotal(item);
                });

                // دریافت مقادیر اضافی
                const shipping = parseFormattedNumber(document.getElementById('shipping_cost').value) || 0;
                const discount = parseFormattedNumber(document.getElementById('discount_input').value) || 0;
                const tax = parseFormattedNumber(document.getElementById('tax_input').value) || 0;

                // محاسبات
                const baseTotal = subtotal + shipping;
                const finalPrice = baseTotal + tax - discount;

                // نمایش در UI
                document.getElementById('subtotal').textContent = formatNumber(subtotal) + ' تومان';
                document.getElementById('shipping-display').textContent = formatNumber(shipping) + ' تومان';
                document.getElementById('base-total').textContent = formatNumber(baseTotal) + ' تومان';
                document.getElementById('tax-display').textContent = formatNumber(tax) + ' تومان';
                document.getElementById('discount-display').textContent = formatNumber(discount) + ' تومان';
                document.getElementById('final-price').textContent = formatNumber(finalPrice) + ' تومان';
            }

            // افزودن آیتم جدید
            document.getElementById('addItem').addEventListener('click', function() {
                const container = document.getElementById('proformaItems');
                const template = container.querySelector('.proforma-item').cloneNode(true);

                // تنظیم نام فیلدها
                template.querySelectorAll('input, select').forEach(input => {
                    if (input.name) {
                        input.name = input.name.replace('[0]', `[${itemCount}]`);
                        if (input.classList.contains('quantity-input')) {
                            input.value = '1';
                        } else if (input.classList.contains('price-input')) {
                            input.value = '0';
                            input.setAttribute('data-original-value', '0');
                        } else {
                            input.value = '';
                        }
                    }
                    if (input.classList.contains('product-search')) {
                        input.value = '';
                    }
                });

                template.querySelector('.total-price').textContent = '0 تومان';
                template.querySelector('.stock-info').classList.add('hidden');
                template.querySelector('.sku-info').classList.add('hidden');

                container.appendChild(template);
                itemCount++;

                // اضافه کردن event listeners برای آیتم جدید
                attachItemEvents(template);
                setupFormattedInputs();
                calculateTotals();
            });

            // حذف آیتم
            function attachItemEvents(item) {
                // حذف
                item.querySelector('.remove-item').addEventListener('click', function() {
                    if (document.querySelectorAll('.proforma-item').length > 1) {
                        item.remove();
                        calculateTotals();
                    } else {
                        alert('حداقل یک آیتم باید باقی بماند');
                    }
                });

                // تغییر تعداد یا قیمت
                item.querySelector('.quantity-input').addEventListener('input', calculateTotals);
                item.querySelector('.price-input').addEventListener('input', calculateTotals);

                // جستجوی محصول
                const searchInput = item.querySelector('.product-search');
                const selectElement = item.querySelector('.product-select');
                const resultsDiv = item.querySelector('.product-results');
                const priceInput = item.querySelector('.price-input');

                searchInput.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();

                    if (searchTerm.length < 2) {
                        resultsDiv.classList.add('hidden');
                        return;
                    }

                    const options = Array.from(selectElement.options).slice(1);
                    const matches = options.filter(option => {
                        const searchData = option.getAttribute('data-search').toLowerCase();
                        return searchData.includes(searchTerm);
                    });

                    if (matches.length > 0) {
                        resultsDiv.innerHTML = matches.map(option => `
                    <div class="px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                         data-value="${option.value}"
                         data-price="${option.getAttribute('data-price')}"
                         data-cost="${option.getAttribute('data-cost')}"
                         data-stock="${option.getAttribute('data-stock')}"
                         data-sku="${option.getAttribute('data-sku')}"
                         data-name="${option.getAttribute('data-name')}">
                        <div class="font-medium text-gray-800">${option.getAttribute('data-name')}</div>
                        <div class="text-sm text-gray-600 mt-1">
                            کد: ${option.getAttribute('data-sku')} |
                            قیمت: ${formatNumber(option.getAttribute('data-price'))} تومان |
                            موجودی: ${formatNumber(option.getAttribute('data-stock'))}
                        </div>
                    </div>
                `).join('');
                        resultsDiv.classList.remove('hidden');

                        // انتخاب محصول
                        resultsDiv.querySelectorAll('[data-value]').forEach(result => {
                            result.addEventListener('click', function() {
                                const productId = this.getAttribute('data-value');
                                const price = this.getAttribute('data-price');
                                const stock = this.getAttribute('data-stock');
                                const sku = this.getAttribute('data-sku');
                                const name = this.getAttribute('data-name');

                                selectElement.value = productId;
                                searchInput.value = name;

                                // تنظیم قیمت با فرمت
                                priceInput.value = formatNumber(price);
                                priceInput.setAttribute('data-original-value', price);

                                // نمایش اطلاعات
                                item.querySelector('.stock-info').textContent = `موجودی: ${formatNumber(stock)}`;
                                item.querySelector('.stock-info').classList.remove('hidden');
                                item.querySelector('.sku-info').textContent = `کد: ${sku}`;
                                item.querySelector('.sku-info').classList.remove('hidden');

                                resultsDiv.classList.add('hidden');
                                calculateTotals();
                            });
                        });
                    } else {
                        resultsDiv.innerHTML = '<div class="px-4 py-3 text-gray-500 text-center">محصولی یافت نشد</div>';
                        resultsDiv.classList.remove('hidden');
                    }
                });

                // بستن نتایج با کلیک خارج
                document.addEventListener('click', function(e) {
                    if (!item.contains(e.target)) {
                        resultsDiv.classList.add('hidden');
                    }
                });
            }

            // جستجوی مشتری
            const customerSearch = document.getElementById('customerSearch');
            const customerResults = document.getElementById('customerResults');
            const customerField = document.getElementById('customer_id');
            const customerError = document.getElementById('customerError');
            const selectedInfo = document.getElementById('selectedCustomerInfo');

            const customers = @json($customers);

            customerSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();

                if (searchTerm.length < 2) {
                    customerResults.classList.add('hidden');
                    return;
                }

                const matches = customers.filter(customer => {
                    return (customer.name && customer.name.toLowerCase().includes(searchTerm)) ||
                        (customer.company_name && customer.company_name.toLowerCase().includes(searchTerm)) ||
                        (customer.mobile && customer.mobile.includes(searchTerm)) ||
                        (customer.email && customer.email.toLowerCase().includes(searchTerm));
                });

                if (matches.length > 0) {
                    customerResults.innerHTML = matches.map(customer => `
                <div class="px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 last:border-b-0"
                     data-id="${customer.id}"
                     data-name="${customer.name}"
                     data-company="${customer.company_name || ''}"
                     data-mobile="${customer.mobile || ''}"
                     data-email="${customer.email || ''}">
                    <div class="font-medium text-gray-800">${customer.name}</div>
                    <div class="text-sm text-gray-600">
                        ${customer.company_name ? customer.company_name + ' | ' : ''}
                        ${customer.mobile || ''}
                    </div>
                </div>
            `).join('');
                    customerResults.classList.remove('hidden');

                    // انتخاب مشتری
                    customerResults.querySelectorAll('[data-id]').forEach(result => {
                        result.addEventListener('click', function() {
                            customerField.value = this.getAttribute('data-id');
                            customerSearch.value = this.getAttribute('data-name');

                            document.getElementById('customerName').textContent = this.getAttribute('data-name');
                            document.getElementById('customerDetails').textContent =
                                (this.getAttribute('data-company') ? this.getAttribute('data-company') + ' | ' : '') +
                                (this.getAttribute('data-mobile') || '');

                            selectedInfo.classList.remove('hidden');
                            customerResults.classList.add('hidden');
                            customerError.classList.add('hidden');
                            customerSearch.classList.remove('border-red-500');
                        });
                    });
                } else {
                    customerResults.innerHTML = '<div class="px-4 py-3 text-gray-500 text-center">مشتری یافت نشد</div>';
                    customerResults.classList.remove('hidden');
                }
            });

            // پاک کردن انتخاب مشتری
            document.getElementById('clearCustomer').addEventListener('click', function() {
                customerField.value = '';
                customerSearch.value = '';
                selectedInfo.classList.add('hidden');
            });

            // اعتبارسنجی فرم
            document.getElementById('proformaForm').addEventListener('submit', function(e) {
                if (!customerField.value) {
                    e.preventDefault();
                    customerError.classList.remove('hidden');
                    customerSearch.classList.add('border-red-500');
                    customerSearch.focus();
                    return false;
                }

                // بررسی آیتم‌ها
                const items = document.querySelectorAll('.proforma-item');
                let hasError = false;

                items.forEach(item => {
                    const select = item.querySelector('.product-select');
                    if (!select.value) {
                        e.preventDefault();
                        hasError = true;
                        item.querySelector('.product-search').classList.add('border-red-500');
                    }
                });

                if (hasError) {
                    alert('لطفاً برای تمام آیتم‌ها محصول انتخاب کنید');
                    return false;
                }

                // تبدیل مقادیر فرمت شده به عدد قبل از ارسال
                document.querySelectorAll('.formatted-input').forEach(input => {
                    const numericValue = parseFormattedNumber(input.value);
                    input.value = numericValue;
                });
            });

            // اتصال event های آیتم اول
            attachItemEvents(document.querySelector('.proforma-item'));

            // تنظیم اینپوت‌های فرمت شده
            setupFormattedInputs();

            // محاسبه اولیه
            ['discount_input', 'tax_input', 'shipping_cost'].forEach(id => {
                document.getElementById(id).addEventListener('input', calculateTotals);
            });

            calculateTotals();
        });
    </script>
@endsection

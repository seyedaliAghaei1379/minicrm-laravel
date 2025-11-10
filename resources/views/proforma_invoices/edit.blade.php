@extends('layouts.sidebar')
@section('title', 'ویرایش پیش‌فاکتور: ' . $invoice->invoice_number)
@section('page-title', 'ویرایش پیش‌فاکتور: ' . $invoice->invoice_number)
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ویرایش پیش‌فاکتور</h2>
                <p class="text-gray-600 mt-1">اطلاعات پیش‌فاکتور #{{ $invoice->invoice_number }} را ویرایش کنید</p>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('proforma_invoices.show', $invoice->id) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت به جزئیات
                </a>
                <a href="{{ route('proforma_invoices.print', $invoice->id) }}" target="_blank"
                   class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    چاپ
                </a>
            </div>
        </div>

        <!-- فرم -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <form action="{{ route('proforma_invoices.update', $invoice->id) }}" method="POST" id="proformaForm">
                    @csrf
                    @method('PUT')

                    <!-- اطلاعات مشتری -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">مشتری *</label>
                        <select name="customer_id" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">انتخاب مشتری...</option>
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}" {{ old('customer_id', $invoice->customer_id) == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                    @if($customer->company_name)
                                        - {{ $customer->company_name }}
                                    @endif
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- آیتم‌های پیش‌فاکتور -->
                    <div class="mb-6">
                        <div class="flex justify-between items-center mb-4">
                            <label class="block text-sm font-medium text-gray-700">آیتم‌ها *</label>
                            <button type="button" id="add-item-btn"
                                    class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center gap-2 text-sm">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                افزودن آیتم
                            </button>
                        </div>

                        <div id="items-container" class="space-y-4">
                            @foreach($invoice->items as $index => $item)
                                <div class="item-row grid grid-cols-1 md:grid-cols-12 gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200">
                                    <div class="md:col-span-5">
                                        <label class="block text-xs font-medium text-gray-600 mb-1">محصول</label>
                                        <select name="items[{{ $index }}][product_id]" required
                                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent product-select">
                                            <option value="">انتخاب محصول...</option>
                                            @foreach($products as $product)
                                                <option value="{{ $product->id }}"
                                                        data-price="{{ $product->sale_price }}"
                                                    {{ old("items.{$index}.product_id", $item->product_id) == $product->id ? 'selected' : '' }}>
                                                    {{ $product->name }} - {{ number_format($product->sale_price) }} تومان
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="md:col-span-2">
                                        <label class="block text-xs font-medium text-gray-600 mb-1">تعداد</label>
                                        <input type="number" name="items[{{ $index }}][quantity]" min="1" value="{{ old("items.{$index}.quantity", $item->quantity) }}" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent quantity-input">
                                    </div>
                                    <div class="md:col-span-3">
                                        <label class="block text-xs font-medium text-gray-600 mb-1">قیمت واحد (تومان)</label>
                                        <input type="number" name="items[{{ $index }}][unit_price]" step="0.01" value="{{ old("items.{$index}.unit_price", $item->unit_price) }}" required
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent unit-price-input">
                                    </div>
                                    <div class="md:col-span-1">
                                        <label class="block text-xs font-medium text-gray-600 mb-1">جمع</label>
                                        <input type="text" readonly
                                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 total-price-input text-sm font-medium"
                                               value="{{ number_format($item->quantity * $item->unit_price) }} تومان">
                                    </div>
                                    <div class="md:col-span-1 flex items-end">
                                        <button type="button" class="remove-item-btn text-red-500 hover:text-red-700 p-2 bg-white rounded-lg border border-gray-300">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </div>
                                </div>
                            @endforeach
                        </div>

                        @error('items')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- جمع‌بندی مالی -->
                    <div class="mb-6 p-6 bg-blue-50 rounded-lg border border-blue-200">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">جمع‌بندی مالی</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">تخفیف (تومان)</label>
                                <input type="number" name="discount" step="0.01" value="{{ old('discount', $invoice->discount) }}" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent discount-input">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">مالیات (تومان)</label>
                                <input type="number" name="tax" step="0.01" value="{{ old('tax', $invoice->tax) }}" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent tax-input">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">هزینه حمل و نقل (تومان)</label>
                                <input type="number" name="shipping_cost" step="0.01" value="{{ old('shipping_cost', $invoice->shipping_cost) }}" min="0"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent shipping-input">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">روش پرداخت</label>
                                <select name="payment_method"
                                        class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="">انتخاب روش...</option>
                                    @foreach($paymentMethods as $method)
                                        <option value="{{ $method }}" {{ old('payment_method', $invoice->payment_method) == $method ? 'selected' : '' }}>
                                            {{ $method }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                        </div>

                        <!-- خلاصه محاسبات -->
                        <div class="mt-6 p-4 bg-white rounded-lg border border-gray-200">
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                                <div class="text-center">
                                    <div class="text-gray-600">جمع کل آیتم‌ها</div>
                                    <div class="font-semibold text-lg text-gray-800" id="subtotal-amount">{{ number_format($invoice->total_price) }}</div>
                                    <div class="text-xs text-gray-500">تومان</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-gray-600">تخفیف</div>
                                    <div class="font-semibold text-lg text-red-600" id="discount-amount">{{ number_format($invoice->discount) }}</div>
                                    <div class="text-xs text-gray-500">تومان</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-gray-600">مالیات و هزینه‌ها</div>
                                    <div class="font-semibold text-lg text-blue-600" id="tax-shipping-amount">{{ number_format($invoice->tax + $invoice->shipping_cost) }}</div>
                                    <div class="text-xs text-gray-500">تومان</div>
                                </div>
                                <div class="text-center">
                                    <div class="text-gray-600">مبلغ نهایی</div>
                                    <div class="font-semibold text-2xl text-green-600" id="final-amount">{{ number_format($invoice->final_price) }}</div>
                                    <div class="text-xs text-gray-500">تومان</div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات اضافی -->
                    <div class="mb-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات اضافی</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">مهلت اعتبار</label>
                                <input type="date" name="valid_until" value="{{ old('valid_until', $invoice->valid_until ? $invoice->valid_until->format('Y-m-d') : '') }}"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                @error('valid_until')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">آدرس تحویل</label>
                                <textarea name="shipping_address" rows="3" placeholder="آدرس کامل تحویل کالا..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('shipping_address', $invoice->shipping_address) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">آدرس صورتحساب</label>
                                <textarea name="billing_address" rows="3" placeholder="آدرس صورتحساب..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('billing_address', $invoice->billing_address) }}</textarea>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">یادداشت‌های داخلی</label>
                                <textarea name="notes" rows="3" placeholder="یادداشت‌های داخلی برای تیم..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('notes', $invoice->notes) }}</textarea>
                            </div>
                            <div class="md:col-span-2">
                                <label class="block text-sm font-medium text-gray-700 mb-2">یادداشت‌های مشتری</label>
                                <textarea name="customer_notes" rows="3" placeholder="یادداشت‌های قابل نمایش برای مشتری..."
                                          class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">{{ old('customer_notes', $invoice->customer_notes) }}</textarea>
                            </div>
                        </div>
                    </div>

                    <!-- وضعیت -->
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-2">وضعیت</label>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            @foreach($statuses as $value => $text)
                                <option value="{{ $value }}" {{ old('status', $invoice->status) == $value ? 'selected' : '' }}>
                                    {{ $text }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- دکمه ارسال -->
                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-200">
                        <a href="{{ route('proforma_invoices.show', $invoice->id) }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white px-8 py-3 rounded-lg transition-all font-medium">
                            لغو
                        </a>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-lg transition-all font-medium flex items-center gap-2 shadow-lg hover:shadow-xl">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            بروزرسانی پیش‌فاکتور
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemIndex = {{ $invoice->items->count() }};

            // اضافه کردن آیتم جدید
            document.getElementById('add-item-btn').addEventListener('click', function() {
                const container = document.getElementById('items-container');
                const newRow = document.createElement('div');
                newRow.className = 'item-row grid grid-cols-1 md:grid-cols-12 gap-4 p-4 bg-gray-50 rounded-lg border border-gray-200';
                newRow.innerHTML = `
                    <div class="md:col-span-5">
                        <label class="block text-xs font-medium text-gray-600 mb-1">محصول</label>
                        <select name="items[${itemIndex}][product_id]" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent product-select">
                            <option value="">انتخاب محصول...</option>
                            @foreach($products as $product)
                <option value="{{ $product->id }}" data-price="{{ $product->sale_price }}">
                                    {{ $product->name }} - {{ number_format($product->sale_price) }} تومان
                                </option>
                            @endforeach
                </select>
            </div>
            <div class="md:col-span-2">
                <label class="block text-xs font-medium text-gray-600 mb-1">تعداد</label>
                <input type="number" name="items[${itemIndex}][quantity]" min="1" value="1" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent quantity-input">
                    </div>
                    <div class="md:col-span-3">
                        <label class="block text-xs font-medium text-gray-600 mb-1">قیمت واحد (تومان)</label>
                        <input type="number" name="items[${itemIndex}][unit_price]" step="0.01" required
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent unit-price-input">
                    </div>
                    <div class="md:col-span-1">
                        <label class="block text-xs font-medium text-gray-600 mb-1">جمع</label>
                        <input type="text" readonly
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg bg-gray-100 total-price-input text-sm font-medium">
                    </div>
                    <div class="md:col-span-1 flex items-end">
                        <button type="button" class="remove-item-btn text-red-500 hover:text-red-700 p-2 bg-white rounded-lg border border-gray-300">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                            </svg>
                        </button>
                    </div>
                `;
                container.appendChild(newRow);
                itemIndex++;

                // اضافه کردن event listener برای آیتم جدید
                attachItemEvents(newRow);
                calculateTotals();
            });

            // حذف آیتم
            document.addEventListener('click', function(e) {
                if (e.target.closest('.remove-item-btn')) {
                    const row = e.target.closest('.item-row');
                    if (document.querySelectorAll('.item-row').length > 1) {
                        row.remove();
                        calculateTotals();
                    } else {
                        alert('حداقل یک آیتم باید وجود داشته باشد.');
                    }
                }
            });

            // محاسبه خودکار قیمت برای هر آیتم
            function attachItemEvents(row) {
                const productSelect = row.querySelector('.product-select');
                const quantityInput = row.querySelector('.quantity-input');
                const unitPriceInput = row.querySelector('.unit-price-input');
                const totalPriceInput = row.querySelector('.total-price-input');

                // انتخاب محصول
                productSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const price = selectedOption.dataset.price;
                    if (price) {
                        unitPriceInput.value = price;
                        calculateItemTotal(row);
                        calculateTotals();
                    }
                });

                // تغییر تعداد یا قیمت واحد
                [quantityInput, unitPriceInput].forEach(input => {
                    input.addEventListener('input', function() {
                        calculateItemTotal(row);
                        calculateTotals();
                    });
                });

                calculateItemTotal(row);
            }

            // محاسبه جمع هر آیتم
            function calculateItemTotal(row) {
                const quantityInput = row.querySelector('.quantity-input');
                const unitPriceInput = row.querySelector('.unit-price-input');
                const totalPriceInput = row.querySelector('.total-price-input');

                const quantity = parseFloat(quantityInput.value) || 0;
                const unitPrice = parseFloat(unitPriceInput.value) || 0;
                const total = quantity * unitPrice;

                totalPriceInput.value = new Intl.NumberFormat('fa-IR').format(total) + ' تومان';
            }

            // محاسبه کل‌های مالی
            function calculateTotals() {
                let subtotal = 0;

                document.querySelectorAll('.item-row').forEach(row => {
                    const quantity = parseFloat(row.querySelector('.quantity-input').value) || 0;
                    const unitPrice = parseFloat(row.querySelector('.unit-price-input').value) || 0;
                    subtotal += quantity * unitPrice;
                });

                const discount = parseFloat(document.querySelector('input[name="discount"]').value) || 0;
                const tax = parseFloat(document.querySelector('input[name="tax"]').value) || 0;
                const shipping = parseFloat(document.querySelector('input[name="shipping_cost"]').value) || 0;

                const taxShippingTotal = tax + shipping;
                const finalAmount = subtotal - discount + taxShippingTotal;

                // به روز رسانی نمایش مقادیر
                document.getElementById('subtotal-amount').textContent = new Intl.NumberFormat('fa-IR').format(subtotal);
                document.getElementById('discount-amount').textContent = new Intl.NumberFormat('fa-IR').format(discount);
                document.getElementById('tax-shipping-amount').textContent = new Intl.NumberFormat('fa-IR').format(taxShippingTotal);
                document.getElementById('final-amount').textContent = new Intl.NumberFormat('fa-IR').format(finalAmount);
            }

            // محاسبه مجدد هنگام تغییر تخفیف، مالیات و هزینه حمل
            document.querySelectorAll('input[name="discount"], input[name="tax"], input[name="shipping_cost"]').forEach(input => {
                input.addEventListener('input', calculateTotals);
            });

            // اتصال رویدادها به آیتم‌های اولیه
            document.querySelectorAll('.item-row').forEach(row => {
                attachItemEvents(row);
            });

            // محاسبه اولیه
            calculateTotals();
        });
    </script>

    <style>
        .item-row {
            transition: all 0.3s ease;
        }

        .item-row:hover {
            background-color: #f8fafc;
            border-color: #cbd5e0;
        }

        input:read-only {
            background-color: #f7fafc;
            color: #4a5568;
        }
    </style>
@endsection

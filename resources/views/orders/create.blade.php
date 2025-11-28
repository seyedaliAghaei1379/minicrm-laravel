@extends('layouts.sidebar')
@section('title', 'ایجاد سفارش جدید')
@section('page-title', 'ایجاد سفارش جدید')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ایجاد سفارش جدید</h2>
                <p class="text-gray-600 mt-1">اطلاعات سفارش جدید را وارد کنید</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('orders.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- فرم اصلی -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <form action="{{ route('orders.store') }}" method="POST" id="orderForm">
                    @csrf

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- بخش اصلی -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- اطلاعات سفارش -->
                            <div class="bg-blue-50 rounded-xl p-5 border border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 mb-3">
                                    اطلاعات سفارش
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-600">شماره سفارش:</span>
                                        <span class="font-mono font-bold text-blue-700">
                                            {{ \App\Models\Order::generateOrderNumber() }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-600">تاریخ:</span>
                                        <span class="font-medium text-gray-800">
                                            {{ \Carbon\Carbon::now()->format('Y/m/d H:i') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت انتخاب مشتری -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                    انتخاب مشتری
                                </h3>
                                <div class="space-y-2">
                                    <label for="customerSearch" class="block text-sm font-medium text-gray-700">
                                        مشتری <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                               id="customerSearch"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="جستجو نام مشتری، شرکت یا شماره تماس..."
                                               autocomplete="off"
                                               value="{{ $selectedCustomer ? $selectedCustomer->name . ($selectedCustomer->company_name ? ' - ' . $selectedCustomer->company_name : '') . ($selectedCustomer->mobile ? ' (' . $selectedCustomer->mobile . ')' : '') : '' }}">
                                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                            </svg>
                                        </div>
                                        <select name="customer_id" id="customer_id"
                                                class="hidden w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('customer_id') border-red-500 @enderror" required>
                                            <option value="">انتخاب مشتری</option>
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->id }}"
                                                        data-search="{{ $customer->name }} {{ $customer->company_name ?? '' }} {{ $customer->mobile ?? '' }} {{ $customer->phone ?? '' }} {{ $customer->email ?? '' }}"
                                                    {{ ($selectedCustomer && $selectedCustomer->id == $customer->id) || old('customer_id') == $customer->id ? 'selected' : '' }}>
                                                    {{ $customer->name }}
                                                    @if($customer->company_name) - {{ $customer->company_name }} @endif
                                                    @if($customer->mobile) ({{ $customer->mobile }}) @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="customerResults" class="hidden absolute z-50 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                                    </div>
                                    <div id="customerError" class="hidden text-red-500 text-xs mt-1">لطفاً یک مشتری انتخاب کنید</div>
                                    @error('customer_id')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                    @enderror

                                    <!-- نمایش اطلاعات مشتری انتخاب شده -->
                                    <div id="selectedCustomerInfo" class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg {{ !$selectedCustomer && !old('customer_id') ? 'hidden' : '' }}">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-semibold text-green-800" id="customerName">
                                                    @if($selectedCustomer)
                                                        {{ $selectedCustomer->name }}
                                                        @if($selectedCustomer->company_name) - {{ $selectedCustomer->company_name }} @endif
                                                    @endif
                                                </h4>
                                                <div class="text-sm text-green-600 mt-1" id="customerDetails">
                                                    @if($selectedCustomer)
                                                        @if($selectedCustomer->mobile)
                                                            <div>موبایل: {{ $selectedCustomer->mobile }}</div>
                                                        @endif
                                                        @if($selectedCustomer->phone)
                                                            <div>تلفن: {{ $selectedCustomer->phone }}</div>
                                                        @endif
                                                        @if($selectedCustomer->email)
                                                            <div>ایمیل: {{ $selectedCustomer->email }}</div>
                                                        @endif
                                                    @endif
                                                </div>
                                            </div>
                                            <button type="button" id="clearCustomer" class="text-red-500 hover:text-red-700 text-sm">
                                                حذف
                                            </button>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت انتخاب انبار -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                    انتخاب انبار
                                </h3>
                                <div class="space-y-2">
                                    <label for="warehouse_id" class="block text-sm font-medium text-gray-700">
                                        انبار <span class="text-red-500">*</span>
                                    </label>
                                    <select name="warehouse_id" id="warehouse_id"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('warehouse_id') border-red-500 @enderror" required>
                                        <option value="">انتخاب انبار</option>
                                        @foreach($warehouses as $warehouse)
                                            <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                {{ $warehouse->name }} - {{ $warehouse->code }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('warehouse_id')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- کارت آیتم‌های سفارش -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800">
                                        آیتم‌های سفارش
                                    </h3>
                                    <button type="button" id="addItem"
                                            class="bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2 text-sm">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        افزودن آیتم
                                    </button>
                                </div>

                                <div id="orderItems" class="space-y-5">
                                    <!-- آیتم اول -->
                                    <div class="order-item bg-gray-50 p-5 rounded-xl border border-gray-200">
                                        <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                                            <div class="md:col-span-5 relative">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">محصول <span class="text-red-500">*</span></label>
                                                <div class="relative">
                                                    <input type="text"
                                                           class="product-search w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                           placeholder="جستجو نام محصول یا کد کالا..."
                                                           autocomplete="off">
                                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                                        </svg>
                                                    </div>
                                                    <select name="items[0][product_id]"
                                                            class="product-select hidden w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                                                        <option value="">انتخاب محصول</option>
                                                        @foreach($products as $product)
                                                            @php
                                                                $totalStock = $product->currentInventory->sum('physical_quantity') ?? 0;
                                                                $availableStock = $product->currentInventory->sum('physical_quantity') - $product->currentInventory->sum('reserved_quantity');
                                                            @endphp
                                                            <option value="{{ $product->id }}"
                                                                    data-search="{{ $product->name }} {{ $product->sku ?? '' }} {{ $product->barcode ?? '' }}"
                                                                    data-price="{{ $product->price }}"
                                                                    data-cost="{{ $product->average_cost ?? 0 }}"
                                                                    data-stock="{{ $totalStock }}"
                                                                    data-available="{{ $availableStock }}"
                                                                    data-sku="{{ $product->sku ?? '' }}"
                                                                    data-name="{{ $product->name }}"
                                                                    data-unit="{{ $product->unit ?? 'عدد' }}">
                                                                {{ $product->name }} ({{ $product->sku ?? 'بدون کد' }}) - موجودی: {{ number_format($availableStock) }} {{ $product->unit ?? 'عدد' }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                    <div class="product-results hidden absolute z-40 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                                                </div>
                                                <div class="mt-2 flex flex-wrap gap-2">
                                                    <small class="stock-info text-xs px-2 py-1 rounded bg-gray-100 text-gray-600 hidden"></small>
                                                    <small class="available-info text-xs px-2 py-1 rounded bg-green-100 text-green-700 hidden"></small>
                                                    <small class="sku-info text-xs px-2 py-1 rounded bg-blue-100 text-blue-700 hidden"></small>
                                                </div>
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">تعداد <span class="text-red-500">*</span></label>
                                                <input type="number" name="items[0][quantity]"
                                                       class="quantity-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                       min="0.001" step="0.001" value="{{ old('items.0.quantity', 1) }}" required>
                                            </div>
                                            <div class="md:col-span-3">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (تومان) <span class="text-red-500">*</span></label>
                                                <input type="number" name="items[0][unit_price]"
                                                       class="price-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                       step="0.01" min="0" value="{{ old('items.0.unit_price', '') }}" required>
                                            </div>
                                            <div class="md:col-span-2">
                                                <label class="block text-sm font-medium text-gray-700 mb-2">قیمت کل</label>
                                                <div class="total-price w-full px-4 py-2.5 bg-blue-50 rounded-lg text-sm font-bold text-blue-700 text-center">
                                                    0 تومان
                                                </div>
                                            </div>
                                        </div>
                                        <div class="mt-3 flex justify-between items-center">
                                            <div class="text-xs text-gray-500 product-name hidden"></div>
                                            <button type="button" class="remove-item text-red-500 hover:text-red-700 text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                                حذف آیتم
                                            </button>
                                        </div>
                                    </div>
                                </div>

                                <!-- نمایش خطاهای آیتم‌ها -->
                                @if($errors->has('items'))
                                    <div class="mt-4 p-3 bg-red-50 border border-red-200 rounded-lg">
                                        <p class="text-red-600 text-sm">
                                            {{ $errors->first('items') }}
                                        </p>
                                    </div>
                                @endif
                            </div>

                            <!-- کارت محاسبات مالی -->
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                    محاسبات مالی
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">تخفیف</label>
                                        <div class="flex gap-2">
                                            <select id="discount_type" class="w-24 px-2 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                <option value="percent" {{ old('discount_type') == 'percent' ? 'selected' : '' }}>%</option>
                                                <option value="amount" {{ old('discount_type') == 'amount' ? 'selected' : '' }}>تومان</option>
                                            </select>
                                            <input type="number" id="discount_input"
                                                   class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                   min="0" step="0.1" value="{{ old('discount_value', 0) }}">
                                        </div>
                                        <input type="hidden" id="discount" name="discount" value="{{ old('discount', 0) }}">
                                        <div class="text-xs text-gray-500 mt-1" id="discount-amount">0 تومان</div>
                                    </div>
                                    <div>
                                        <label for="tax_percent" class="block text-sm font-medium text-gray-700 mb-2">مالیات (%)</label>
                                        <input type="number" id="tax_percent"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               min="0" max="100" step="0.1" value="{{ old('tax_percent', 10) }}">
                                        <input type="hidden" id="tax" name="tax" value="{{ old('tax', 0) }}">
                                        <div class="text-xs text-gray-500 mt-1" id="tax-amount">0 تومان</div>
                                    </div>
                                    <div>
                                        <label for="shipping_cost" class="block text-sm font-medium text-gray-700 mb-2">هزینه ارسال (تومان)</label>
                                        <input type="number" id="shipping_cost" name="shipping_cost"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               step="0.01" min="0" value="{{ old('shipping_cost', 0) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- سایدبار -->
                        <div class="space-y-6">
                            <!-- کارت خلاصه سفارش -->
                            <div class="bg-green-50 p-5 rounded-xl border border-green-200">
                                <h3 class="text-lg font-semibold text-green-800 mb-4">
                                    خلاصه سفارش
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">جمع محصولات:</span>
                                        <span id="subtotal" class="font-bold text-gray-800">0 تومان</span>
                                    </div>
                                    <div class="text-xs text-gray-500 text-left" id="subtotal-words"></div>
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
                                        <span id="tax-display" class="font-medium text-gray-800">0 تومان (0%)</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">تخفیف:</span>
                                        <span id="discount-display" class="font-medium text-red-600">0 تومان</span>
                                    </div>
                                    <div class="flex justify-between border-t border-green-300 pt-3 font-bold text-lg bg-green-100 -mx-3 -mb-3 px-3 py-3 rounded-b-xl">
                                        <span class="text-green-800">مبلغ نهایی:</span>
                                        <span id="final-price" class="text-green-600">0 تومان</span>
                                    </div>
                                    <div class="text-xs text-gray-600 text-left px-3" id="final-words"></div>
                                </div>
                            </div>

                            <!-- کارت اطلاعات پرداخت -->
                            <div class="bg-blue-50 p-5 rounded-xl border border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 mb-4">
                                    اطلاعات پرداخت
                                </h3>
                                <div class="bg-blue-50 p-5 rounded-xl border border-blue-200">
                                    <h3 class="text-lg font-semibold text-blue-800 mb-4">
                                        اطلاعات پرداخت
                                    </h3>
                                    <div>
                                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">روش پرداخت</label>
                                        <select name="payment_method" id="payment_method"
                                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">انتخاب روش پرداخت</option>
                                            @foreach($paymentMethods as $value => $label)
                                                <option value="{{ $value }}" {{ old('payment_method') == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت آدرس‌ها -->
                            <div class="bg-purple-50 p-5 rounded-xl border border-purple-200">
                                <h3 class="text-lg font-semibold text-purple-800 mb-4">
                                    آدرس‌ها
                                </h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-2">آدرس ارسال</label>
                                        <textarea name="shipping_address" id="shipping_address"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3" placeholder="آدرس کامل ارسال">{{ old('shipping_address') }}</textarea>
                                    </div>
                                    <div>
                                        <label for="billing_address" class="block text-sm font-medium text-gray-700 mb-2">آدرس صورتحساب</label>
                                        <textarea name="billing_address" id="billing_address"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3" placeholder="آدرس صورتحساب">{{ old('billing_address') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت یادداشت‌ها -->
                            <div class="bg-yellow-50 p-5 rounded-xl border border-yellow-200">
                                <h3 class="text-lg font-semibold text-yellow-800 mb-4">
                                    یادداشت‌ها
                                </h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت داخلی</label>
                                        <textarea name="notes" id="notes"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3" placeholder="یادداشت‌های داخلی برای سفارش">{{ old('notes') }}</textarea>
                                    </div>
                                    <div>
                                        <label for="customer_notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت برای مشتری</label>
                                        <textarea name="customer_notes" id="customer_notes"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3" placeholder="یادداشت‌هایی که مشتری می‌بیند">{{ old('customer_notes') }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت دکمه‌های اقدام -->
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                <div class="space-y-3">
                                    <button type="submit"
                                            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                        ایجاد سفارش
                                    </button>
                                    <a href="{{ route('orders.index') }}"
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

            // تابع تبدیل عدد به حروف فارسی
            function numberToWords(num) {
                if (num === 0) return 'صفر تومان';
                num = Math.floor(num);

                const ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
                const tens = ['', '', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
                const hundreds = ['', 'یکصد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
                const teens = ['ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
                const scale = ['', 'هزار', 'میلیون', 'میلیارد'];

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

                return result + ' تومان';
            }

            // تابع فرمت اعداد با جداکننده سه رقمی
            function formatNumber(num) {
                return new Intl.NumberFormat('fa-IR').format(Math.round(num));
            }

            // جستجوی مشتری
            const customerSearch = document.getElementById('customerSearch');
            const customerSelect = document.getElementById('customer_id');
            const customerResults = document.getElementById('customerResults');
            const selectedCustomerInfo = document.getElementById('selectedCustomerInfo');
            const customerName = document.getElementById('customerName');
            const customerDetails = document.getElementById('customerDetails');
            const clearCustomer = document.getElementById('clearCustomer');
            const customerError = document.getElementById('customerError');

            // اگر مشتری از قبل انتخاب شده باشد
            @if($selectedCustomer)
            customerSearch.classList.add('hidden');
            @endif

            customerSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase().trim();
                const options = customerSelect.querySelectorAll('option');

                customerResults.innerHTML = '';

                if (searchTerm.length > 1) {
                    let hasResults = false;

                    options.forEach(option => {
                        if (option.value && option.getAttribute('data-search').toLowerCase().includes(searchTerm)) {
                            const div = document.createElement('div');
                            div.className = 'px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 transition-colors';
                            div.innerHTML = `
                                <div class="font-medium text-gray-800">${option.textContent}</div>
                                <div class="text-xs text-gray-500 mt-1">${option.getAttribute('data-search')}</div>
                            `;
                            div.addEventListener('click', function() {
                                customerSelect.value = option.value;
                                customerSearch.value = option.textContent;
                                customerResults.classList.add('hidden');
                                customerError.classList.add('hidden');

                                // نمایش اطلاعات مشتری انتخاب شده
                                const customerText = option.textContent;
                                const searchData = option.getAttribute('data-search').split(' ');
                                const mobile = searchData.find(item => item.includes('09'));
                                const phone = searchData.find(item => item.includes('0') && item.length === 11 && !item.includes('09'));
                                const email = searchData.find(item => item.includes('@'));

                                customerName.textContent = customerText.split('(')[0].trim();
                                customerDetails.innerHTML = '';
                                if (mobile) {
                                    customerDetails.innerHTML += `<div>موبایل: ${mobile}</div>`;
                                }
                                if (phone) {
                                    customerDetails.innerHTML += `<div>تلفن: ${phone}</div>`;
                                }
                                if (email) {
                                    customerDetails.innerHTML += `<div>ایمیل: ${email}</div>`;
                                }

                                selectedCustomerInfo.classList.remove('hidden');
                                customerSearch.classList.add('hidden');
                            });
                            customerResults.appendChild(div);
                            hasResults = true;
                        }
                    });

                    if (hasResults) {
                        customerResults.classList.remove('hidden');
                    } else {
                        customerResults.classList.add('hidden');
                        const noResult = document.createElement('div');
                        noResult.className = 'px-4 py-3 text-gray-500 text-center';
                        noResult.textContent = 'مشتری یافت نشد';
                        customerResults.appendChild(noResult);
                        customerResults.classList.remove('hidden');
                    }
                } else {
                    customerResults.classList.add('hidden');
                }
            });

            // حذف انتخاب مشتری
            clearCustomer.addEventListener('click', function() {
                customerSelect.value = '';
                customerSearch.value = '';
                selectedCustomerInfo.classList.add('hidden');
                customerSearch.classList.remove('hidden');
                customerSearch.focus();
            });

            // بستن نتایج جستجو با کلیک خارج
            document.addEventListener('click', function(e) {
                if (!customerSearch.contains(e.target) && !customerResults.contains(e.target)) {
                    customerResults.classList.add('hidden');
                }
            });

            // جستجوی محصول
            function initProductSearch(productSearch, productSelect, productResults) {
                productSearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase().trim();
                    const options = productSelect.querySelectorAll('option');

                    productResults.innerHTML = '';

                    if (searchTerm.length > 1) {
                        let hasResults = false;

                        options.forEach(option => {
                            if (option.value && option.getAttribute('data-search').toLowerCase().includes(searchTerm)) {
                                const div = document.createElement('div');
                                div.className = 'px-4 py-3 hover:bg-blue-50 cursor-pointer border-b border-gray-100 transition-colors';
                                const stock = option.getAttribute('data-stock');
                                const available = option.getAttribute('data-available');
                                const price = option.getAttribute('data-price');
                                const sku = option.getAttribute('data-sku');
                                const unit = option.getAttribute('data-unit');

                                div.innerHTML = `
                                    <div class="font-medium text-gray-800">${option.getAttribute('data-name')}</div>
                                    <div class="text-xs text-gray-500 mt-1 space-y-1">
                                        <div class="flex justify-between">
                                            <span>کد: ${sku}</span>
                                            <span>قیمت: ${formatNumber(price)} تومان</span>
                                        </div>
                                        <div class="flex justify-between">
                                            <span>موجودی کل: ${formatNumber(stock)} ${unit}</span>
                                            <span class="${available <= 0 ? 'text-red-500' : 'text-green-500'}">موجودی قابل فروش: ${formatNumber(available)} ${unit}</span>
                                        </div>
                                    </div>
                                `;
                                div.addEventListener('click', function() {
                                    productSelect.value = option.value;
                                    productSearch.value = option.getAttribute('data-name');
                                    productResults.classList.add('hidden');

                                    // تنظیم قیمت و موجودی
                                    const price = option.getAttribute('data-price');
                                    const stock = option.getAttribute('data-stock');
                                    const available = option.getAttribute('data-available');
                                    const sku = option.getAttribute('data-sku');
                                    const name = option.getAttribute('data-name');
                                    const unit = option.getAttribute('data-unit');
                                    const item = productSearch.closest('.order-item');

                                    if (price) {
                                        item.querySelector('.price-input').value = price;
                                    }

                                    const stockInfo = item.querySelector('.stock-info');
                                    const availableInfo = item.querySelector('.available-info');
                                    const skuInfo = item.querySelector('.sku-info');
                                    const productName = item.querySelector('.product-name');

                                    // نمایش اطلاعات موجودی
                                    if (stock) {
                                        stockInfo.textContent = `موجودی کل: ${formatNumber(stock)} ${unit}`;
                                        stockInfo.classList.remove('hidden');
                                    }

                                    // نمایش موجودی قابل فروش
                                    if (available !== null) {
                                        availableInfo.textContent = `قابل فروش: ${formatNumber(available)} ${unit}`;
                                        availableInfo.classList.remove('hidden', 'bg-red-100', 'text-red-700', 'bg-green-100', 'text-green-700', 'bg-yellow-100', 'text-yellow-700');

                                        if (parseFloat(available) > 10) {
                                            availableInfo.classList.add('bg-green-100', 'text-green-700');
                                        } else if (parseFloat(available) > 0) {
                                            availableInfo.classList.add('bg-yellow-100', 'text-yellow-700');
                                        } else {
                                            availableInfo.classList.add('bg-red-100', 'text-red-700');
                                        }
                                    }

                                    // نمایش کد کالا
                                    if (sku) {
                                        skuInfo.textContent = `کد: ${sku}`;
                                        skuInfo.classList.remove('hidden');
                                    }

                                    // نمایش نام محصول
                                    if (name) {
                                        productName.textContent = name;
                                        productName.classList.remove('hidden');
                                    }

                                    calculateItemTotal(item);
                                    calculateTotals();
                                });
                                productResults.appendChild(div);
                                hasResults = true;
                            }
                        });

                        if (hasResults) {
                            productResults.classList.remove('hidden');
                        } else {
                            productResults.classList.add('hidden');
                            const noResult = document.createElement('div');
                            noResult.className = 'px-4 py-3 text-gray-500 text-center';
                            noResult.textContent = 'محصول یافت نشد';
                            productResults.appendChild(noResult);
                            productResults.classList.remove('hidden');
                        }
                    } else {
                        productResults.classList.add('hidden');
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!productSearch.contains(e.target) && !productResults.contains(e.target)) {
                        productResults.classList.add('hidden');
                    }
                });
            }

            // افزودن آیتم جدید
            document.getElementById('addItem').addEventListener('click', function() {
                const template = document.querySelector('.order-item');
                const newItem = template.cloneNode(true);

                // به روزرسانی نام فیلدها
                newItem.querySelectorAll('input, select').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        input.setAttribute('name', name.replace('[0]', `[${itemCount}]`));
                    }
                    if (input.classList.contains('quantity-input')) input.value = '1';
                    if (input.classList.contains('price-input')) input.value = '';
                    if (input.classList.contains('product-search')) input.value = '';
                    if (input.classList.contains('product-select')) input.value = '';
                });

                newItem.querySelector('.total-price').textContent = '0 تومان';
                newItem.querySelector('.stock-info').classList.add('hidden');
                newItem.querySelector('.available-info').classList.add('hidden');
                newItem.querySelector('.sku-info').classList.add('hidden');
                newItem.querySelector('.product-name').classList.add('hidden');

                // مقداردهی اولیه جستجوی محصول برای آیتم جدید
                const productSearch = newItem.querySelector('.product-search');
                const productSelect = newItem.querySelector('.product-select');
                const productResults = newItem.querySelector('.product-results');
                initProductSearch(productSearch, productSelect, productResults);

                document.getElementById('orderItems').appendChild(newItem);
                itemCount++;
            });

            // مقداردهی اولیه جستجوی محصول برای آیتم اول
            document.querySelectorAll('.order-item').forEach(item => {
                const productSearch = item.querySelector('.product-search');
                const productSelect = item.querySelector('.product-select');
                const productResults = item.querySelector('.product-results');
                initProductSearch(productSearch, productSelect, productResults);
            });

            // حذف آیتم
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-item') || e.target.closest('.remove-item')) {
                    const items = document.querySelectorAll('.order-item');
                    if (items.length > 1) {
                        e.target.closest('.order-item').remove();
                        calculateTotals();
                    } else {
                        alert('حداقل یک آیتم باید در سفارش وجود داشته باشد');
                    }
                }
            });

            // محاسبه قیمت کل آیتم
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('quantity-input') || e.target.classList.contains('price-input')) {
                    const item = e.target.closest('.order-item');
                    calculateItemTotal(item);
                    calculateTotals();
                }
            });

            function calculateItemTotal(item) {
                const qty = parseFloat(item.querySelector('.quantity-input').value) || 0;
                const price = parseFloat(item.querySelector('.price-input').value) || 0;
                const total = qty * price;
                item.querySelector('.total-price').textContent = `${formatNumber(total)} تومان`;
            }

            // محاسبه تخفیف و مالیات
            function calculateDiscountAndTax(subtotal, shipping) {
                const discountType = document.getElementById('discount_type').value;
                const discountInput = parseFloat(document.getElementById('discount_input').value) || 0;
                const taxPercent = parseFloat(document.getElementById('tax_percent').value) || 0;

                // محاسبه جمع پایه (محصولات + ارسال)
                const baseTotal = subtotal + shipping;

                // محاسبه مالیات از روی جمع پایه
                const taxAmount = baseTotal * taxPercent / 100;

                // محاسبه تخفیف
                let discountAmount = 0;
                if (discountType === 'percent') {
                    // تخفیف درصدی از روی جمع پایه
                    discountAmount = baseTotal * discountInput / 100;
                } else {
                    // تخفیف مبلغی ثابت
                    discountAmount = discountInput;
                }

                document.getElementById('discount').value = discountAmount;
                document.getElementById('tax').value = taxAmount;
                document.getElementById('discount-amount').textContent = `${formatNumber(discountAmount)} تومان`;
                document.getElementById('tax-amount').textContent = `${formatNumber(taxAmount)} تومان`;

                return { discountAmount, taxAmount, baseTotal };
            }

            function calculateTotals() {
                let subtotal = 0;

                document.querySelectorAll('.order-item').forEach(item => {
                    const qty = parseFloat(item.querySelector('.quantity-input').value) || 0;
                    const price = parseFloat(item.querySelector('.price-input').value) || 0;
                    subtotal += qty * price;
                });

                const shipping = parseFloat(document.getElementById('shipping_cost').value) || 0;

                // فرمول جدید: (محصولات + ارسال) * مالیات - تخفیف
                const { discountAmount, taxAmount, baseTotal } = calculateDiscountAndTax(subtotal, shipping);

                // مبلغ نهایی = جمع پایه + مالیات - تخفیف
                const final = baseTotal + taxAmount - discountAmount;

                document.getElementById('subtotal').textContent = `${formatNumber(subtotal)} تومان`;
                document.getElementById('subtotal-words').textContent = numberToWords(subtotal);
                document.getElementById('shipping-display').textContent = `${formatNumber(shipping)} تومان`;
                document.getElementById('base-total').textContent = `${formatNumber(baseTotal)} تومان`;
                document.getElementById('tax-display').textContent = `${formatNumber(taxAmount)} تومان (${document.getElementById('tax_percent').value}%)`;
                document.getElementById('discount-display').textContent = `${formatNumber(discountAmount)} تومان (${document.getElementById('discount_type').value === 'percent' ? document.getElementById('discount_input').value + '%' : 'عدد'})`;
                document.getElementById('final-price').textContent = `${formatNumber(final)} تومان`;
                document.getElementById('final-words').textContent = numberToWords(final);
            }

            // رویدادهای ورودی و تغییر برای محاسبات
            ['discount_type', 'discount_input', 'tax_percent', 'shipping_cost'].forEach(id => {
                document.getElementById(id).addEventListener('input', calculateTotals);
                document.getElementById(id).addEventListener('change', calculateTotals);
            });

            // بررسی صحت قبل از ارسال فرم
            document.getElementById('orderForm').addEventListener('submit', function(e) {
                const customerField = document.getElementById('customer_id');
                const warehouseField = document.getElementById('warehouse_id');
                let hasErrors = false;

                // بررسی انتخاب مشتری
                if (!customerField.value) {
                    e.preventDefault();
                    hasErrors = true;
                    customerError.classList.remove('hidden');
                    customerSearch.focus();
                    customerSearch.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                // بررسی انتخاب انبار
                if (!warehouseField.value) {
                    e.preventDefault();
                    hasErrors = true;
                    alert('لطفاً انبار را انتخاب کنید.');
                    warehouseField.focus();
                    warehouseField.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                // بررسی وجود حداقل یک آیتم
                const items = document.querySelectorAll('.order-item');
                if (items.length === 0) {
                    e.preventDefault();
                    hasErrors = true;
                    alert('حداقل یک محصول باید به سفارش اضافه شود.');
                    return;
                }

                // بررسی اینکه محصول‌ها انتخاب شده باشند
                let productErrors = [];
                document.querySelectorAll('.order-item').forEach((item, index) => {
                    const select = item.querySelector('.product-select');
                    const search = item.querySelector('.product-search');

                    if (!select.value) {
                        productErrors.push({
                            index: index + 1,
                            element: search
                        });
                    }
                });

                if (productErrors.length > 0) {
                    e.preventDefault();
                    hasErrors = true;
                    alert(`لطفاً برای آیتم ${productErrors[0].index} محصول را انتخاب کنید.`);
                    productErrors[0].element.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    productErrors[0].element.focus();
                    return;
                }

                // اگر هیچ خطایی نبود، فرم ارسال می‌شود
                if (!hasErrors) {
                    // نمایش loading
                    const submitBtn = this.querySelector('button[type="submit"]');
                    const originalText = submitBtn.innerHTML;
                    submitBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        در حال ایجاد سفارش...
                    `;
                    submitBtn.disabled = true;

                    // بازگشت به حالت عادی در صورت خطا
                    setTimeout(() => {
                        submitBtn.innerHTML = originalText;
                        submitBtn.disabled = false;
                    }, 5000);
                }
            });

            // محاسبه اولیه
            calculateTotals();
        });
    </script>

    <style>
        .order-item {
            transition: all 0.3s ease;
        }
        .order-item:hover {
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        }
        #customerResults div:hover, .product-results div:hover {
            background-color: #eff6ff;
        }
        .hidden {
            display: none !important;
        }
        .animate-spin {
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            from { transform: rotate(0deg); }
            to { transform: rotate(360deg); }
        }
    </style>
@endsection

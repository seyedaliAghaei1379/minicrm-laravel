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
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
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
                                        <select name="customer_id" id="customer_id" required
                                                class="hidden w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('customer_id') border-red-500 @enderror">
                                            <option value="">انتخاب مشتری</option>
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->id }}"
                                                        data-search="{{ $customer->name }} {{ $customer->company_name }} {{ $customer->mobile }} {{ $customer->phone }} {{ $customer->email }}"
                                                    {{ old('customer_id', $selectedCustomer?->id) == $customer->id ? 'selected' : '' }}>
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
                                    <div id="selectedCustomerInfo" class="mt-3 p-3 bg-green-50 border border-green-200 rounded-lg {{ !$selectedCustomer ? 'hidden' : '' }}">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-semibold text-green-800" id="customerName">
                                                    {{ $selectedCustomer?->name ?? '' }}
                                                </h4>
                                                <div class="text-sm text-green-600 mt-1" id="customerDetails">
                                                    @if($selectedCustomer?->company_name)
                                                        <div>شرکت: {{ $selectedCustomer->company_name }}</div>
                                                    @endif
                                                    @if($selectedCustomer?->mobile)
                                                        <div>موبایل: {{ $selectedCustomer->mobile }}</div>
                                                    @endif
                                                    @if($selectedCustomer?->phone)
                                                        <div>تلفن: {{ $selectedCustomer->phone }}</div>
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

                            <!-- اطلاعات انبار و پرداخت -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات انبار و پرداخت</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="warehouse_id" class="block text-sm font-medium text-gray-700 mb-2">
                                            انبار <span class="text-red-500">*</span>
                                        </label>
                                        <select name="warehouse_id" id="warehouse_id" required
                                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('warehouse_id') border-red-500 @enderror">
                                            <option value="">انتخاب انبار</option>
                                            @foreach($warehouses as $warehouse)
                                                <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                                    {{ $warehouse->name }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('warehouse_id')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">
                                            روش پرداخت
                                        </label>
                                        <select name="payment_method" id="payment_method"
                                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                            <option value="">انتخاب روش پرداخت</option>
                                            @foreach($paymentMethods as $value => $label)
                                                <option value="{{ $value }}" {{ old('payment_method') == $value ? 'selected' : '' }}>
                                                    {{ $label }}
                                                </option>
                                            @endforeach
                                        </select>
                                        @error('payment_method')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>

                                <!-- حالت پرداخت -->
                                <div class="mt-4">
                                    <label class="block text-sm font-medium text-gray-700 mb-2">
                                        حالت پرداخت <span class="text-red-500">*</span>
                                    </label>
                                    <div class="grid grid-cols-2 gap-4">
                                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="payment_mode" value="cash"
                                                   class="text-blue-600 focus:ring-blue-500"
                                                {{ old('payment_mode', 'cash') == 'cash' ? 'checked' : '' }}>
                                            <span class="mr-2 text-sm font-medium text-gray-700">نقدی</span>
                                        </label>
                                        <label class="flex items-center p-3 border border-gray-300 rounded-lg cursor-pointer hover:bg-gray-50">
                                            <input type="radio" name="payment_mode" value="installment"
                                                   class="text-blue-600 focus:ring-blue-500"
                                                {{ old('payment_mode') == 'installment' ? 'checked' : '' }}>
                                            <span class="mr-2 text-sm font-medium text-gray-700">اقساطی</span>
                                        </label>
                                    </div>
                                    @error('payment_mode')
                                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- بخش اقساط (مخفی در ابتدا) -->
                                <div id="installmentsSection" class="mt-4 {{ old('payment_mode') == 'installment' ? '' : 'hidden' }}">
                                    <h4 class="text-md font-semibold text-gray-800 mb-3">اطلاعات اقساط</h4>
                                    <div id="installmentsContainer" class="space-y-3">
                                        @if(old('payment_mode') == 'installment' && !empty(old('installments')))
                                            @foreach(old('installments') as $index => $installment)
                                                <div class="installment-item grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">مبلغ قسط (تومان)</label>
                                                        <input type="number" name="installments[{{ $index }}][amount]" required
                                                               class="installment-amount w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                               min="1" step="0.01" placeholder="مبلغ قسط" value="{{ $installment['amount'] ?? '' }}">
                                                    </div>
                                                    <div>
                                                        <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ سررسید</label>
                                                        <input type="date" name="installments[{{ $index }}][due_date]" required
                                                               class="installment-due-date w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500" value="{{ $installment['due_date'] ?? '' }}">
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <!-- قسط اول -->
                                            <div class="installment-item grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-blue-50 rounded-lg border border-blue-200">
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">مبلغ قسط (تومان)</label>
                                                    <input type="number" name="installments[0][amount]" required
                                                           class="installment-amount w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                                           min="1" step="0.01" placeholder="مبلغ قسط">
                                                </div>
                                                <div>
                                                    <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ سررسید</label>
                                                    <input type="date" name="installments[0][due_date]" required
                                                           class="installment-due-date w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                                                </div>
                                            </div>
                                        @endif
                                    </div>
                                    <button type="button" id="addInstallment" class="mt-2 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                        </svg>
                                        افزودن قسط
                                    </button>
                                </div>
                            </div>

                            <!-- کارت آیتم‌های سفارش -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800">
                                        آیتم‌های سفارش <span class="text-red-500">*</span>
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
                                    @if(!empty(old('items')))
                                        @foreach(old('items') as $index => $item)
                                            <div class="order-item bg-gray-50 p-5 rounded-xl border border-gray-200">
                                                <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                                                    <div class="md:col-span-5 relative">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">محصول <span class="text-red-500">*</span></label>
                                                        <div class="relative">
                                                            <input type="text"
                                                                   class="product-search w-full px-4 py-2.5 border {{ $errors->has("items.{$index}.product_id") ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                                   placeholder="جستجو نام محصول یا کد کالا..."
                                                                   autocomplete="off"
                                                                   value="{{ $products->find($item['product_id'])->name ?? '' }}">
                                                            <div class="absolute left-3 top-1/2 transform -translate-y-1/2 text-gray-400">
                                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                                                </svg>
                                                            </div>
                                                            <select name="items[{{ $index }}][product_id]" required
                                                                    class="product-select hidden w-full px-4 py-2.5 border {{ $errors->has("items.{$index}.product_id") ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                                <option value="">انتخاب محصول</option>
                                                                @foreach($products as $product)
                                                                    <option value="{{ $product->id }}"
                                                                            data-search="{{ $product->name }} {{ $product->sku }} {{ $product->barcode }}"
                                                                            data-price="{{ $product->price }}"
                                                                            data-cost="{{ $product->average_cost }}"
                                                                            data-stock="{{ $product->total_stock }}"
                                                                            data-sku="{{ $product->sku }}"
                                                                            data-name="{{ $product->name }}"
                                                                        {{ $item['product_id'] == $product->id ? 'selected' : '' }}>
                                                                        {{ $product->name }} ({{ $product->sku }}) - موجودی: {{ number_format($product->total_stock) }}
                                                                    </option>
                                                                @endforeach
                                                            </select>
                                                            <div class="product-results hidden absolute z-40 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                                                        </div>
                                                        @if($errors->has("items.{$index}.product_id"))
                                                            <p class="text-red-500 text-xs mt-1">{{ $errors->first("items.{$index}.product_id") }}</p>
                                                        @endif
                                                        <div class="mt-2 flex flex-wrap gap-2">
                                                            <small class="stock-info text-xs px-2 py-1 rounded bg-red-100 text-red-700 hidden">
                                                                موجودی: 0 عدد
                                                            </small>
                                                            <small class="sku-info text-xs px-2 py-1 rounded bg-blue-100 text-blue-700 hidden">
                                                                کد:
                                                            </small>
                                                        </div>
                                                    </div>
                                                    <div class="md:col-span-2">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">تعداد <span class="text-red-500">*</span></label>
                                                        <input type="number" name="items[{{ $index }}][quantity]" required
                                                               class="quantity-input w-full px-4 py-2.5 border {{ $errors->has("items.{$index}.quantity") ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                               min="0.01" step="0.01" value="{{ $item['quantity'] ?? 1 }}">
                                                        @if($errors->has("items.{$index}.quantity"))
                                                            <p class="text-red-500 text-xs mt-1">{{ $errors->first("items.{$index}.quantity") }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="md:col-span-3">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (تومان) <span class="text-red-500">*</span></label>
                                                        <input type="number" name="items[{{ $index }}][unit_price]" required
                                                               class="price-input w-full px-4 py-2.5 border {{ $errors->has("items.{$index}.unit_price") ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                               step="0.01" min="0" value="{{ $item['unit_price'] ?? 0 }}">
                                                        @if($errors->has("items.{$index}.unit_price"))
                                                            <p class="text-red-500 text-xs mt-1">{{ $errors->first("items.{$index}.unit_price") }}</p>
                                                        @endif
                                                    </div>
                                                    <div class="md:col-span-2">
                                                        <label class="block text-sm font-medium text-gray-700 mb-2">قیمت کل</label>
                                                        <div class="total-price w-full px-4 py-2.5 bg-blue-50 rounded-lg text-sm font-bold text-blue-700 text-center">
                                                            {{ number_format(($item['quantity'] ?? 0) * ($item['unit_price'] ?? 0)) }} تومان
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
                                        @endforeach
                                    @else
                                        <!-- آیتم نمونه -->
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
                                                        <select name="items[0][product_id]" required
                                                                class="product-select hidden w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                                            <option value="">انتخاب محصول</option>
                                                            @foreach($products as $product)
                                                                <option value="{{ $product->id }}"
                                                                        data-search="{{ $product->name }} {{ $product->sku }} {{ $product->barcode }}"
                                                                        data-price="{{ $product->price }}"
                                                                        data-cost="{{ $product->average_cost }}"
                                                                        data-stock="{{ $product->total_stock }}"
                                                                        data-sku="{{ $product->sku }}"
                                                                        data-name="{{ $product->name }}">
                                                                    {{ $product->name }} ({{ $product->sku }}) - موجودی: {{ number_format($product->total_stock) }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="product-results hidden absolute z-40 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                                                    </div>
                                                    <div class="mt-2 flex flex-wrap gap-2">
                                                        <small class="stock-info text-xs px-2 py-1 rounded bg-red-100 text-red-700 hidden">
                                                            موجودی: 0 عدد
                                                        </small>
                                                        <small class="sku-info text-xs px-2 py-1 rounded bg-blue-100 text-blue-700 hidden">
                                                            کد:
                                                        </small>
                                                    </div>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">تعداد <span class="text-red-500">*</span></label>
                                                    <input type="number" name="items[0][quantity]" required
                                                           class="quantity-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                           min="0.01" step="0.01" value="1">
                                                </div>
                                                <div class="md:col-span-3">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (تومان) <span class="text-red-500">*</span></label>
                                                    <input type="number" name="items[0][unit_price]" required
                                                           class="price-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                           step="0.01" min="0" value="0">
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
                                    @endif
                                </div>
                            </div>

                            <!-- کارت محاسبات مالی -->
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                    محاسبات مالی
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-2">تخفیف (تومان)</label>
                                        <input type="number" id="discount" name="discount"
                                               class="w-full px-4 py-2.5 border {{ $errors->has('discount') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               step="0.01" min="0" value="{{ old('discount', 0) }}">
                                        @if($errors->has('discount'))
                                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('discount') }}</p>
                                        @endif
                                    </div>
                                    <div>
                                        <label for="tax" class="block text-sm font-medium text-gray-700 mb-2">مالیات (تومان)</label>
                                        <input type="number" id="tax" name="tax"
                                               class="w-full px-4 py-2.5 border {{ $errors->has('tax') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               step="0.01" min="0" value="{{ old('tax', 0) }}">
                                        @if($errors->has('tax'))
                                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('tax') }}</p>
                                        @endif
                                    </div>
                                    <div>
                                        <label for="shipping_cost" class="block text-sm font-medium text-gray-700 mb-2">هزینه ارسال (تومان)</label>
                                        <input type="number" id="shipping_cost" name="shipping_cost"
                                               class="w-full px-4 py-2.5 border {{ $errors->has('shipping_cost') ? 'border-red-500' : 'border-gray-300' }} rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               step="0.01" min="0" value="{{ old('shipping_cost', 0) }}">
                                        @if($errors->has('shipping_cost'))
                                            <p class="text-red-500 text-xs mt-1">{{ $errors->first('shipping_cost') }}</p>
                                        @endif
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
                                    <div class="text-xs text-gray-600 text-left px-3" id="final-words"></div>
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
                                        @error('shipping_address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="billing_address" class="block text-sm font-medium text-gray-700 mb-2">آدرس صورتحساب</label>
                                        <textarea name="billing_address" id="billing_address"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3" placeholder="آدرس صورتحساب">{{ old('billing_address') }}</textarea>
                                        @error('billing_address')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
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
                                        @error('notes')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="customer_notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت برای مشتری</label>
                                        <textarea name="customer_notes" id="customer_notes"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3" placeholder="یادداشت‌هایی که مشتری می‌بیند">{{ old('customer_notes') }}</textarea>
                                        @error('customer_notes')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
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
            let itemCount = {{ !empty(old('items')) ? count(old('items')) : 1 }};
            let installmentCount = {{ !empty(old('installments')) ? count(old('installments')) : 1 }};

            // تابع تبدیل عدد به حروف فارسی
            function numberToWords(num) {
                if (num === 0) return 'صفر تومان';
                num = Math.floor(num);
                const ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
                const tens = ['', '', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
                const hundreds = ['', 'یکصد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
                const teens = ['ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];

                function convertGroup(n) {
                    if (n === 0) return '';
                    let result = '';
                    const h = Math.floor(n / 100);
                    const t = Math.floor((n % 100) / 10);
                    const o = n % 10;

                    if (h > 0) result += hundreds[h];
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
                            result = groupWords + ' ' + (scaleIndex === 1 ? 'هزار' : scaleIndex === 2 ? 'میلیون' : 'میلیارد') + (result ? ' و ' + result : '');
                        } else {
                            result = groupWords + (result ? ' و ' + result : '');
                        }
                    }
                    num = Math.floor(num / 1000);
                    scaleIndex++;
                }
                return result + ' تومان';
            }

            // تابع فرمت اعداد با جداکننده سه رقمی
            function formatNumber(num) {
                return Math.round(num).toString().replace(/\B(?=(\d{3})+(?!\d))/g, ',');
            }

            // مدیریت حالت پرداخت
            const paymentModeRadios = document.querySelectorAll('input[name="payment_mode"]');
            const installmentsSection = document.getElementById('installmentsSection');

            function toggleInstallmentsSection() {
                const selectedPaymentMode = document.querySelector('input[name="payment_mode"]:checked');
                if (selectedPaymentMode && selectedPaymentMode.value === 'installment') {
                    installmentsSection.classList.remove('hidden');
                } else {
                    installmentsSection.classList.add('hidden');
                }
            }

            paymentModeRadios.forEach(radio => {
                radio.addEventListener('change', toggleInstallmentsSection);
            });

            // مقداردهی اولیه بخش اقساط
            toggleInstallmentsSection();

            // افزودن قسط
            document.getElementById('addInstallment').addEventListener('click', function() {
                const container = document.getElementById('installmentsContainer');
                const newInstallment = document.createElement('div');
                newInstallment.className = 'installment-item grid grid-cols-1 md:grid-cols-2 gap-3 p-3 bg-blue-50 rounded-lg border border-blue-200';
                newInstallment.innerHTML = `
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">مبلغ قسط (تومان)</label>
                        <input type="number" name="installments[${installmentCount}][amount]" required
                               class="installment-amount w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               min="1" step="0.01" placeholder="مبلغ قسط">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ سررسید</label>
                        <input type="date" name="installments[${installmentCount}][due_date]" required
                               class="installment-due-date w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                `;
                container.appendChild(newInstallment);
                installmentCount++;
            });

            // جستجوی مشتری
            const customerSearch = document.getElementById('customerSearch');
            const customerSelect = document.getElementById('customer_id');
            const customerResults = document.getElementById('customerResults');
            const selectedCustomerInfo = document.getElementById('selectedCustomerInfo');
            const customerName = document.getElementById('customerName');
            const customerDetails = document.getElementById('customerDetails');
            const clearCustomer = document.getElementById('clearCustomer');
            const customerError = document.getElementById('customerError');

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

                                const customerText = option.textContent;
                                const searchData = option.getAttribute('data-search').split(' ');
                                const mobile = searchData.find(item => item.includes('09'));
                                const phone = searchData.find(item => item.includes('0') && item.length === 11 && !item.includes('09'));

                                customerName.textContent = customerText.split('(')[0].trim();
                                customerDetails.innerHTML = '';
                                if (mobile) customerDetails.innerHTML += `<div>موبایل: ${mobile}</div>`;
                                if (phone) customerDetails.innerHTML += `<div>تلفن: ${phone}</div>`;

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
                                const price = option.getAttribute('data-price');
                                const sku = option.getAttribute('data-sku');

                                div.innerHTML = `
                                    <div class="font-medium text-gray-800">${option.getAttribute('data-name')}</div>
                                    <div class="text-xs text-gray-500 mt-1 flex justify-between">
                                        <span>کد: ${sku}</span>
                                        <span>موجودی: ${formatNumber(stock)}</span>
                                        <span>قیمت: ${formatNumber(price)} تومان</span>
                                    </div>
                                `;
                                div.addEventListener('click', function() {
                                    productSelect.value = option.value;
                                    productSearch.value = option.getAttribute('data-name');
                                    productResults.classList.add('hidden');

                                    const price = option.getAttribute('data-price');
                                    const stock = option.getAttribute('data-stock');
                                    const sku = option.getAttribute('data-sku');
                                    const name = option.getAttribute('data-name');
                                    const item = productSearch.closest('.order-item');

                                    if (price) item.querySelector('.price-input').value = price;

                                    const stockInfo = item.querySelector('.stock-info');
                                    const skuInfo = item.querySelector('.sku-info');
                                    const productName = item.querySelector('.product-name');

                                    if (stock) {
                                        stockInfo.textContent = `موجودی: ${formatNumber(stock)} عدد`;
                                        stockInfo.classList.remove('hidden', 'bg-red-100', 'text-red-700', 'bg-green-100', 'text-green-700', 'bg-yellow-100', 'text-yellow-700');
                                        if (parseInt(stock) > 10) {
                                            stockInfo.classList.add('bg-green-100', 'text-green-700');
                                        } else if (parseInt(stock) > 0) {
                                            stockInfo.classList.add('bg-yellow-100', 'text-yellow-700');
                                        } else {
                                            stockInfo.classList.add('bg-red-100', 'text-red-700');
                                        }
                                    }

                                    if (sku) {
                                        skuInfo.textContent = `کد: ${sku}`;
                                        skuInfo.classList.remove('hidden');
                                    }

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

                newItem.querySelectorAll('input, select').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) input.setAttribute('name', name.replace(/\[\d+\]/, `[${itemCount}]`));
                    if (input.classList.contains('quantity-input')) input.value = '1';
                    if (input.classList.contains('price-input')) input.value = '0';
                    if (input.classList.contains('product-search')) input.value = '';
                    if (input.classList.contains('product-select')) input.value = '';
                });

                newItem.querySelector('.total-price').textContent = '0 تومان';
                newItem.querySelector('.stock-info').classList.add('hidden');
                newItem.querySelector('.sku-info').classList.add('hidden');
                newItem.querySelector('.product-name').classList.add('hidden');

                const productSearch = newItem.querySelector('.product-search');
                const productSelect = newItem.querySelector('.product-select');
                const productResults = newItem.querySelector('.product-results');
                initProductSearch(productSearch, productSelect, productResults);

                document.getElementById('orderItems').appendChild(newItem);
                itemCount++;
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
            function calculateItemTotal(item) {
                const qty = parseFloat(item.querySelector('.quantity-input').value) || 0;
                const price = parseFloat(item.querySelector('.price-input').value) || 0;
                const total = qty * price;
                item.querySelector('.total-price').textContent = `${formatNumber(total)} تومان`;
            }

            // محاسبات کلی
            function calculateTotals() {
                let subtotal = 0;
                document.querySelectorAll('.order-item').forEach(item => {
                    const qty = parseFloat(item.querySelector('.quantity-input').value) || 0;
                    const price = parseFloat(item.querySelector('.price-input').value) || 0;
                    subtotal += qty * price;
                });

                const shipping = parseFloat(document.getElementById('shipping_cost').value) || 0;
                const tax = parseFloat(document.getElementById('tax').value) || 0;
                const discount = parseFloat(document.getElementById('discount').value) || 0;

                const final = subtotal + shipping + tax - discount;

                document.getElementById('subtotal').textContent = `${formatNumber(subtotal)} تومان`;
                document.getElementById('subtotal-words').textContent = numberToWords(subtotal);
                document.getElementById('shipping-display').textContent = `${formatNumber(shipping)} تومان`;
                document.getElementById('base-total').textContent = `${formatNumber(subtotal + shipping)} تومان`;
                document.getElementById('tax-display').textContent = `${formatNumber(tax)} تومان`;
                document.getElementById('discount-display').textContent = `${formatNumber(discount)} تومان`;
                document.getElementById('final-price').textContent = `${formatNumber(final)} تومان`;
                document.getElementById('final-words').textContent = numberToWords(final);
            }

            // رویدادهای محاسبات
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('quantity-input') || e.target.classList.contains('price-input')) {
                    const item = e.target.closest('.order-item');
                    calculateItemTotal(item);
                    calculateTotals();
                }
            });

            ['shipping_cost', 'tax', 'discount'].forEach(id => {
                document.getElementById(id).addEventListener('input', calculateTotals);
            });

            // مقداردهی اولیه جستجوی محصول
            document.querySelectorAll('.order-item').forEach(item => {
                const productSearch = item.querySelector('.product-search');
                const productSelect = item.querySelector('.product-select');
                const productResults = item.querySelector('.product-results');
                initProductSearch(productSearch, productSelect, productResults);
            });

            // بررسی فرم قبل از ارسال
            document.getElementById('orderForm').addEventListener('submit', function(e) {
                const customerField = document.getElementById('customer_id');
                const warehouseField = document.getElementById('warehouse_id');
                let hasErrors = false;

                if (!customerField.value) {
                    e.preventDefault();
                    hasErrors = true;
                    customerError.classList.remove('hidden');
                    customerSearch.focus();
                    customerSearch.scrollIntoView({ behavior: 'smooth', block: 'center' });
                    return;
                }

                if (!warehouseField.value) {
                    e.preventDefault();
                    hasErrors = true;
                    alert('لطفاً انبار را انتخاب کنید.');
                    warehouseField.focus();
                    return;
                }

                const items = document.querySelectorAll('.order-item');
                if (items.length === 0) {
                    e.preventDefault();
                    hasErrors = true;
                    alert('حداقل یک محصول باید به سفارش اضافه شود.');
                    return;
                }

                let productErrors = [];
                document.querySelectorAll('.order-item').forEach((item, index) => {
                    const select = item.querySelector('.product-select');
                    if (!select.value) {
                        productErrors.push({ index: index + 1, element: item.querySelector('.product-search') });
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

                // بررسی اقساط
                const paymentMode = document.querySelector('input[name="payment_mode"]:checked').value;
                if (paymentMode === 'installment') {
                    const installments = document.querySelectorAll('.installment-item');
                    if (installments.length === 0) {
                        e.preventDefault();
                        hasErrors = true;
                        alert('برای پرداخت اقساطی حداقل یک قسط باید تعریف شود.');
                        return;
                    }
                }

                if (!hasErrors) {
                    const submitBtn = this.querySelector('button[type="submit"]');
                    submitBtn.innerHTML = `
                        <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                        </svg>
                        در حال ایجاد سفارش...
                    `;
                    submitBtn.disabled = true;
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
    </style>
@endsection

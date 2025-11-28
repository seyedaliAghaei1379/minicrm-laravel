@extends('layouts.sidebar')

@section('title', 'صدور کالا - ' . $warehouse->name)
@section('page-title', 'صدور کالا')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-red-500 to-red-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">صدور کالا از انبار</h1>
                            <p class="text-red-100 text-sm">انبار: {{ $warehouse->name }} - کد: {{ $warehouse->code }}</p>
                        </div>
                    </div>
                    <a href="{{ route('warehouses.show', $warehouse) }}"
                       class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('warehouses.issue', $warehouse) }}" method="POST" class="p-6 space-y-6" id="issue-form">
                @csrf

                <!-- Product Selection -->
                <div class="bg-gray-50 rounded-lg p-4">
                    <h3 class="font-semibold text-gray-800 mb-4">انتخاب محصول</h3>

                    <div class="space-y-4">
                        <div>
                            <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                                محصول *
                            </label>
                            <select id="product_id"
                                    name="product_id"
                                    class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                    required>
                                <option value="">انتخاب محصول</option>
                                @foreach($availableProducts as $product)
                                    @php
                                        // موجودی فعلی محصول در این انبار
                                        $inventory = $product->currentInventory->where('warehouse_id', $warehouse->id)->first();
                                        $currentQty = $inventory ? $inventory->physical_quantity : 0;
                                    @endphp
                                    <option value="{{ $product->id }}"
                                            data-available="{{ $currentQty }}"
                                            data-unit="{{ $product->unit }}"
                                            data-price="{{ $product->price }}"
                                            data-cost="{{ $product->average_cost }}"
                                            @if($currentQty == 0) class="text-red-500" @endif>
                                        {{ $product->name }} -
                                        @if($currentQty > 0)
                                            موجودی: {{ $currentQty }} {{ $product->unit }}
                                        @else
                                            <span class="text-red-500">موجودی: صفر</span>
                                        @endif
                                    </option>
                                @endforeach
                            </select>

                            @error('product_id')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- Product Info -->
                        <div id="product-info" class="hidden bg-white border border-gray-200 rounded-lg p-4">
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                                <div>
                                    <span class="text-gray-600">موجودی قابل صدور:</span>
                                    <span id="available-stock" class="font-medium text-gray-800 mr-2"></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">قیمت فروش:</span>
                                    <span id="product-price" class="font-medium text-gray-800 mr-2"></span>
                                </div>
                                <div>
                                    <span class="text-gray-600">میانگین قیمت تمام شده:</span>
                                    <span id="product-cost" class="font-medium text-gray-800 mr-2"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Quantity -->
                <div>
                    <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                        تعداد/مقدار *
                    </label>
                    <div class="relative">
                        <input type="number"
                               id="quantity"
                               name="quantity"
                               step="0.001"
                               min="0.001"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all pr-20"
                               placeholder="مقدار را وارد کنید"
                               required>
                        <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                            <span id="quantity-unit" class="text-sm text-gray-500">واحد</span>
                        </div>
                    </div>
                    <div class="mt-2 flex items-center gap-2 text-sm">
                        <span id="quantity-error" class="text-red-600 hidden">تعداد وارد شده بیشتر از موجودی است</span>
                        <span id="quantity-warning" class="text-orange-600 hidden">موجودی محصول کم است</span>
                    </div>
                    @error('quantity')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Batch Details (FIFO) -->
                <div id="batch-details" class="hidden bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="font-medium text-blue-800 mb-3">جزئیات بچ‌ها (FIFO)</h4>
                    <div class="space-y-2 text-sm" id="batch-list">
                        <!-- Batch items will be populated by JavaScript -->
                    </div>
                    <div class="mt-3 flex justify-between items-center text-sm">
                        <span class="text-blue-700">هزینه کل:</span>
                        <span id="total-cost" class="font-medium text-blue-800">0 تومان</span>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer -->
                    <div>
                        <label for="customer_id" class="block text-sm font-medium text-gray-700 mb-2">
                            مشتری (اختیاری)
                        </label>
                        <select id="customer_id"
                                name="customer_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">انتخاب مشتری</option>
                            @foreach(\App\Models\Customer::active()->get() as $customer)
                                <option value="{{ $customer->id }}">
                                    {{ $customer->name }} - {{ $customer->company_name ?: 'بدون شرکت' }}
                                </option>
                            @endforeach
                        </select>
                        @error('customer_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Order -->
                    <div>
                        <label for="order_id" class="block text-sm font-medium text-gray-700 mb-2">
                            شماره سفارش (اختیاری)
                        </label>
                        <input type="text"
                               id="order_id"
                               name="order_id"
                               value="{{ old('order_id') }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="شماره سفارش">
                        @error('order_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        توضیحات (اختیاری)
                    </label>
                    <textarea id="notes"
                              name="notes"
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                              placeholder="توضیحات مربوط به صدور کالا">{{ old('notes') }}</textarea>
                    @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Summary -->
                <div id="summary-section" class="hidden bg-green-50 border border-green-200 rounded-lg p-4">
                    <h4 class="font-medium text-green-800 mb-3">خلاصه عملیات</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="text-green-700">محصول:</span>
                            <span id="summary-product" class="font-medium text-green-800 mr-2"></span>
                        </div>
                        <div>
                            <span class="text-green-700">تعداد:</span>
                            <span id="summary-quantity" class="font-medium text-green-800 mr-2"></span>
                        </div>
                        <div>
                            <span class="text-green-700">هزینه کل:</span>
                            <span id="summary-total-cost" class="font-medium text-green-800 mr-2">0 تومان</span>
                        </div>
                        <div>
                            <span class="text-green-700">ارزش فروش:</span>
                            <span id="summary-total-price" class="font-medium text-green-800 mr-2">0 تومان</span>
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('warehouses.show', $warehouse) }}"
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </a>
                    <button type="submit"
                            id="submit-btn"
                            class="flex-1 bg-red-500 hover:bg-red-600 text-white font-medium py-3 px-6 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ثبت صدور کالا
                    </button>
                </div>
            </form>
        </div>

        <!-- Help Section -->
        <div class="mt-6 bg-blue-50 border border-blue-200 rounded-xl p-6">
            <div class="flex items-start gap-4">
                <div class="bg-blue-100 p-3 rounded-lg">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <div>
                    <h3 class="font-medium text-blue-800 mb-2">راهنمای صدور کالا</h3>
                    <ul class="text-sm text-blue-700 space-y-2">
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            فقط محصولاتی که در این انبار موجودی دارند نمایش داده می‌شوند
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            سیستم به صورت خودکار از بچ‌های قدیمی‌تر (FIFO) برای صدور استفاده می‌کند
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            پس از ثبت، موجودی انبار و ارزش موجودی به‌روزرسانی می‌شود
                        </li>
                        <li class="flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            در صورت اتصال به سفارش، وضعیت سفارش نیز به‌روزرسانی می‌شود
                        </li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // ========================================
            // 📦 المان‌های DOM
            // ========================================
            const productSelect = document.getElementById('product_id');
            const quantityInput = document.getElementById('quantity');
            const quantityUnit = document.getElementById('quantity-unit');
            const quantityError = document.getElementById('quantity-error');
            const quantityWarning = document.getElementById('quantity-warning');
            const productInfo = document.getElementById('product-info');
            const availableStock = document.getElementById('available-stock');
            const productPrice = document.getElementById('product-price');
            const productCost = document.getElementById('product-cost');
            const batchDetails = document.getElementById('batch-details');
            const batchList = document.getElementById('batch-list');
            const totalCost = document.getElementById('total-cost');
            const summarySection = document.getElementById('summary-section');
            const summaryProduct = document.getElementById('summary-product');
            const summaryQuantity = document.getElementById('summary-quantity');
            const summaryTotalCost = document.getElementById('summary-total-cost');
            const summaryTotalPrice = document.getElementById('summary-total-price');
            const submitBtn = document.getElementById('submit-btn');
            const issueForm = document.getElementById('issue-form');

            // ========================================
            // 💾 متغیرهای سراسری
            // ========================================
            let currentBatches = [];
            let currentProduct = null;
            let availableQuantity = 0;
            let unitPrice = 0;
            let averageCost = 0;

            // ========================================
            // 🔄 رویداد تغییر محصول
            // ========================================
            productSelect.addEventListener('change', async function() {
                const selectedOption = this.options[this.selectedIndex];

                if (!selectedOption.value) {
                    resetForm();
                    return;
                }

                // دریافت اطلاعات از data attributes
                currentProduct = selectedOption.value;
                const unit = selectedOption.getAttribute('data-unit');
                unitPrice = parseFloat(selectedOption.getAttribute('data-price')) || 0;

                // نمایش loading
                productInfo.classList.remove('hidden');
                availableStock.textContent = 'در حال بارگذاری...';
                productCost.textContent = 'در حال بارگذاری...';

                // دریافت بچ‌های واقعی از سرور
                await loadBatchDetails(currentProduct);

                // به‌روزرسانی UI
                quantityUnit.textContent = unit;
                availableStock.textContent = `${availableQuantity.toFixed(2)} ${unit}`;
                productPrice.textContent = new Intl.NumberFormat('fa-IR').format(unitPrice) + ' تومان';
                productCost.textContent = new Intl.NumberFormat('fa-IR').format(averageCost) + ' تومان';

                quantityInput.value = '';
                quantityInput.focus();

                // پاک‌سازی
                quantityError.classList.add('hidden');
                quantityWarning.classList.add('hidden');
                batchDetails.classList.add('hidden');
                summarySection.classList.add('hidden');
                submitBtn.disabled = true;
            });

            // ========================================
            // 📡 دریافت بچ‌ها از API
            // ========================================
            async function loadBatchDetails(productId) {
                try {
                    const warehouseId = {{ $warehouse->id }};
                    const url = `/api/products/${productId}/batches?warehouse_id=${warehouseId}`;

                    console.log('📡 درخواست API به آدرس:', url);

                    const response = await fetch(url, {
                        method: 'GET',
                        headers: {
                            'Accept': 'application/json',
                            'X-Requested-With': 'XMLHttpRequest',
                            'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                        },
                    });

                    console.log('📊 وضعیت پاسخ:', response.status);

                    if (!response.ok) {
                        throw new Error(`خطای سرور: ${response.status}`);
                    }

                    const result = await response.json();
                    console.log('📦 داده‌های دریافتی:', result);

                    if (!result.success) {
                        throw new Error(result.message || 'خطا در دریافت داده‌ها');
                    }

                    // ذخیره داده‌های واقعی
                    currentBatches = result.data.batches || [];
                    availableQuantity = parseFloat(result.data.total_stock) || 0;
                    averageCost = parseFloat(result.data.average_cost) || 0;

                    console.log('✅ بچ‌های دریافت شده:', currentBatches);
                    console.log('📊 موجودی کل:', availableQuantity);
                    console.log('💰 میانگین هزینه:', averageCost);

                } catch (error) {
                    console.error('❌ خطا در دریافت بچ‌ها:', error);

                    // نمایش خطا به کاربر
                    alert('خطا در دریافت اطلاعات موجودی. لطفاً دوباره تلاش کنید.\n' + error.message);

                    // مقادیر پیش‌فرض
                    currentBatches = [];
                    availableQuantity = 0;
                    averageCost = 0;
                }
            }

            // ========================================
            // 🔢 رویداد تغییر مقدار
            // ========================================
            quantityInput.addEventListener('input', function() {
                const quantity = parseFloat(this.value) || 0;

                if (quantity <= 0 || currentBatches.length === 0) {
                    batchDetails.classList.add('hidden');
                    summarySection.classList.add('hidden');
                    submitBtn.disabled = true;
                    quantityError.classList.add('hidden');
                    quantityWarning.classList.add('hidden');
                    return;
                }

                validateQuantity(quantity);

                if (quantity <= availableQuantity) {
                    calculateBatchUsage(quantity);
                    updateSummary(quantity);
                }
            });

            // ========================================
            // ✅ اعتبارسنجی مقدار
            // ========================================
            function validateQuantity(quantity) {
                if (quantity > availableQuantity) {
                    quantityError.classList.remove('hidden');
                    quantityWarning.classList.add('hidden');
                    submitBtn.disabled = true;
                    batchDetails.classList.add('hidden');
                    summarySection.classList.add('hidden');
                    return false;
                }

                quantityError.classList.add('hidden');

                // هشدار اگر بیشتر از 80% موجودی است
                if (quantity > availableQuantity * 0.8) {
                    quantityWarning.classList.remove('hidden');
                } else {
                    quantityWarning.classList.add('hidden');
                }

                submitBtn.disabled = false;
                return true;
            }

            // ========================================
            // 🧮 محاسبه استفاده از بچ‌ها (FIFO)
            // ========================================
            function calculateBatchUsage(requestedQty) {
                let remainingQty = requestedQty;
                let totalCostValue = 0;
                let batchHtml = '';

                // FIFO: از قدیمی‌ترین بچ شروع می‌کنیم
                for (const batch of currentBatches) {
                    if (remainingQty <= 0) break;

                    // مقداری که از این بچ برمی‌داریم
                    const qtyFromBatch = Math.min(remainingQty, batch.remaining_quantity);

                    // هزینه این مقدار
                    const costFromBatch = qtyFromBatch * batch.unit_cost;

                    // ساخت HTML
                    batchHtml += `
                        <div class="flex justify-between items-center py-2 border-b border-blue-100 last:border-0">
                            <div class="flex flex-col">
                                <span class="text-blue-700 font-medium">${batch.batch_number}</span>
                                <span class="text-xs text-blue-500">دریافت: ${batch.received_date}</span>
                            </div>
                            <div class="flex gap-6 items-center">
                                <span class="text-blue-600 text-sm">${qtyFromBatch.toFixed(2)} واحد</span>
                                <span class="text-blue-800 font-semibold">
                                    ${new Intl.NumberFormat('fa-IR').format(Math.round(costFromBatch))} تومان
                                </span>
                            </div>
                        </div>
                    `;

                    totalCostValue += costFromBatch;
                    remainingQty -= qtyFromBatch;
                }

                // نمایش نتایج
                if (batchHtml) {
                    batchList.innerHTML = batchHtml;
                    totalCost.textContent = new Intl.NumberFormat('fa-IR').format(Math.round(totalCostValue)) + ' تومان';
                    batchDetails.classList.remove('hidden');
                } else {
                    batchDetails.classList.add('hidden');
                }

                return totalCostValue;
            }

            // ========================================
            // 📋 به‌روزرسانی خلاصه
            // ========================================
            function updateSummary(quantity) {
                if (quantity <= 0) {
                    summarySection.classList.add('hidden');
                    return;
                }

                // محاسبه هزینه کل از بچ‌ها
                const calculatedCost = calculateBatchUsage(quantity);

                // محاسبه ارزش فروش
                const totalPrice = quantity * unitPrice;

                // نمایش اطلاعات
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                const productName = selectedOption.text.split(' - ')[0];

                summaryProduct.textContent = productName;
                summaryQuantity.textContent = `${quantity} ${quantityUnit.textContent}`;
                summaryTotalCost.textContent = new Intl.NumberFormat('fa-IR').format(Math.round(calculatedCost)) + ' تومان';
                summaryTotalPrice.textContent = new Intl.NumberFormat('fa-IR').format(Math.round(totalPrice)) + ' تومان';

                summarySection.classList.remove('hidden');
            }

            // ========================================
            // 🔄 ریست فرم
            // ========================================
            function resetForm() {
                currentBatches = [];
                currentProduct = null;
                availableQuantity = 0;
                averageCost = 0;

                productInfo.classList.add('hidden');
                batchDetails.classList.add('hidden');
                summarySection.classList.add('hidden');
                quantityError.classList.add('hidden');
                quantityWarning.classList.add('hidden');
                submitBtn.disabled = true;
                quantityUnit.textContent = 'واحد';
            }

            // ========================================
            // 📤 ارسال فرم
            // ========================================
            issueForm.addEventListener('submit', function(e) {
                const quantity = parseFloat(quantityInput.value) || 0;

                if (quantity > availableQuantity) {
                    e.preventDefault();
                    quantityError.classList.remove('hidden');
                    quantityInput.focus();
                    return;
                }

                // نمایش حالت loading
                submitBtn.disabled = true;
                submitBtn.innerHTML = `
                    <svg class="animate-spin -ml-1 mr-3 h-5 w-5 text-white" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    در حال ثبت...
                `;
            });
        });
    </script>

@endsection

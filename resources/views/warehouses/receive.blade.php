@extends('layouts.sidebar')

@section('title', 'دریافت کالا')
@section('page-title', 'دریافت کالا - ' . $warehouse->name)

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">دریافت کالا</h1>
                <p class="text-gray-600 mt-1">انبار: {{ $warehouse->name }} - کد: {{ $warehouse->code }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('warehouses.show', $warehouse) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- Receive Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">فرم دریافت کالا</h3>

            <form action="{{ route('warehouses.receive', $warehouse) }}" method="POST" id="receive-form">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Product Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">محصول *</label>
                        <select name="product_id" id="product-select"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            <option value="">انتخاب محصول</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}"
                                        data-unit="{{ $product->unit }}"
                                        data-sku="{{ $product->sku }}"
                                        data-current-stock="{{ $product->currentInventory->where('warehouse_id', $warehouse->id)->first()->physical_quantity ?? 0 }}">
                                    {{ $product->name }} ({{ $product->sku }})
                                </option>
                            @endforeach
                        </select>
                        <p class="text-xs text-gray-500 mt-1" id="product-sku"></p>
                    </div>

                    <!-- Supplier Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تامین‌کننده *</label>
                        <select name="supplier_id" id="supplier-select" required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">انتخاب تامین‌کننده</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}">{{ $supplier->name }} - {{ $supplier->code }}</option>
                            @endforeach
                        </select>
                        @if($suppliers->isEmpty())
                            <p class="text-xs text-red-500 mt-1">هیچ تامین‌کننده فعالی وجود ندارد. <a href="{{ route('suppliers.create') }}" class="text-blue-600 hover:text-blue-800">ایجاد تامین‌کننده جدید</a></p>
                        @endif
                    </div>

                    <!-- Batch Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شماره بچ</label>
                        <div class="flex gap-2">
                            <input type="text" name="batch_number" id="batch-number"
                                   class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   placeholder="شماره بچ (اختیاری)">
                            <button type="button" onclick="generateBatchNumber()"
                                    class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-3 py-2 rounded-lg transition-all text-sm">
                                تولید خودکار
                            </button>
                        </div>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تعداد *</label>
                        <input type="number" name="quantity" id="quantity" step="0.001" min="0.001"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="0.000" required>
                        <p class="text-xs text-gray-500 mt-1" id="quantity-unit"></p>
                    </div>

                    <!-- Unit Cost -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (تومان) *</label>
                        <input type="number" name="unit_cost" id="unit-cost" step="0.01" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="0" required>
                    </div>

                    <!-- Received Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تاریخ دریافت</label>
                        <input type="datetime-local" name="received_date" id="received-date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ now()->format('Y-m-d\TH:i') }}">
                    </div>

                    <!-- Expiry Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تاریخ انقضا (اختیاری)</label>
                        <input type="date" name="expiry_date" id="expiry-date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>

                    <!-- Purchase Order -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شماره سفارش خرید (اختیاری)</label>
                        <input type="text" name="purchase_order_id"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="شماره سفارش خرید">
                    </div>

                    <!-- Current Stock Info -->
                    <div class="md:col-span-2">
                        <div id="current-stock-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-medium text-blue-800" id="selected-product-name"></h4>
                                    <p class="text-sm text-blue-600">موجودی فعلی: <span id="current-stock">0</span> واحد</p>
                                    <p class="text-sm text-blue-600">موجودی پس از دریافت: <span id="future-stock">0</span> واحد</p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm text-blue-600">ارزش فعلی: <span id="current-value">0</span> تومان</p>
                                    <p class="text-sm text-blue-600">ارزش پس از دریافت: <span id="future-value">0</span> تومان</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Total Cost Display -->
                    <div class="md:col-span-2">
                        <div class="bg-gray-50 border border-gray-200 rounded-lg p-4">
                            <div class="flex items-center justify-between">
                                <span class="text-sm font-medium text-gray-700">هزینه کل این دریافت:</span>
                                <span class="text-lg font-bold text-green-600" id="total-cost">0 تومان</span>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="توضیحات مربوط به دریافت کالا..."></textarea>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-3 pt-6 border-t border-gray-200 mt-6">
                    <button type="button" onclick="clearForm()"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                        پاک کردن فرم
                    </button>
                    <button type="submit" id="submit-btn"
                            class="flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ثبت دریافت کالا
                    </button>
                </div>
            </form>
        </div>

        <!-- Quick Stats -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-4">
                <div class="flex items-center">
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-blue-600">دریافت‌های امروز</p>
                        <h3 class="text-xl font-bold text-blue-800">{{ $todayReceives }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-green-50 border border-green-200 rounded-xl p-4">
                <div class="flex items-center">
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-green-600">دریافت‌های این ماه</p>
                        <h3 class="text-xl font-bold text-green-800">{{ $monthReceives }}</h3>
                    </div>
                </div>
            </div>

            <div class="bg-purple-50 border border-purple-200 rounded-xl p-4">
                <div class="flex items-center">
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <div class="mr-4">
                        <p class="text-sm text-purple-600">کل بچ‌های فعال</p>
                        <h3 class="text-xl font-bold text-purple-800">{{ $activeBatches }}</h3>
                    </div>
                </div>
            </div>
        </div>

        <!-- Product Quick Selection -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">انتخاب سریع محصولات</h3>

            @if($products->count() > 0)
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-4">
                    @foreach($products as $product)
                        @php
                            $currentStock = $product->currentInventory->where('warehouse_id', $warehouse->id)->first()->physical_quantity ?? 0;
                            $categoryName = is_object($product->category) ? $product->category->name : ($product->category ?? 'بدون دسته‌بندی');
                        @endphp
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-green-300 transition-colors cursor-pointer group"
                             onclick="selectProductQuick({{ $product->id }})">
                            <div class="flex items-center justify-between mb-2">
                                <h4 class="font-medium text-gray-800 group-hover:text-green-600">{{ $product->name }}</h4>
                                <span class="text-xs bg-gray-100 text-gray-600 px-2 py-1 rounded-full">
                                {{ $product->sku }}
                            </span>
                            </div>
                            <div class="flex items-center justify-between text-sm text-gray-600">
                                <span>موجودی: {{ number_format($currentStock) }} {{ $product->unit }}</span>
                                <span class="text-green-600 font-medium">{{ number_format($product->average_cost ?? 0) }} تومان</span>
                            </div>
                            <div class="mt-2 text-xs text-gray-500">
                                {{ $categoryName }}
                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-8 text-gray-500">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                    </svg>
                    <p class="text-lg font-medium mb-2">هیچ محصولی یافت نشد</p>
                    <p class="text-sm">برای دریافت کالا ابتدا باید محصولات را ایجاد کنید.</p>
                    <a href="{{ route('products.create') }}"
                       class="inline-block mt-3 bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors">
                        ایجاد محصول جدید
                    </a>
                </div>
            @endif
        </div>

        <!-- Recent Receives -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">آخرین دریافت‌ها</h3>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاریخ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تعداد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">هزینه واحد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">بچ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">وضعیت</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($recentReceives as $receive)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-600">
                                <div>{{ jdate($receive->received_date)->format('Y/m/d') }}</div>
                                <div class="text-xs text-gray-400">{{ jdate($receive->received_date)->format('H:i') }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 bg-green-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                        </svg>
                                    </div>
                                    <div class="mr-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $receive->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $receive->product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ number_format($receive->initial_quantity) }} {{ $receive->product->unit }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ number_format($receive->unit_cost) }} تومان
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full">
                                    {{ $receive->batch_number }}
                                </span>
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    فعال
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                هیچ دریافت‌ای ثبت نشده است.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            @if($recentReceives->count() > 0)
                <div class="mt-4 text-center">
                    <a href="{{ route('warehouses.transactions', $warehouse) }}?type=receive"
                       class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center justify-center gap-1">
                        مشاهده همه دریافت‌ها
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            @endif
        </div>
    </div>

    <!-- Loading Spinner -->
    <div id="loading-spinner" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl p-6 flex items-center gap-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-green-600"></div>
            <span class="text-gray-700">در حال ثبت دریافت...</span>
        </div>
    </div>

    <script>
        // Global variables
        let currentProductId = null;
        let currentProductData = null;

        document.addEventListener('DOMContentLoaded', function() {
            initializeEventListeners();
            setDefaultDates();
        });

        function initializeEventListeners() {
            // Product selection
            document.getElementById('product-select').addEventListener('change', function() {
                updateProductInfo();
            });

            // Quantity and unit cost changes
            document.getElementById('quantity').addEventListener('input', function() {
                calculateTotalCost();
                updateStockInfo();
            });

            document.getElementById('unit-cost').addEventListener('input', function() {
                calculateTotalCost();
                updateStockInfo();
            });

            // Form submission
            document.getElementById('receive-form').addEventListener('submit', function(e) {
                e.preventDefault();
                submitForm();
            });

            // Batch number generation on focus out if empty
            document.getElementById('batch-number').addEventListener('blur', function() {
                if (!this.value.trim()) {
                    generateBatchNumber();
                }
            });
        }

        function setDefaultDates() {
            // Set expiry date to 1 year from now as default
            const oneYearLater = new Date();
            oneYearLater.setFullYear(oneYearLater.getFullYear() + 1);
            document.getElementById('expiry-date').value = oneYearLater.toISOString().split('T')[0];
        }

        function selectProductQuick(productId) {
            document.getElementById('product-select').value = productId;
            updateProductInfo();

            // Scroll to form
            document.getElementById('receive-form').scrollIntoView({
                behavior: 'smooth',
                block: 'start'
            });
        }

        function updateProductInfo() {
            const select = document.getElementById('product-select');
            const selectedOption = select.options[select.selectedIndex];

            if (selectedOption.value) {
                currentProductId = selectedOption.value;
                currentProductData = {
                    name: selectedOption.text.split(' (')[0],
                    unit: selectedOption.getAttribute('data-unit'),
                    sku: selectedOption.getAttribute('data-sku'),
                    currentStock: parseFloat(selectedOption.getAttribute('data-current-stock')) || 0
                };

                // Update UI
                document.getElementById('product-sku').textContent = `کد: ${currentProductData.sku}`;
                document.getElementById('quantity-unit').textContent = `واحد: ${currentProductData.unit}`;

                // Show stock info
                showStockInfo();
                updateStockInfo();

                // Generate batch number if empty
                if (!document.getElementById('batch-number').value.trim()) {
                    generateBatchNumber();
                }
            } else {
                clearProductInfo();
            }
        }

        function showStockInfo() {
            const infoDiv = document.getElementById('current-stock-info');
            const productName = document.getElementById('selected-product-name');

            productName.textContent = currentProductData.name;
            infoDiv.classList.remove('hidden');
        }

        function updateStockInfo() {
            if (!currentProductData) return;

            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const unitCost = parseFloat(document.getElementById('unit-cost').value) || 0;
            const currentStock = currentProductData.currentStock;
            const futureStock = currentStock + quantity;

            // Update stock numbers
            document.getElementById('current-stock').textContent = currentStock.toLocaleString();
            document.getElementById('future-stock').textContent = futureStock.toLocaleString();

            // Calculate values (simplified - you might want to use actual average cost)
            const currentValue = currentStock * (currentProductData.averageCost || unitCost);
            const futureValue = futureStock * ((currentValue + (quantity * unitCost)) / futureStock);

            document.getElementById('current-value').textContent = Math.round(currentValue).toLocaleString();
            document.getElementById('future-value').textContent = Math.round(futureValue).toLocaleString();
        }

        function calculateTotalCost() {
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const unitCost = parseFloat(document.getElementById('unit-cost').value) || 0;
            const totalCost = quantity * unitCost;

            document.getElementById('total-cost').textContent = totalCost.toLocaleString() + ' تومان';

            // Enable/disable submit button
            const submitBtn = document.getElementById('submit-btn');
            const supplierSelected = document.getElementById('supplier-select').value;
            submitBtn.disabled = !(quantity > 0 && unitCost > 0 && currentProductId && supplierSelected);
        }

        function generateBatchNumber() {
            const productSelect = document.getElementById('product-select');
            const selectedProduct = productSelect.options[productSelect.selectedIndex];

            let productCode = 'GEN';
            if (selectedProduct.value) {
                productCode = selectedProduct.getAttribute('data-sku') || 'PROD';
            }

            const timestamp = Date.now().toString().slice(-6);
            const random = Math.random().toString(36).substring(2, 5).toUpperCase();

            const batchNumber = `BATCH-${productCode}-${timestamp}${random}`;
            document.getElementById('batch-number').value = batchNumber;
        }

        function clearProductInfo() {
            currentProductId = null;
            currentProductData = null;

            document.getElementById('current-stock-info').classList.add('hidden');
            document.getElementById('product-sku').textContent = '';
            document.getElementById('quantity-unit').textContent = '';
            document.getElementById('total-cost').textContent = '0 تومان';
            document.getElementById('submit-btn').disabled = true;
        }

        function clearForm() {
            document.getElementById('receive-form').reset();
            clearProductInfo();
            setDefaultDates();
            generateBatchNumber();
        }

        async function submitForm() {
            const form = document.getElementById('receive-form');
            const formData = new FormData(form);

            // Validation
            const quantity = parseFloat(formData.get('quantity'));
            const unitCost = parseFloat(formData.get('unit_cost'));
            const supplierId = formData.get('supplier_id');

            if (quantity <= 0) {
                alert('لطفاً تعداد معتبر وارد کنید.');
                return;
            }

            if (unitCost <= 0) {
                alert('لطفاً قیمت واحد معتبر وارد کنید.');
                return;
            }

            if (!currentProductId) {
                alert('لطفاً محصول را انتخاب کنید.');
                return;
            }

            if (!supplierId) {
                alert('لطفاً تامین‌کننده را انتخاب کنید.');
                return;
            }

            // Show loading
            showLoading();

            try {
                const response = await fetch(form.action, {
                    method: 'POST',
                    body: formData,
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    }
                });

                const result = await response.json();

                if (response.ok) {
                    showSuccess('دریافت کالا با موفقیت ثبت شد.');
                    setTimeout(() => {
                        window.location.href = "{{ route('warehouses.show', $warehouse) }}";
                    }, 1500);
                } else {
                    throw new Error(result.message || 'خطا در ثبت دریافت');
                }

            } catch (error) {
                showError(error.message);
            } finally {
                hideLoading();
            }
        }

        function showLoading() {
            document.getElementById('loading-spinner').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loading-spinner').classList.add('hidden');
        }

        function showSuccess(message) {
            // Simple success notification
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 left-4 z-50 bg-green-500 text-white px-6 py-3 rounded-lg shadow-lg';
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 3000);
        }

        function showError(message) {
            // Simple error notification
            const notification = document.createElement('div');
            notification.className = 'fixed top-4 left-4 z-50 bg-red-500 text-white px-6 py-3 rounded-lg shadow-lg';
            notification.textContent = message;
            document.body.appendChild(notification);

            setTimeout(() => {
                notification.remove();
            }, 5000);
        }

        // Keyboard shortcuts
        document.addEventListener('keydown', function(e) {
            // Ctrl + Enter to submit form
            if (e.ctrlKey && e.key === 'Enter') {
                e.preventDefault();
                document.getElementById('receive-form').dispatchEvent(new Event('submit'));
            }

            // Escape to clear form
            if (e.key === 'Escape') {
                e.preventDefault();
                clearForm();
            }
        });
    </script>

    <style>
        /* Custom styles for better UX */
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }

        input[type="number"] {
            -moz-appearance: textfield;
        }

        .cursor-pointer {
            cursor: pointer;
        }

        .transition-colors {
            transition: all 0.2s ease-in-out;
        }
    </style>
@endsection

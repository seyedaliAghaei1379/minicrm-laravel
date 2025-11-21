@extends('layouts.sidebar')

@section('title', 'انتقال کالا')
@section('page-title', 'انتقال کالا - ' . $warehouse->name)

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">انتقال کالا</h1>
                <p class="text-gray-600 mt-1">انبار مبدا: {{ $warehouse->name }} - کد: {{ $warehouse->code }}</p>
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

        <!-- Transfer Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6">فرم انتقال کالا</h3>

            <form action="{{ route('warehouses.transfer', $warehouse) }}" method="POST" id="transfer-form">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Product Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">محصول *</label>
                        <select name="product_id" id="product-select"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            <option value="">انتخاب محصول</option>
                            @foreach($availableProducts as $product)
                                <option value="{{ $product->id }}"
                                        data-quantity="{{ $product->currentInventory->first()->physical_quantity ?? 0 }}"
                                        data-unit="{{ $product->unit }}">
                                    {{ $product->name }} (موجودی: {{ number_format($product->currentInventory->first()->physical_quantity ?? 0) }} {{ $product->unit }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Destination Warehouse -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">انبار مقصد *</label>
                        <select name="to_warehouse_id" id="to-warehouse"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent" required>
                            <option value="">انتخاب انبار مقصد</option>
                            @foreach($otherWarehouses as $otherWarehouse)
                                <option value="{{ $otherWarehouse->id }}">{{ $otherWarehouse->name }} ({{ $otherWarehouse->code }})</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Quantity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تعداد *</label>
                        <input type="number" name="quantity" id="quantity" step="0.001" min="0.001"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="0.000" required>
                        <p class="text-xs text-gray-500 mt-1" id="available-quantity">موجودی قابل انتقال: 0 واحد</p>
                    </div>

                    <!-- Current Stock in Destination -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">موجودی در مقصد</label>
                        <div id="destination-stock" class="bg-gray-50 border border-gray-200 rounded-lg p-3 text-sm text-gray-600">
                            انبار مقصد را انتخاب کنید
                        </div>
                    </div>

                    <!-- Selected Product Info -->
                    <div class="md:col-span-2">
                        <div id="selected-product-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
                            <div class="flex items-center justify-between">
                                <div>
                                    <h4 class="font-medium text-blue-800" id="selected-product-name"></h4>
                                    <p class="text-sm text-blue-600">انبار مبدا: <span id="source-stock">0</span> واحد</p>
                                    <p class="text-sm text-blue-600">انبار مقصد: <span id="destination-current-stock">0</span> واحد</p>
                                </div>
                                <button type="button" onclick="clearSelection()" class="text-blue-600 hover:text-blue-800">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                        <textarea name="notes" rows="3"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                  placeholder="توضیحات مربوط به انتقال کالا..."></textarea>
                    </div>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-3 pt-6 border-t border-gray-200 mt-6">
                    <button type="button" onclick="clearForm()"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                        پاک کردن فرم
                    </button>
                    <button type="submit"
                            class="flex-1 bg-purple-500 hover:bg-purple-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                        ثبت انتقال کالا
                    </button>
                </div>
            </form>
        </div>

        <!-- Transfer Information -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Source Warehouse Info -->
            <div class="bg-blue-50 border border-blue-200 rounded-xl p-6">
                <div class="flex items-center gap-3 mb-4">
                    <div class="bg-blue-100 p-2 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-blue-800">انبار مبدا</h3>
                </div>
                <div class="space-y-2">
                    <p class="text-sm text-blue-700"><strong>نام:</strong> {{ $warehouse->name }}</p>
                    <p class="text-sm text-blue-700"><strong>کد:</strong> {{ $warehouse->code }}</p>
                    <p class="text-sm text-blue-700"><strong>آدرس:</strong> {{ $warehouse->address ?? 'ثبت نشده' }}</p>
                    <p class="text-sm text-blue-700"><strong>تعداد محصولات:</strong> {{ $warehouse->current_inventory_count }} قلم</p>
                </div>
            </div>

            <!-- Available Products -->
            <div class="bg-white border border-gray-200 rounded-xl p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">محصولات قابل انتقال</h3>

                @if($availableProducts->count() > 0)
                    <div class="space-y-3 max-h-60 overflow-y-auto">
                        @foreach($availableProducts as $product)
                            <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-blue-300 transition-colors cursor-pointer"
                                 onclick="selectProduct({{ $product->id }}, '{{ $product->name }}', {{ $product->currentInventory->first()->physical_quantity ?? 0 }})">
                                <div>
                                    <h4 class="font-medium text-gray-800 text-sm">{{ $product->name }}</h4>
                                    <p class="text-xs text-gray-600">{{ $product->sku }}</p>
                                </div>
                                <span class="text-xs bg-green-100 text-green-800 px-2 py-1 rounded-full">
                                {{ number_format($product->currentInventory->first()->physical_quantity ?? 0) }} {{ $product->unit }}
                            </span>
                            </div>
                        @endforeach
                    </div>
                @else
                    <div class="text-center py-4 text-gray-500">
                        <svg class="w-8 h-8 mx-auto text-gray-300 mb-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        </svg>
                        <p class="text-sm">هیچ محصولی با موجودی کافی وجود ندارد.</p>
                    </div>
                @endif
            </div>
        </div>

        <!-- Recent Transfers -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">آخرین انتقال‌ها</h3>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاریخ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تعداد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">مبدا → مقصد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">وضعیت</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($warehouse->transactions()->where('transaction_type', 'transfer')->latest()->take(5)->get() as $transaction)
                        <tr class="hover:bg-gray-50">
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ jdate($transaction->transaction_date)->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                {{ $transaction->product->name }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ number_format($transaction->quantity) }} {{ $transaction->product->unit }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $transaction->warehouse->name }} → {{ $transaction->relatedWarehouse->name }}
                            </td>
                            <td class="px-4 py-3">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-green-100 text-green-800">
                                    تکمیل شده
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                هیچ انتقالی ثبت نشده است.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        let currentProductId = null;
        let currentProductStock = 0;

        function selectProduct(productId, productName, availableQuantity) {
            currentProductId = productId;
            currentProductStock = availableQuantity;

            document.getElementById('product-select').value = productId;
            updateSelectedProductInfo(productName, availableQuantity);
            updateDestinationStock();
        }

        function updateSelectedProductInfo(productName, availableQuantity) {
            const infoDiv = document.getElementById('selected-product-info');
            const nameSpan = document.getElementById('selected-product-name');
            const sourceSpan = document.getElementById('source-stock');

            nameSpan.textContent = productName;
            sourceSpan.textContent = availableQuantity.toLocaleString();
            infoDiv.classList.remove('hidden');

            // Update quantity input
            document.getElementById('quantity').max = availableQuantity;
            document.getElementById('available-quantity').textContent =
                `موجودی قابل انتقال: ${availableQuantity.toLocaleString()} واحد`;
        }

        async function updateDestinationStock() {
            const destinationWarehouseId = document.getElementById('to-warehouse').value;

            if (!currentProductId || !destinationWarehouseId) {
                document.getElementById('destination-stock').textContent = 'انبار مقصد را انتخاب کنید';
                document.getElementById('destination-current-stock').textContent = '0';
                return;
            }

            try {
                const response = await fetch(`/api/warehouses/${destinationWarehouseId}/products/${currentProductId}/stock`);
                const data = await response.json();

                const stock = data.stock || 0;
                document.getElementById('destination-stock').textContent =
                    `${stock.toLocaleString()} واحد`;
                document.getElementById('destination-current-stock').textContent = stock.toLocaleString();
            } catch (error) {
                document.getElementById('destination-stock').textContent = 'خطا در دریافت اطلاعات';
                document.getElementById('destination-current-stock').textContent = '0';
            }
        }

        function clearSelection() {
            currentProductId = null;
            currentProductStock = 0;
            document.getElementById('product-select').value = '';
            document.getElementById('selected-product-info').classList.add('hidden');
            document.getElementById('quantity').value = '';
            document.getElementById('available-quantity').textContent = 'موجودی قابل انتقال: 0 واحد';
            document.getElementById('destination-stock').textContent = 'انبار مقصد را انتخاب کنید';
        }

        function clearForm() {
            clearSelection();
            document.getElementById('transfer-form').reset();
        }

        // Event listeners
        document.getElementById('product-select').addEventListener('change', function() {
            const selectedOption = this.options[this.selectedIndex];
            if (selectedOption.value) {
                const quantity = parseFloat(selectedOption.getAttribute('data-quantity'));
                selectProduct(selectedOption.value, selectedOption.text, quantity);
            } else {
                clearSelection();
            }
        });

        document.getElementById('to-warehouse').addEventListener('change', updateDestinationStock);

        // Quantity validation
        document.getElementById('quantity').addEventListener('input', function() {
            if (currentProductStock && parseFloat(this.value) > currentProductStock) {
                this.setCustomValidity(`تعداد نمی‌تواند بیشتر از ${currentProductStock} باشد`);
            } else {
                this.setCustomValidity('');
            }
        });
    </script>
@endsection

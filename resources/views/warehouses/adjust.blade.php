@extends('layouts.sidebar')

@section('title', 'تعدیل موجودی انبار')
@section('page-title', 'تعدیل موجودی انبار')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">تعدیل موجودی انبار</h1>
                <p class="text-gray-600 mt-1">انبار: {{ $warehouse->name }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('warehouses.show', $warehouse) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به انبار
                </a>
            </div>
        </div>

        <!-- Adjustment Form -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form action="{{ route('warehouses.adjust', $warehouse) }}" method="POST">
                @csrf

                <!-- Product Selection -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">انتخاب محصول</label>
                    <select name="product_id" id="product-select"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                            required>
                        <option value="">-- انتخاب محصول --</option>
                        @foreach($inventories as $inventory)
                            <option value="{{ $inventory->product_id }}"
                                    data-current-quantity="{{ $inventory->physical_quantity }}"
                                {{ $selectedInventory && $selectedInventory->product_id == $inventory->product_id ? 'selected' : '' }}>
                                {{ $inventory->product->name }} - {{ $inventory->product->sku }}
                                (موجودی فعلی: {{ number_format($inventory->physical_quantity) }} {{ $inventory->product->unit }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Current Inventory Info -->
                <div id="current-inventory-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 mb-6 hidden">
                    <div class="flex items-center gap-3">
                        <svg class="w-5 h-5 text-blue-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div>
                            <p class="text-sm font-medium text-blue-800">موجودی فعلی</p>
                            <p class="text-sm text-blue-700 mt-1">
                                <span id="current-quantity">0</span>
                                <span id="product-unit"></span>
                            </p>
                        </div>
                    </div>
                </div>

                <!-- Adjustment Details -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
                    <!-- New Quantity -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">موجودی جدید</label>
                        <input type="number" name="new_quantity" id="new-quantity" step="0.001" min="0"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="0.00" required>
                    </div>

                    <!-- Difference -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">تغییرات</label>
                        <div id="quantity-difference" class="px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm">
                            <span class="text-gray-500">پس از وارد کردن مقدار جدید محاسبه می‌شود</span>
                        </div>
                    </div>
                </div>

                <!-- Reason -->
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-2">دلیل تعدیل</label>
                    <textarea name="notes" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                              placeholder="علت تغییر موجودی را شرح دهید..." required></textarea>
                </div>

                <!-- Submit Button -->
                <div class="flex gap-3 pt-4 border-t border-gray-200">
                    <button type="button" onclick="history.back()"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </button>
                    <button type="submit"
                            class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-4 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ثبت تعدیل
                    </button>
                </div>
            </form>
        </div>

        <!-- Recent Adjustments -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">آخرین تعدیل‌ها</h3>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی قبلی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی جدید</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">کاربر</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($warehouse->transactions()->where('type', 'adjustment')->latest()->limit(5)->get() as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4">
                                <div class="text-sm font-medium text-gray-900">{{ $transaction->product->name }}</div>
                                <div class="text-xs text-gray-500">{{ $transaction->product->sku }}</div>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                {{ number_format($transaction->quantity + $transaction->new_quantity) }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                {{ number_format($transaction->new_quantity) }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                {{ jdate($transaction->created_at)->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-500">
                                {{ $transaction->user->name ?? 'سیستم' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-gray-500">
                                هیچ تعدیلی ثبت نشده است
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const productSelect = document.getElementById('product-select');
            const currentQuantitySpan = document.getElementById('current-quantity');
            const productUnitSpan = document.getElementById('product-unit');
            const newQuantityInput = document.getElementById('new-quantity');
            const quantityDifferenceDiv = document.getElementById('quantity-difference');
            const currentInventoryInfo = document.getElementById('current-inventory-info');

            function updateCurrentInventory() {
                const selectedOption = productSelect.options[productSelect.selectedIndex];
                const currentQuantity = selectedOption.getAttribute('data-current-quantity');

                if (currentQuantity) {
                    currentQuantitySpan.textContent = Number(currentQuantity).toLocaleString();
                    productUnitSpan.textContent = 'واحد';
                    currentInventoryInfo.classList.remove('hidden');
                    newQuantityInput.value = currentQuantity;
                    calculateDifference();
                } else {
                    currentInventoryInfo.classList.add('hidden');
                    quantityDifferenceDiv.innerHTML = '<span class="text-gray-500">پس از وارد کردن مقدار جدید محاسبه می‌شود</span>';
                }
            }

            function calculateDifference() {
                const currentQuantity = parseFloat(productSelect.options[productSelect.selectedIndex]?.getAttribute('data-current-quantity') || 0);
                const newQuantity = parseFloat(newQuantityInput.value) || 0;
                const difference = newQuantity - currentQuantity;

                if (newQuantityInput.value === '') {
                    quantityDifferenceDiv.innerHTML = '<span class="text-gray-500">پس از وارد کردن مقدار جدید محاسبه می‌شود</span>';
                    return;
                }

                let className = 'text-gray-600';
                let icon = '';

                if (difference > 0) {
                    className = 'text-green-600';
                    icon = '<svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path></svg>';
                } else if (difference < 0) {
                    className = 'text-red-600';
                    icon = '<svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path></svg>';
                }

                quantityDifferenceDiv.innerHTML = `
            <span class="${className} font-medium">
                ${difference > 0 ? '+' : ''}${difference.toLocaleString()} واحد
                ${icon}
            </span>
        `;
            }

            productSelect.addEventListener('change', updateCurrentInventory);
            newQuantityInput.addEventListener('input', calculateDifference);

            // Initialize if product is pre-selected
            if (productSelect.value) {
                updateCurrentInventory();
            }
        });
    </script>
@endsection

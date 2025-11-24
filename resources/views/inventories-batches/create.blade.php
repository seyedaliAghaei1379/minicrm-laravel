<!-- create.blade.php -->
@extends('layouts.sidebar')

@section('title', 'ایجاد بچ جدید')
@section('page-title', 'ایجاد بچ جدید')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ایجاد بچ جدید</h1>
                <p class="text-gray-600 mt-1">افزودن دسته جدید از محصول به انبار</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('inventories-batches.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    انصراف
                </a>
            </div>
        </div>

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <form action="{{ route('inventories-batches.store') }}" method="POST">
                @csrf

                <div class="p-6 space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات پایه</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Product -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    محصول *
                                    <span class="text-red-500">*</span>
                                </label>
                                <select name="product_id" required
                                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">انتخاب محصول</option>
                                    @foreach($products as $product)
                                        <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                            {{ $product->name }} - {{ $product->sku }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('product_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Warehouse -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    انبار *
                                    <span class="text-red-500">*</span>
                                </label>
                                <select name="warehouse_id" required
                                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">انتخاب انبار</option>
                                    @foreach($warehouses as $warehouse)
                                        <option value="{{ $warehouse->id }}" {{ old('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                            {{ $warehouse->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('warehouse_id')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Supplier -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">تامین کننده</label>
                                <select name="supplier_id"
                                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">انتخاب تامین کننده</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ old('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Batch Number -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    شماره بچ *
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="text" name="batch_number" value="{{ $suggestedBatchNumber }}" required
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="شماره بچ">
                                @error('batch_number')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Quantity & Pricing -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">مقدار و قیمت‌گذاری</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Initial Quantity -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    مقدار اولیه *
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="initial_quantity" step="0.001" min="0.001" required
                                       value="{{ old('initial_quantity') }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="0.000">
                                @error('initial_quantity')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Unit Cost -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    قیمت واحد *
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="number" name="unit_cost" step="0.01" min="0" required
                                       value="{{ old('unit_cost') }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="0">
                                @error('unit_cost')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Total Cost (Auto-calculated) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">هزینه کل</label>
                                <input type="text" id="total-cost" readonly
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500"
                                       value="0">
                            </div>
                        </div>
                    </div>

                    <!-- Dates -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">تاریخ‌ها</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Received Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    تاریخ دریافت *
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="date" name="received_date" required
                                       value="{{ old('received_date', date('Y-m-d')) }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                @error('received_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Expiry Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">تاریخ انقضا</label>
                                <input type="date" name="expiry_date"
                                       value="{{ old('expiry_date') }}"
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                @error('expiry_date')
                                <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Notes -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">یادداشت‌ها</label>
                        <textarea name="notes" rows="4"
                                  class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                  placeholder="یادداشت‌های مربوط به این بچ...">{{ old('notes') }}</textarea>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex gap-3">
                    <button type="button" onclick="window.history.back()"
                            class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </button>
                    <button type="submit"
                            class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ایجاد بچ
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const quantityInput = document.querySelector('input[name="initial_quantity"]');
            const unitCostInput = document.querySelector('input[name="unit_cost"]');
            const totalCostInput = document.getElementById('total-cost');

            function calculateTotalCost() {
                const quantity = parseFloat(quantityInput.value) || 0;
                const unitCost = parseFloat(unitCostInput.value) || 0;
                const totalCost = quantity * unitCost;
                totalCostInput.value = totalCost.toLocaleString('fa-IR') + ' تومان';
            }

            quantityInput.addEventListener('input', calculateTotalCost);
            unitCostInput.addEventListener('input', calculateTotalCost);

            // Initial calculation
            calculateTotalCost();
        });
    </script>
@endsection

<!-- edit.blade.php -->
@extends('layouts.sidebar')

@section('title', 'ویرایش بچ - ' . $batch->batch_number)
@section('page-title', 'ویرایش بچ')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ویرایش بچ</h1>
                <p class="text-gray-600 mt-1">شماره بچ: {{ $batch->batch_number }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('inventories-batches.show', $batch->id) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    مشاهده
                </a>
                <a href="{{ route('inventories-batches.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    انصراف
                </a>
            </div>
        </div>

        <!-- Batch Status Alert -->
        @if(!$isFullyEditable)
            <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-4">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div>
                        <p class="text-yellow-800 font-medium">محدودیت ویرایش</p>
                        <p class="text-yellow-700 text-sm mt-1">
                            از این بچ مقداری مصرف شده است. فقط فیلدهای تامین کننده، تاریخ انقضا و یادداشت‌ها قابل ویرایش هستند.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Form -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <form action="{{ route('inventories-batches.update', $batch->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات پایه</h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Product (Readonly) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">محصول</label>
                                <input type="text" value="{{ $batch->product->name }} - {{ $batch->product->sku }}" readonly
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                            </div>

                            <!-- Warehouse (Readonly) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">انبار</label>
                                <input type="text" value="{{ $batch->warehouse->name }}" readonly
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                            </div>

                            <!-- Supplier -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">تامین کننده</label>
                                <select name="supplier_id"
                                        class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">بدون تامین کننده</option>
                                    @foreach($suppliers as $supplier)
                                        <option value="{{ $supplier->id }}" {{ $batch->supplier_id == $supplier->id ? 'selected' : '' }}>
                                            {{ $supplier->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>

                            <!-- Batch Number (Readonly) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">شماره بچ</label>
                                <input type="text" value="{{ $batch->batch_number }}" readonly
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                            </div>
                        </div>
                    </div>

                    <!-- Quantity & Pricing -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">مقدار و قیمت‌گذاری</h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <!-- Initial Quantity (Readonly) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">مقدار اولیه</label>
                                <input type="text" value="{{ $batch->initial_quantity }}" readonly
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                            </div>

                            <!-- Remaining Quantity (Readonly) -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">موجودی باقیمانده</label>
                                <input type="text" value="{{ $batch->remaining_quantity }}" readonly
                                       class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                            </div>

                            <!-- Unit Cost -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    قیمت واحد
                                    @if($isFullyEditable)
                                        <span class="text-red-500">*</span>
                                    @endif
                                </label>
                                @if($isFullyEditable)
                                    <input type="number" name="unit_cost" step="0.01" min="0" required
                                           value="{{ old('unit_cost', $batch->unit_cost) }}"
                                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    @error('unit_cost')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                @else
                                    <input type="text" value="{{ $batch->unit_cost }}" readonly
                                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                                @endif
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
                                    تاریخ دریافت
                                    @if($isFullyEditable)
                                        <span class="text-red-500">*</span>
                                    @endif
                                </label>
                                @if($isFullyEditable)
                                    <input type="date" name="received_date" required
                                           value="{{ old('received_date', $batch->received_date->format('Y-m-d')) }}"
                                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    @error('received_date')
                                    <p class="text-red-500 text-sm mt-1">{{ $message }}</p>
                                    @enderror
                                @else
                                    <input type="text" value="{{ $batch->received_date->format('Y-m-d') }}" readonly
                                           class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-500">
                                @endif
                            </div>

                            <!-- Expiry Date -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">تاریخ انقضا</label>
                                <input type="date" name="expiry_date"
                                       value="{{ old('expiry_date', $batch->expiry_date ? $batch->expiry_date->format('Y-m-d') : '') }}"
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
                                  placeholder="یادداشت‌های مربوط به این بچ...">{{ old('notes', $batch->notes) }}</textarea>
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
                        به‌روزرسانی بچ
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

@extends('layouts.sidebar')
@section('title', 'ویرایش موجودی: ' . $inventory->product->name)
@section('page-title', 'ویرایش موجودی: ' . $inventory->product->name)
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                ویرایش موجودی: {{ $inventory->product->name }}
            </h2>
            <a href="{{ route('inventories.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- کارت اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8 space-y-6">
                <!-- اطلاعات محصول -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-5 rounded-xl shadow-md">
                    <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-4 pb-3 border-b border-blue-200 dark:border-blue-700 flex items-center gap-2">
                        اطلاعات محصول
                    </h3>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-4 text-sm">
                        <div>
                            <span class="text-gray-600 dark:text-gray-400">نام:</span>
                            <span class="font-bold text-gray-900 dark:text-white block mt-1">{{ $inventory->product->name }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 dark:text-gray-400">SKU:</span>
                            <span class="font-mono text-gray-900 dark:text-white block mt-1">{{ $inventory->product->sku }}</span>
                        </div>
                        <div>
                            <span class="text-gray-600 dark:text-gray-400">قیمت فروش:</span>
                            <span class="font-bold text-green-600 block mt-1">{{ number_format($inventory->product->price) }} تومان</span>
                        </div>
                        <div>
                            <span class="text-gray-600 dark:text-gray-400">تامین‌کننده:</span>
                            <span class="font-medium text-gray-900 dark:text-white block mt-1">{{ $inventory->product->supplier->name ?? '—' }}</span>
                        </div>
                    </div>
                </div>

                <!-- فرم ویرایش -->
                <form action="{{ route('inventories.update', $inventory->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- موجودی -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                موجودی فعلی <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('quantity') border-red-500 @enderror"
                                   id="quantity" name="quantity" value="{{ old('quantity', $inventory->quantity) }}"
                                   min="0" required>
                            @error('quantity')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- حداقل موجودی -->
                        <div>
                            <label for="min_stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                حداقل موجودی هشدار <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('min_stock') border-red-500 @enderror"
                                   id="min_stock" name="min_stock" value="{{ old('min_stock', $inventory->min_stock) }}"
                                   min="0" required>
                            @error('min_stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- حداکثر موجودی -->
                        <div>
                            <label for="max_stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                حداکثر موجودی <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('max_stock') border-red-500 @enderror"
                                   id="max_stock" name="max_stock" value="{{ old('max_stock', $inventory->max_stock) }}"
                                   min="1" required>
                            @error('max_stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- مکان -->
                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                مکان نگهداری <span class="text-red-500">*</span>
                            </label>
                            <select name="location"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('location') border-red-500 @enderror"
                                    required>
                                <option value="">انتخاب مکان</option>
                                @foreach($locations as $location)
                                    <option value="{{ $location }}" {{ old('location', $inventory->location) == $location ? 'selected' : '' }}>
                                        {{ $location }}
                                    </option>
                                @endforeach
                            </select>
                            @error('location')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- قیمت تمام شده -->
                        <div>
                            <label for="cost_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                قیمت تمام شده (تومان)
                            </label>
                            <input type="number" step="0.01"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('cost_price') border-red-500 @enderror"
                                   id="cost_price" name="cost_price" value="{{ old('cost_price', $inventory->cost_price) }}"
                                   min="0">
                            @error('cost_price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- شماره بچ -->
                        <div>
                            <label for="batch_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                شماره بچ
                            </label>
                            <input type="text"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('batch_number') border-red-500 @enderror"
                                   id="batch_number" name="batch_number" value="{{ old('batch_number', $inventory->batch_number) }}">
                            @error('batch_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- تاریخ انقضا -->
                        <div>
                            <x-date-input
                                name="expiry_date"
                                label="تاریخ انقضا (شمسی)"
                                :value="old('expiry_date', $inventory->expiry_date)"
                            />
                        </div>

                        <!-- توضیحات -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">توضیحات</label>
                            <textarea name="notes"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('notes') border-red-500 @enderror"
                                      rows="4"
                                      placeholder="توضیحات مربوط به موجودی...">{{ old('notes', $inventory->notes) }}</textarea>
                            @error('notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- دکمه‌های اقدام -->
                    <div class="mt-8 flex justify-end gap-3">
                        <a href="{{ route('inventories.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg">
                            انصراف
                        </a>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            بروزرسانی موجودی
                        </button>
                    </div>
                </form>

                <!-- مدیریت سریع موجودی -->
                <div class="mt-8 border-t pt-6">
                    <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-5 pb-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
                        مدیریت سریع موجودی
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <!-- افزایش موجودی -->
                        <form action="{{ route('inventories.increase', $inventory->id) }}" method="POST" class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 p-5 rounded-xl shadow-md">
                            @csrf
                            <h4 class="font-semibold text-green-800 dark:text-green-300 mb-3 flex items-center gap-2">
                                افزایش موجودی
                            </h4>
                            <div class="flex gap-3">
                                <input type="number" name="quantity"
                                       class="flex-1 px-4 py-2.5 border border-green-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-green-600 dark:text-white"
                                       min="1" value="1" required>
                                <button type="submit"
                                        class="bg-green-500 hover:bg-green-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg">
                                    افزودن
                                </button>
                            </div>
                        </form>

                        <!-- کاهش موجودی -->
                        <form action="{{ route('inventories.decrease', $inventory->id) }}" method="POST" class="bg-gradient-to-br from-red-50 to-red-100 dark:from-red-900/20 dark:to-red-800/20 p-5 rounded-xl shadow-md">
                            @csrf
                            <h4 class="font-semibold text-red-800 dark:text-red-300 mb-3 flex items-center gap-2">
                                کاهش موجودی
                            </h4>
                            <div class="flex gap-3">
                                <input type="number" name="quantity"
                                       class="flex-1 px-4 py-2.5 border border-red-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-red-500 dark:bg-gray-700 dark:border-red-600 dark:text-white"
                                       min="1" max="{{ $inventory->quantity }}" value="1" required>
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg">
                                    کسر
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

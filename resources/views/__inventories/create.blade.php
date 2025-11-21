@extends('layouts.sidebar')
@section('title', 'افزودن محصول به انبار')
@section('page-title', 'افزودن محصول به انبار')
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                افزودن محصول به انبار
            </h2>
            <a href="{{ route('inventories.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- فرم اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('inventories.store') }}" method="POST">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- انتخاب محصول -->
                        <div class="md:col-span-2">
                            <label for="product_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                انتخاب محصول <span class="text-red-500">*</span>
                            </label>
                            <select name="product_id"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('product_id') border-red-500 @enderror"
                                    required>
                                <option value="">انتخاب محصول</option>
                                @foreach($products as $product)
                                    <option value="{{ $product->id }}" {{ old('product_id') == $product->id ? 'selected' : '' }}>
                                        {{ $product->name }} (SKU: {{ $product->sku }})
                                    </option>
                                @endforeach
                            </select>
                            @error('product_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                            @if($products->isEmpty())
                                <p class="text-orange-500 text-xs mt-2 flex items-center gap-1">
                                    همه محصولات قبلاً به انبار اضافه شده‌اند.
                                    <a href="{{ route('products.create') }}" class="underline hover:text-orange-600">محصول جدید ایجاد کنید</a>
                                </p>
                            @endif
                        </div>

                        <!-- موجودی -->
                        <div>
                            <label for="quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                موجودی فعلی <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('quantity') border-red-500 @enderror"
                                   id="quantity" name="quantity" value="{{ old('quantity', 0) }}"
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
                                   id="min_stock" name="min_stock" value="{{ old('min_stock', 5) }}"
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
                                   id="max_stock" name="max_stock" value="{{ old('max_stock', 100) }}"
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
                                    <option value="{{ $location }}" {{ old('location') == $location ? 'selected' : '' }}>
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
                                   id="cost_price" name="cost_price" value="{{ old('cost_price') }}"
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
                                   id="batch_number" name="batch_number" value="{{ old('batch_number') }}">
                            @error('batch_number')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- تاریخ انقضا -->
                        <div>
                            <x-date-input
                                name="expiry_date"
                                label="تاریخ انقضا (شمسی)"
                                :value="old('expiry_date')"
                            />
                        </div>

                        <!-- توضیحات -->
                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">توضیحات</label>
                            <textarea name="notes"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('notes') border-red-500 @enderror"
                                      rows="3"
                                      placeholder="توضیحات مربوط به موجودی...">{{ old('notes') }}</textarea>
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
                            ثبت در انبار
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

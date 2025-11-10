@extends('layouts.sidebar')
@section('title', 'ویرایش محصول: ' . $product->name)
@section('page-title', 'ویرایش محصول: ' . $product->name)
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                ویرایش محصول: {{ $product->name }}
            </h2>
            <a href="{{ route('products.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- پیش‌نمایش محصول -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 rounded-xl p-5 shadow-md flex items-center gap-4">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}"
                     alt="{{ $product->name }}"
                     class="w-16 h-16 rounded-lg object-cover shadow-sm">
            @else
                <div class="w-16 h-16 bg-gray-300 dark:bg-gray-700 rounded-lg flex items-center justify-center shadow-sm">
                    <i class="fas fa-box text-gray-500 dark:text-gray-400 text-2xl"></i>
                </div>
            @endif
            <div>
                <h3 class="font-bold text-blue-800 dark:text-blue-300 text-lg">{{ $product->name }}</h3>
                <p class="text-sm text-blue-600 dark:text-blue-400 font-mono">SKU: {{ $product->sku }}</p>
                <p class="text-sm text-blue-600 dark:text-blue-400">
                    موجودی: <span class="font-medium">{{ number_format($product->stock_quantity) }}</span> {{ $product->unit }}
                </p>
            </div>
        </div>

        <!-- فرم اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8">
                <form action="{{ route('products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- اطلاعات اصلی -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-5 pb-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
                                اطلاعات اصلی
                            </h3>
                        </div>

                        <div class="md:col-span-2">
                            <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                نام محصول <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('name') border-red-500 @enderror"
                                   id="name" name="name" value="{{ old('name', $product->name) }}" required>
                            @error('name')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="sku" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                کد SKU <span class="text-red-500">*</span>
                            </label>
                            <input type="text"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('sku') border-red-500 @enderror"
                                   id="sku" name="sku" value="{{ old('sku', $product->sku) }}" required>
                            @error('sku')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                دسته‌بندی
                            </label>
                            <select name="category"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('category') border-red-500 @enderror">
                                <option value="">انتخاب دسته‌بندی</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ old('category', $product->category) == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- قیمت‌گذاری -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-5 pb-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
                                قیمت‌گذاری
                            </h3>
                        </div>

                        <div>
                            <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                قیمت فروش (تومان) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" step="0.01"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('price') border-red-500 @enderror"
                                   id="price" name="price" value="{{ old('price', $product->price) }}"
                                   min="0" required>
                            @error('price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="cost_price" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                قیمت تمام شده (تومان)
                            </label>
                            <input type="number" step="0.01"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('cost_price') border-red-500 @enderror"
                                   id="cost_price" name="cost_price" value="{{ old('cost_price', $product->cost_price) }}"
                                   min="0">
                            @error('cost_price')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- مدیریت موجودی -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-5 pb-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
                                مدیریت موجودی
                            </h3>
                        </div>

                        <div>
                            <label for="stock_quantity" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                موجودی فعلی <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('stock_quantity') border-red-500 @enderror"
                                   id="stock_quantity" name="stock_quantity" value="{{ old('stock_quantity', $product->stock_quantity) }}"
                                   min="0" required>
                            @error('stock_quantity')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="min_stock" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                حداقل موجودی هشدار <span class="text-red-500">*</span>
                            </label>
                            <input type="number"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('min_stock') border-red-500 @enderror"
                                   id="min_stock" name="min_stock" value="{{ old('min_stock', $product->min_stock) }}"
                                   min="0" required>
                            @error('min_stock')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label for="unit" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                واحد اندازه‌گیری <span class="text-red-500">*</span>
                            </label>
                            <select name="unit"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('unit') border-red-500 @enderror"
                                    required>
                                @foreach($units as $unit)
                                    <option value="{{ $unit }}" {{ old('unit', $product->unit) == $unit ? 'selected' : '' }}>
                                        {{ $unit }}
                                    </option>
                                @endforeach
                            </select>
                            @error('unit')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- اطلاعات تکمیلی -->
                        <div class="md:col-span-2">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-5 pb-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
                                اطلاعات تکمیلی
                            </h3>
                        </div>

                        <div>
                            <label for="supplier_id" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                تامین‌کننده
                            </label>
                            <select name="supplier_id"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('supplier_id') border-red-500 @enderror">
                                <option value="">انتخاب تامین‌کننده</option>
                                @foreach($suppliers as $supplier)
                                    <option value="{{ $supplier->id }}" {{ old('supplier_id', $product->supplier_id) == $supplier->id ? 'selected' : '' }}>
                                        {{ $supplier->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('supplier_id')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <x-image-upload
                                name="image"
                                label="تصویر محصول"
                                :currentImage="$product->image_url"
                            />
                        </div>

                        <div class="md:col-span-2">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">توضیحات محصول</label>
                            <textarea name="description"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('description') border-red-500 @enderror"
                                      rows="4">{{ old('description', $product->description) }}</textarea>
                            @error('description')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="md:col-span-2">
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">یادداشت‌ها</label>
                            <textarea name="notes"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('notes') border-red-500 @enderror"
                                      rows="3">{{ old('notes', $product->notes) }}</textarea>
                            @error('notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- وضعیت -->
                        <div class="md:col-span-2">
                            <div class="flex items-center">
                                <input type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $product->is_active) ? 'checked' : '' }}
                                       class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                <label for="is_active" class="mr-3 text-sm font-medium text-gray-900 dark:text-gray-300">
                                    محصول فعال است
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- دکمه‌های اقدام -->
                    <div class="mt-8 flex justify-end gap-3">
                        <a href="{{ route('products.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg">
                            انصراف
                        </a>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            بروزرسانی محصول
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

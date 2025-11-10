@extends('layouts.sidebar')
@section('title', 'مدیریت محصولات')
@section('page-title', 'مدیریت محصولات')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه اضافه کردن -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">مدیریت محصولات</h2>
            <a href="{{ route('products.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus"></i>
                محصول جدید
            </a>
        </div>

        <!-- کارت‌های آماری -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- کل محصولات -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">کل محصولات</p>
                        <h3 class="text-3xl font-bold">{{ $totalProducts }}</h3>
                        <p class="text-blue-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-boxes text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- فعال -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm mb-1">فعال</p>
                        <h3 class="text-3xl font-bold">{{ $activeProducts }}</h3>
                        <p class="text-green-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- موجودی کم -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm mb-1">موجودی کم</p>
                        <h3 class="text-3xl font-bold">{{ $lowStockProducts }}</h3>
                        <p class="text-orange-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- اتمام موجودی -->
            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm mb-1">اتمام موجودی</p>
                        <h3 class="text-3xl font-bold">{{ $outOfStockProducts }}</h3>
                        <p class="text-red-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-times-circle text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- فرم فیلتر و جستجو -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('products.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-5 gap-4">
                    <div>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                               placeholder="جستجو نام، SKU یا توضیحات..."
                               value="{{ request('search') }}">
                    </div>
                    <div>
                        <select name="category"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه دسته‌بندی‌ها</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="supplier"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه تأمین‌کنندگان</option>
                            @foreach($suppliers as $sup)
                                <option value="{{ $sup->id }}" {{ request('supplier') == $sup->id ? 'selected' : '' }}>
                                    {{ $sup->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="stock_status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>موجودی کم</option>
                            <option value="out" {{ request('stock_status') == 'out' ? 'selected' : '' }}>اتمام موجودی</option>
                            <option value="inactive" {{ request('stock_status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                        </select>
                    </div>
                    <div class="flex gap-2 justify-end">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-all">
                            فیلتر
                        </button>
                        <a href="{{ route('products.index') }}"
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-all min-fit-content">
                            پاک کردن
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- جدول محصولات -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700">
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">#</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">محصول</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">SKU</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">قیمت</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">موجودی</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">وضعیت</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">تأمین‌کننده</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-all {{ !$product->is_active ? 'bg-gray-100 dark:bg-gray-800 opacity-75' : '' }}">
                            <td class="px-4 py-3 text-sm">{{ $product->id }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    @if($product->image)
                                        <img src="{{ Storage::url($product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="w-10 h-10 rounded-lg object-cover shadow-sm">
                                    @else
                                        <div class="w-10 h-10 bg-gray-200 dark:bg-gray-700 rounded-lg flex items-center justify-center">
                                            <i class="fas fa-box text-gray-500 text-lg"></i>
                                        </div>
                                    @endif
                                    <div>
                                        <div class="font-medium text-gray-800 dark:text-white {{ !$product->is_active ? 'text-gray-500' : '' }}">
                                            {{ $product->name }}
                                        </div>
                                        @if($product->category)
                                            <div class="text-xs text-gray-500 dark:text-gray-400">{{ $product->category }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 font-mono text-sm text-gray-600 dark:text-gray-400">{{ $product->sku }}</td>
                            <td class="px-4 py-3">
                                <div class="font-semibold text-gray-800 dark:text-white">{{ number_format($product->price) }}</div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-medium {{ $product->stock_quantity <= 0 ? 'text-red-600' : 'text-gray-800 dark:text-white' }}">
                                    {{ number_format($product->stock_quantity) }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $product->unit }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col gap-1">
                                <span class="bg-{{ $product->stock_status_color }}-100 text-{{ $product->stock_status_color }}-800 text-xs px-2 py-1 rounded-full dark:bg-{{ $product->stock_status_color }}-900 dark:text-{{ $product->stock_status_color }}-300">
                                    {{ $product->stock_status_text }}
                                </span>
                                    @if(!$product->is_active)
                                        <span class="bg-gray-100 text-gray-800 text-xs px-2 py-1 rounded-full dark:bg-gray-900 dark:text-gray-300">
                                        غیرفعال
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">
                                {{ $product->supplier->name ?? '-' }}
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        مشاهده
                                    </a>
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        ویرایش
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm transition-all"
                                                onclick="return confirm('آیا از حذف این محصول اطمینان دارید؟')">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-box-open text-4xl mb-3 text-gray-400"></i>
                                <p class="text-lg">هیچ محصولی یافت نشد.</p>
                                <a href="{{ route('products.create') }}" class="text-blue-600 hover:text-blue-700 mt-2 inline-block text-sm">
                                    اولین محصول را ایجاد کنید
                                </a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                {{ $products->links() }}
            </div>
        </div>
    </div>
@endsection

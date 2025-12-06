@extends('layouts.sidebar')
@section('title', 'مدیریت محصولات')
@section('page-title', 'مدیریت محصولات')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">مدیریت محصولات</h2>
                <p class="text-gray-600 mt-1">مدیریت و پیگیری موجودی محصولات</p>
            </div>
            <div class="flex justify-end gap-3">
                <button id="filter-toggle"
                        class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                    </svg>
                    فیلترها
                </button>
                <a href="{{ route('products.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    محصول جدید
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- کل محصولات -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">کل محصولات</p>
                        <h3 class="text-3xl font-bold">{{ number_format($totalProducts) }}</h3>
                        <p class="text-blue-100 text-xs mt-1">محصول ثبت شده</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>همه محصولات سیستم</span>
                </div>
            </div>

            <!-- فعال -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm mb-1">محصولات فعال</p>
                        <h3 class="text-3xl font-bold">{{ number_format($activeProducts) }}</h3>
                        <p class="text-green-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-green-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>آماده فروش</span>
                </div>
            </div>

            <!-- موجودی کم -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm mb-1">موجودی کم</p>
                        <h3 class="text-3xl font-bold">{{ number_format($lowStockProducts ?? 0) }}</h3>
                        <p class="text-orange-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>نیاز به سفارش</span>
                </div>
            </div>

            <!-- اتمام موجودی -->
            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm mb-1">اتمام موجودی</p>
                        <h3 class="text-3xl font-bold">{{ number_format($outOfStockProducts ?? 0) }}</h3>
                        <p class="text-red-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-red-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>موجودی صفر</span>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div id="filters-section" class="bg-white rounded-xl shadow-lg p-5 hidden">
            <form action="{{ route('products.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="نام، SKU یا توضیحات..."
                               value="{{ request('search') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">دسته‌بندی</label>
                        <select name="category_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه دسته‌بندی‌ها</option>
                            @foreach($categories as $category)
                                <option value="{{ $category->id }}" {{ request('category_id') == $category->id ? 'selected' : '' }}>
                                    {{ $category->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تأمین‌کننده</label>
                        <select name="supplier_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه تأمین‌کنندگان</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت</label>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>فعال</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                            <option value="discontinued" {{ request('status') == 'discontinued' ? 'selected' : '' }}>متوقف شده</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">موجودی کم</label>
                        <select name="low_stock"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه</option>
                            <option value="1" {{ request('low_stock') == '1' ? 'selected' : '' }}>فقط موجودی کم</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ناموجود</label>
                        <select name="out_of_stock"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه</option>
                            <option value="1" {{ request('out_of_stock') == '1' ? 'selected' : '' }}>فقط ناموجود</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">مرتب‌سازی بر اساس</label>
                        <select name="sort_by"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="name" {{ request('sort_by') == 'name' ? 'selected' : '' }}>نام</option>
                            <option value="price" {{ request('sort_by') == 'price' ? 'selected' : '' }}>قیمت</option>
                            <option value="total_stock" {{ request('sort_by') == 'total_stock' ? 'selected' : '' }}>موجودی</option>
                            <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>تاریخ ایجاد</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">ترتیب</label>
                        <select name="sort_direction"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="asc" {{ request('sort_direction') == 'asc' ? 'selected' : '' }}>صعودی</option>
                            <option value="desc" {{ request('sort_direction') == 'desc' ? 'selected' : '' }}>نزولی</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                        </svg>
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('products.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- Products Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">لیست محصولات</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="products-table">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">SKU</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">قیمت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تأمین‌کننده</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($products as $product)
                        <tr class="hover:bg-gray-50 transition-colors {{ $product->status !== 'active' ? 'opacity-60' : '' }}">
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $loop->iteration + ($products->currentPage() - 1) * $products->perPage() }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    @if($product->image)
                                        <div class="flex-shrink-0 h-12 w-12 rounded-lg overflow-hidden shadow-sm">
                                            <img src="{{ Storage::url($product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-full h-full object-cover">
                                        </div>
                                    @else
                                        <div class="flex-shrink-0 h-12 w-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                        @if($product->category)
                                            <div class="text-xs text-gray-500">{{ $product->category->name }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="font-mono text-sm text-gray-600 bg-gray-100 px-2 py-1 rounded">{{ $product->sku }}</span>
                                @if($product->barcode)
                                    <div class="text-xs text-gray-500 mt-1">{{ $product->barcode }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">{{ number_format($product->price) }} تومان</div>
                                @if($product->average_cost > 0)
                                    <div class="text-xs text-gray-500 mt-1">
                                        هزینه: {{ number_format($product->average_cost) }} تومان
                                    </div>
                                    <div class="text-xs {{ $product->profit_margin >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        سود: {{ number_format($product->profit_margin, 1) }}%
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="text-sm font-medium {{ $product->total_stock <= 0 ? 'text-red-600' : ($product->total_stock <= $product->min_stock ? 'text-orange-600' : 'text-gray-900') }}">
                                        {{ number_format($product->total_stock) }}
                                    </span>
                                    <span class="text-xs text-gray-500">{{ $product->unit }}</span>
                                    @if($product->min_stock > 0)
                                        <div class="text-xs text-gray-400">حداقل: {{ number_format($product->min_stock) }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $product->stock_status === 'out_of_stock' ? 'bg-red-100 text-red-800' :
                                           ($product->stock_status === 'low_stock' ? 'bg-orange-100 text-orange-800' :
                                           ($product->stock_status === 'over_stock' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800')) }}">
                                        {{ $product->stock_status_text }}
                                    </span>
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $product->status === 'active' ? 'bg-green-100 text-green-800' :
                                          ($product->status === 'inactive' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                        {{ $product->status === 'active' ? 'فعال' :
                                          ($product->status === 'inactive' ? 'غیرفعال' : 'متوقف شده') }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $product->supplier->name ?? '-' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('products.show', $product->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>
                                    <a href="{{ route('products.edit', $product->id) }}"
                                       class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors"
                                       title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </a>
                                    <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors"
                                                onclick="return confirm('آیا از حذف این محصول اطمینان دارید؟')"
                                                title="حذف">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ محصولی یافت نشد</p>
                                    <p class="text-sm mb-4">می‌توانید اولین محصول را ایجاد کنید</p>
                                    <a href="{{ route('products.create') }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        ایجاد محصول جدید
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($products->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <!-- اطلاعات صفحه -->
                        <div class="text-sm text-gray-600">
                            نمایش
                            <span class="font-medium text-gray-800">{{ number_format($products->firstItem()) }}</span>
                            تا
                            <span class="font-medium text-gray-800">{{ number_format($products->lastItem()) }}</span>
                            از
                            <span class="font-medium text-gray-800">{{ number_format($products->total()) }}</span>
                            نتیجه
                        </div>

                        <!-- دکمه‌های pagination -->
                        <div class="flex items-center gap-1">
                            <!-- دکمه قبلی -->
                            <a href="{{ $products->previousPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ $products->onFirstPage()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                                قبلی
                            </a>

                            <!-- صفحات عددی -->
                            <div class="flex items-center gap-1 mx-2">
                                @php
                                    $current = $products->currentPage();
                                    $last = $products->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $products->url(1) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200 bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500">
                                        1
                                    </a>
                                    @if($start > 2)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                @endif

                                @for($i = $start; $i <= $end; $i++)
                                    <a href="{{ $products->url($i) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200 min-w-[40px] text-center
                                  {{ $i == $current
                                     ? 'bg-blue-500 border-blue-500 text-white shadow-lg shadow-blue-500/25'
                                     : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500' }}">
                                        {{ number_format($i) }}
                                    </a>
                                @endfor

                                @if($end < $last)
                                    @if($end < $last - 1)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                    <a href="{{ $products->url($last) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200 bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500">
                                        {{ number_format($last) }}
                                    </a>
                                @endif
                            </div>

                            <!-- دکمه بعدی -->
                            <a href="{{ $products->nextPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ !$products->hasMorePages()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                بعدی
                                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"/>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // Toggle filters section
                const filterToggle = document.getElementById('filter-toggle');
                const filtersSection = document.getElementById('filters-section');

                if (filterToggle && filtersSection) {
                    filterToggle.addEventListener('click', function() {
                        filtersSection.classList.toggle('hidden');
                    });
                }
            });
        </script>
    @endpush
@endsection

@extends('layouts.sidebar')
@section('title', 'مدیریت انبار')
@section('page-title', 'مدیریت انبار')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه اضافه کردن -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">مدیریت انبار</h2>
            <a href="{{ route('inventory.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus"></i>
                افزودن به انبار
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
                        <p class="text-blue-100 text-xs mt-1">نوع محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-boxes text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- موجودی کم -->
            <div class="bg-gradient-to-br from-red-500 to-red-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm mb-1">موجودی کم</p>
                        <h3 class="text-3xl font-bold">{{ $lowStockCount }}</h3>
                        <p class="text-red-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-exclamation-triangle text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- منقضی شده -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm mb-1">منقضی شده</p>
                        <h3 class="text-3xl font-bold">{{ $expiredCount }}</h3>
                        <p class="text-orange-100 text-xs mt-1">بچ</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-calendar-times text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- موجودی کل -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm mb-1">موجودی کل</p>
                        <h3 class="text-3xl font-bold">{{ number_format($inventories->sum('quantity')) }}</h3>
                        <p class="text-green-100 text-xs mt-1">عدد</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-cubes text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- فرم فیلتر و جستجو -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('inventory.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                               placeholder="جستجو محصول یا شماره بچ..."
                               value="{{ request('search') }}">
                    </div>
                    <div>
                        <select name="location"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه مکان‌ها</option>
                            @foreach($locations as $loc)
                                <option value="{{ $loc }}" {{ request('location') == $loc ? 'selected' : '' }}>
                                    {{ $loc }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <select name="stock_status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="low" {{ request('stock_status') == 'low' ? 'selected' : '' }}>موجودی کم</option>
                            <option value="normal" {{ request('stock_status') == 'normal' ? 'selected' : '' }}>موجودی نرمال</option>
                            <option value="high" {{ request('stock_status') == 'high' ? 'selected' : '' }}>موجودی زیاد</option>
                            <option value="expired" {{ request('stock_status') == 'expired' ? 'selected' : '' }}>منقضی شده</option>
                            <option value="near_expiry" {{ request('stock_status') == 'near_expiry' ? 'selected' : '' }}>نزدیک انقضا</option>
                        </select>
                    </div>
                    <div class="flex gap-2 justify-end">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-all">
                            فیلتر
                        </button>
                        <a href="{{ route('inventory.index') }}"
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-all min-fit-content">
                            پاک کردن
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- جدول انبار -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700">
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">#</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">محصول</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">موجودی</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">وضعیت</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">مکان</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">شماره بچ</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">انقضا</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($inventories as $inventory)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-all
                        {{ $inventory->is_expired ? 'bg-red-50 dark:bg-red-900/20' : '' }}
                        {{ $inventory->is_near_expiry && !$inventory->is_expired ? 'bg-orange-50 dark:bg-orange-900/20' : '' }}">
                            <td class="px-4 py-3 text-sm">{{ $inventory->id }}</td>
                            <td class="px-4 py-3">
                                <div class="font-medium text-gray-800 dark:text-white">{{ $inventory->product->name }}</div>
                                <div class="text-xs text-gray-500 dark:text-gray-400">SKU: {{ $inventory->product->sku }}</div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="font-semibold {{ $inventory->quantity < $inventory->min_stock ? 'text-red-600' : 'text-gray-800 dark:text-white' }}">
                                    {{ number_format($inventory->quantity) }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    min: {{ $inventory->min_stock }} | max: {{ $inventory->max_stock }}
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex flex-col gap-1">
                                <span class="bg-{{ $inventory->stock_status_color }}-100 text-{{ $inventory->stock_status_color }}-800 text-xs px-2 py-1 rounded-full dark:bg-{{ $inventory->stock_status_color }}-900 dark:text-{{ $inventory->stock_status_color }}-300">
                                    {{ $inventory->stock_status_text }}
                                </span>
                                    @if($inventory->is_expired)
                                        <span class="bg-red-100 text-red-800 text-xs px-2 py-1 rounded-full dark:bg-red-900 dark:text-red-300">
                                        منقضی شده
                                    </span>
                                    @elseif($inventory->is_near_expiry)
                                        <span class="bg-orange-100 text-orange-800 text-xs px-2 py-1 rounded-full dark:bg-orange-900 dark:text-orange-300">
                                        نزدیک انقضا
                                    </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-700 dark:text-gray-300">{{ $inventory->location }}</td>
                            <td class="px-4 py-3 text-sm font-mono text-gray-600 dark:text-gray-400">
                                {{ $inventory->batch_number ?? '-' }}
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($inventory->expiry_date)
                                    <span class="{{ $inventory->is_expired ? 'text-red-600' : ($inventory->is_near_expiry ? 'text-orange-600' : 'text-gray-600') }}">
                                    @jalali($inventory->expiry_date)
                                </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('inventory.show', $inventory->id) }}"
                                       class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        مشاهده
                                    </a>
                                    <a href="{{ route('inventory.edit', $inventory->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        ویرایش
                                    </a>
                                    <form action="{{ route('inventory.destroy', $inventory->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm transition-all"
                                                onclick="return confirm('آیا از حذف این رکورد انبار اطمینان دارید؟')">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-boxes text-4xl mb-3 text-gray-400"></i>
                                <p class="text-lg">هیچ محصولی در انبار ثبت نشده است.</p>
                                <a href="{{ route('inventory.create') }}" class="text-blue-600 hover:text-blue-700 mt-2 inline-block text-sm">
                                    اولین محصول را به انبار اضافه کنید
                                </a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                {{ $inventories->links() }}
            </div>
        </div>
    </div>
@endsection

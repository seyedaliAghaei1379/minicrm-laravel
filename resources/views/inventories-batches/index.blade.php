@extends('layouts.sidebar')

@section('title', 'مدیریت بچ‌های موجودی')
@section('page-title', 'مدیریت بچ‌های موجودی')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">مدیریت بچ‌های موجودی</h1>
                <p class="text-gray-600 mt-1">مدیریت و پیگیری بچ‌های کالا در انبارها</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <button id="filter-toggle" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                    </svg>
                    فیلترها
                </button>

                <div class="flex gap-2">
                    <a href="{{ route('inventories-batches.expiring') }}" class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        در حال انقضا
                    </a>
                    <a href="{{ route('inventories-batches.low-stock') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                        کم موجود
                    </a>
                    <a href="{{ route('inventories-batches.expired') }}" class="bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        منقضی شده
                    </a>
                </div>

                <a href="{{ route('inventories-batches.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    بچ جدید
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">کل بچ‌ها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $stats['total_batches'] }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>همه بچ‌های ثبت شده</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">بچ‌های فعال</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $stats['active_batches'] }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-green-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>بچ‌های دارای موجودی</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">در حال انقضا</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $stats['expiring_soon'] }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>تا 30 روز آینده</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">ارزش کل</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_value']) }}</h3>
                    </div>
                    <div class="bg-purple-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-purple-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>ارزش موجودی فعال (تومان)</span>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div id="filters-section" class="bg-white rounded-xl shadow-lg p-5 hidden">
            <form action="{{ route('inventories-batches.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">محصول</label>
                        <select name="product_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه محصولات</option>
                            @foreach($products as $product)
                                <option value="{{ $product->id }}" {{ request('product_id') == $product->id ? 'selected' : '' }}>
                                    {{ $product->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">انبار</label>
                        <select name="warehouse_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه انبارها</option>
                            @foreach($warehouses as $warehouse)
                                <option value="{{ $warehouse->id }}" {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تامین‌کننده</label>
                        <select name="supplier_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه تامین‌کنندگان</option>
                            @foreach($suppliers as $supplier)
                                <option value="{{ $supplier->id }}" {{ request('supplier_id') == $supplier->id ? 'selected' : '' }}>
                                    {{ $supplier->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div class="flex items-center">
                        <input type="checkbox" name="active_only" id="active_only" value="1"
                               {{ request('active_only') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="active_only" class="mr-2 text-sm text-gray-700">فقط بچ‌های فعال</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="expired" id="expired" value="1"
                               {{ request('expired') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="expired" class="mr-2 text-sm text-gray-700">منقضی شده</label>
                    </div>
                    <div class="flex items-center">
                        <input type="checkbox" name="expiring_soon" id="expiring_soon" value="1"
                               {{ request('expiring_soon') ? 'checked' : '' }}
                               class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <label for="expiring_soon" class="mr-2 text-sm text-gray-700">در حال انقضا</label>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">مرتب‌سازی</label>
                        <select name="sort_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="created_at" {{ request('sort_by', 'created_at') == 'created_at' ? 'selected' : '' }}>تاریخ ایجاد</option>
                            <option value="received_date" {{ request('sort_by') == 'received_date' ? 'selected' : '' }}>تاریخ دریافت</option>
                            <option value="expiry_date" {{ request('sort_by') == 'expiry_date' ? 'selected' : '' }}>تاریخ انقضا</option>
                            <option value="remaining_quantity" {{ request('sort_by') == 'remaining_quantity' ? 'selected' : '' }}>موجودی باقیمانده</option>
                        </select>
                    </div>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('inventories-batches.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- Batches Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">لیست بچ‌های موجودی</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره بچ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">انبار</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ انقضا</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $batch->batch_number }}</div>
                                <div class="text-xs text-gray-500">{{ $batch->received_date->format('Y/m/d') }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="mr-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $batch->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $batch->product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $batch->warehouse->name }}</div>
                                @if($batch->supplier)
                                    <div class="text-xs text-gray-500">{{ $batch->supplier->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ number_format($batch->remaining_quantity) }} {{ $batch->product->unit }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    از {{ number_format($batch->initial_quantity) }}
                                </div>
                                <div class="w-full bg-gray-200 rounded-full h-2 mt-1">
                                    <div class="bg-blue-600 h-2 rounded-full"
                                         style="width: {{ $batch->usage_percentage }}%"></div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($batch->expiry_date)
                                    <div class="text-sm {{ $batch->is_expired ? 'text-red-600' : ($batch->is_expiring_soon ? 'text-orange-600' : 'text-gray-900') }}">
                                        {{ $batch->expiry_date->format('Y/m/d') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $batch->days_until_expiry }} روز
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">بدون انقضا</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $batch->expiry_status_color == 'red' ? 'bg-red-100 text-red-800' :
                                       ($batch->expiry_status_color == 'orange' ? 'bg-orange-100 text-orange-800' :
                                       ($batch->expiry_status_color == 'green' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800')) }}">
                                    {{ $batch->expiry_status_text }}
                                </span>
                                @if($batch->remaining_quantity <= 0)
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800 mt-1">
                                        تمام شده
                                    </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('inventories-batches.show', $batch->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('inventories-batches.edit', $batch->id) }}"
                                       class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors"
                                       title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    @if($batch->remaining_quantity == $batch->initial_quantity)
                                        <form action="{{ route('inventories-batches.destroy', $batch->id) }}"
                                              method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors"
                                                    onclick="return confirm('آیا از حذف این بچ اطمینان دارید؟')"
                                                    title="حذف">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ بچی یافت نشد</p>
                                    <p class="text-sm mb-4">می‌توانید اولین بچ را ایجاد کنید</p>
                                    <a href="{{ route('inventories-batches.create') }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        ایجاد بچ جدید
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($batches->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            نمایش
                            <span class="font-medium text-gray-800">{{ $batches->firstItem() }}</span>
                            تا
                            <span class="font-medium text-gray-800">{{ $batches->lastItem() }}</span>
                            از
                            <span class="font-medium text-gray-800">{{ $batches->total() }}</span>
                            نتیجه
                        </div>

                        <div class="flex items-center gap-1">
                            <a href="{{ $batches->previousPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ $batches->onFirstPage()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </a>

                            <div class="flex items-center gap-1 mx-2">
                                @php
                                    $current = $batches->currentPage();
                                    $last = $batches->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $batches->url(1) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        1
                                    </a>
                                    @if($start > 2)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                @endif

                                @for($i = $start; $i <= $end; $i++)
                                    <a href="{{ $batches->url($i) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200 min-w-[40px] text-center
                                  {{ $i == $current
                                     ? 'bg-blue-500 border-blue-500 text-white shadow-lg shadow-blue-500/25'
                                     : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500' }}">
                                        {{ $i }}
                                    </a>
                                @endfor

                                @if($end < $last)
                                    @if($end < $last - 1)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                    <a href="{{ $batches->url($last) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        {{ $last }}
                                    </a>
                                @endif
                            </div>

                            <a href="{{ $batches->nextPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ !$batches->hasMorePages()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                بعدی
                                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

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
@endsection

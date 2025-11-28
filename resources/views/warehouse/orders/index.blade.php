@extends('layouts.sidebar')

@section('title', 'سفارشات انبار')
@section('page-title', 'سفارشات انبار')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">سفارشات انبار</h1>
                <p class="text-gray-600 mt-1">مدیریت و پیگیری سفارشات مرتبط با انبار</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <!-- Bulk Actions Dropdown -->
                <div class="relative" id="bulk-actions-container">
                    <button id="bulk-actions-btn"
                            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        عملیات گروهی
                    </button>
                </div>

                <button id="filter-toggle" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                    </svg>
                    فیلترها
                </button>

                <!-- Quick Status Filters -->
                <div class="flex gap-2">
                    <a href="{{ request()->fullUrlWithQuery(['warehouse_status' => 'pending']) }}"
                       class="bg-orange-100 hover:bg-orange-200 text-orange-700 px-3 py-2 rounded-lg transition-all flex items-center gap-2 text-sm">
                        <span class="w-2 h-2 bg-orange-500 rounded-full"></span>
                        در انتظار
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['warehouse_status' => 'preparing']) }}"
                       class="bg-blue-100 hover:bg-blue-200 text-blue-700 px-3 py-2 rounded-lg transition-all flex items-center gap-2 text-sm">
                        <span class="w-2 h-2 bg-blue-500 rounded-full"></span>
                        در حال آماده‌سازی
                    </a>
                    <a href="{{ request()->fullUrlWithQuery(['warehouse_status' => 'ready_to_ship']) }}"
                       class="bg-green-100 hover:bg-green-200 text-green-700 px-3 py-2 rounded-lg transition-all flex items-center gap-2 text-sm">
                        <span class="w-2 h-2 bg-green-500 rounded-full"></span>
                        آماده ارسال
                    </a>
                </div>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Orders -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">کل سفارشات</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $orders->total() }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>همه سفارشات سیستم</span>
                </div>
            </div>

            <!-- Pending Orders -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">در انتظار پردازش</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $orders->where('warehouse_status', 'pending')->count() }}</h3>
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
                    <span>نیاز به اقدام انبار</span>
                </div>
            </div>

            <!-- Preparing Orders -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">در حال آماده‌سازی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $orders->where('warehouse_status', 'preparing')->count() }}</h3>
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
                    <span>در حال بسته‌بندی</span>
                </div>
            </div>

            <!-- Ready to Ship -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">آماده ارسال</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $orders->where('warehouse_status', 'ready_to_ship')->count() }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-green-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>آماده تحویل به پست</span>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Info Bar -->
        <div id="bulk-actions-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-blue-800 font-medium">
                        <span id="selected-count">0</span> سفارش انتخاب شده است
                    </span>
                </div>
                <button id="clear-selection" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    لغو انتخاب
                </button>
            </div>
        </div>

        <!-- Filters Section -->
        <div id="filters-section" class="bg-white rounded-xl shadow-lg p-5 hidden">
            <form action="{{ route('warehouse.orders') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="شماره سفارش، نام مشتری..."
                               value="{{ request('search') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت انبار</label>
                        <select name="warehouse_status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="pending" {{ request('warehouse_status') == 'pending' ? 'selected' : '' }}>در انتظار</option>
                            <option value="preparing" {{ request('warehouse_status') == 'preparing' ? 'selected' : '' }}>در حال آماده‌سازی</option>
                            <option value="ready_to_ship" {{ request('warehouse_status') == 'ready_to_ship' ? 'selected' : '' }}>آماده ارسال</option>
                            <option value="shipped" {{ request('warehouse_status') == 'shipped' ? 'selected' : '' }}>ارسال شده</option>
                            <option value="delivered" {{ request('warehouse_status') == 'delivered' ? 'selected' : '' }}>تحویل داده شده</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت پرداخت</label>
                        <select name="payment_status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>در انتظار پرداخت</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>پرداخت شده</option>
                            <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>ناموفق</option>
                            <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>مرجوع شده</option>
                        </select>
                    </div>
                </div>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ از</label>
                        <input type="date" name="date_from"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ request('date_from') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ تا</label>
                        <input type="date" name="date_to"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ request('date_to') }}">
                    </div>
                </div>
                <div class="flex items-center gap-2">
                    <input type="checkbox" name="my_orders" id="my_orders" value="1"
                           class="rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                        {{ request('my_orders') ? 'checked' : '' }}>
                    <label for="my_orders" class="text-sm text-gray-700">فقط سفارشات محول شده به من</label>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('warehouse.orders') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">لیست سفارشات</h3>
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>انتخاب همه</span>
                    </label>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="orders-table">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="w-12 px-4 py-3 text-center">
                            <input type="checkbox" id="select-all-header" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مشتری</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصولات</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مبلغ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت انبار</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت پرداخت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors" data-order-id="{{ $order->id }}">
                            <td class="w-12 px-4 py-4 text-center">
                                <input type="checkbox" class="order-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $order->id }}">
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #{{ $order->order_number }}
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $order->customer->name ?? 'نامشخص' }}</div>
                                        @if($order->customer->company_name ?? false)
                                            <div class="text-sm text-gray-500">{{ $order->customer->company_name }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm space-y-1">
                                    @foreach($order->items->take(2) as $item)
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <span class="text-xs bg-gray-100 px-2 py-1 rounded">{{ $item->quantity }} عدد</span>
                                            <span>{{ Str::limit($item->product->name ?? 'محصول', 20) }}</span>
                                        </div>
                                    @endforeach
                                    @if($order->items->count() > 2)
                                        <div class="text-xs text-gray-400">
                                            + {{ $order->items->count() - 2 }} محصول دیگر
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-center">
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($order->final_price) }} تومان
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $order->warehouse_status == 'pending' ? 'bg-orange-100 text-orange-800' :
                                           ($order->warehouse_status == 'preparing' ? 'bg-blue-100 text-blue-800' :
                                           ($order->warehouse_status == 'ready_to_ship' ? 'bg-green-100 text-green-800' :
                                           ($order->warehouse_status == 'shipped' ? 'bg-indigo-100 text-indigo-800' :
                                           'bg-gray-100 text-gray-800'))) }}">
                                        @if($order->warehouse_status == 'pending')
                                            در انتظار
                                        @elseif($order->warehouse_status == 'preparing')
                                            در حال آماده‌سازی
                                        @elseif($order->warehouse_status == 'ready_to_ship')
                                            آماده ارسال
                                        @elseif($order->warehouse_status == 'shipped')
                                            ارسال شده
                                        @elseif($order->warehouse_status == 'delivered')
                                            تحویل داده شده
                                        @else
                                            {{ $order->warehouse_status }}
                                        @endif
                                    </span>
                                    @if($order->assigned_to)
                                        <span class="text-xs text-gray-500">محول به: {{ $order->assignedUser->name ?? 'نامشخص' }}</span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' :
                                       ($order->payment_status == 'pending' ? 'bg-orange-100 text-orange-800' :
                                       ($order->payment_status == 'failed' ? 'bg-red-100 text-red-800' :
                                       'bg-gray-100 text-gray-800')) }}">
                                    @if($order->payment_status == 'paid')
                                        پرداخت شده
                                    @elseif($order->payment_status == 'pending')
                                        در انتظار پرداخت
                                    @elseif($order->payment_status == 'failed')
                                        ناموفق
                                    @elseif($order->payment_status == 'refunded')
                                        مرجوع شده
                                    @else
                                        {{ $order->payment_status }}
                                    @endif
                                </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ $order->ordered_at ? \Morilog\Jalali\Jalalian::fromCarbon($order->ordered_at)->format('Y/m/d') : '-' }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $order->ordered_at ? \Morilog\Jalali\Jalalian::fromCarbon($order->ordered_at)->format('H:i') : '' }}
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>

                                    @if($order->warehouse_status == 'pending')
                                        <a href="{{ route('orders.prepare-form', $order->id) }}"
                                           class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                           title="شروع آماده‌سازی">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </a>
                                    @endif

                                    @if($order->warehouse_status == 'preparing')
                                        <form action="{{ route('orders.mark-ready', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <button type="submit"
                                                    class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 p-2 rounded-lg transition-colors"
                                                    title="آماده ارسال"
                                                    onclick="return confirm('آیا از آماده بودن این سفارش برای ارسال اطمینان دارید؟')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif

                                    @if($order->warehouse_status == 'ready_to_ship')
                                        <a href="{{ route('orders.ship-form', $order->id) }}"
                                           class="text-indigo-600 hover:text-indigo-900 bg-indigo-50 hover:bg-indigo-100 p-2 rounded-lg transition-colors"
                                           title="ثبت ارسال">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                                            </svg>
                                        </a>
                                    @endif

                                    @if(in_array($order->warehouse_status, ['pending', 'preparing']))
                                        <form action="{{ route('orders.assign', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            <input type="hidden" name="user_id" value="{{ auth()->id() }}">
                                            <button type="submit"
                                                    class="text-purple-600 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 p-2 rounded-lg transition-colors"
                                                    title="محول به من"
                                                    onclick="return confirm('آیا از واگذاری این سفارش به خود اطمینان دارید؟')">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ سفارشی یافت نشد</p>
                                    <p class="text-sm mb-4">در حال حاضر هیچ سفارشی برای نمایش وجود ندارد</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            نمایش
                            <span class="font-medium text-gray-800">{{ $orders->firstItem() }}</span>
                            تا
                            <span class="font-medium text-gray-800">{{ $orders->lastItem() }}</span>
                            از
                            <span class="font-medium text-gray-800">{{ $orders->total() }}</span>
                            نتیجه
                        </div>

                        <div class="flex items-center gap-1">
                            <a href="{{ $orders->previousPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ $orders->onFirstPage()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </a>

                            <div class="flex items-center gap-1 mx-2">
                                @php
                                    $current = $orders->currentPage();
                                    $last = $orders->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $orders->url(1) }}"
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
                                    <a href="{{ $orders->url($i) }}"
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
                                    <a href="{{ $orders->url($last) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        {{ $last }}
                                    </a>
                                @endif
                            </div>

                            <a href="{{ $orders->nextPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ !$orders->hasMorePages()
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

    <!-- Bulk Actions Modal -->
    <div id="bulk-actions-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">عملیات گروهی</h3>
                <p class="text-sm text-gray-600 mt-1" id="selected-orders-count">بر روی 0 سفارش انتخاب شده</p>
            </div>

            <div class="p-6 space-y-4">
                <div class="space-y-3">
                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="assign_preparing" class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <span class="font-medium text-gray-800">شروع آماده‌سازی</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت به در حال آماده‌سازی</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="assign_ready" class="text-green-600 focus:ring-green-500">
                        <div>
                            <span class="font-medium text-gray-800">آماده ارسال</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت به آماده ارسال</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="assign_shipped" class="text-indigo-600 focus:ring-indigo-500">
                        <div>
                            <span class="font-medium text-gray-800">ثبت ارسال</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت به ارسال شده</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="assign_to_me" class="text-purple-600 focus:ring-purple-500">
                        <div>
                            <span class="font-medium text-gray-800">محول به من</span>
                            <p class="text-sm text-gray-600">واگذاری سفارشات به کاربر جاری</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="p-6 border-t border-gray-200 flex gap-3">
                <button type="button" id="cancel-bulk-action"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                    انصراف
                </button>
                <button type="button" id="confirm-bulk-action"
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    اجرای عملیات
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Bulk Actions Functionality
            const bulkActionsBtn = document.getElementById('bulk-actions-btn');
            const bulkActionsModal = document.getElementById('bulk-actions-modal');
            const bulkActionsInfo = document.getElementById('bulk-actions-info');
            const selectedCountSpan = document.getElementById('selected-count');
            const selectedOrdersCount = document.getElementById('selected-orders-count');
            const clearSelectionBtn = document.getElementById('clear-selection');
            const selectAllHeader = document.getElementById('select-all-header');
            const selectAll = document.getElementById('select-all');
            const orderCheckboxes = document.querySelectorAll('.order-checkbox');
            const cancelBulkAction = document.getElementById('cancel-bulk-action');
            const confirmBulkAction = document.getElementById('confirm-bulk-action');
            const bulkActionRadios = document.querySelectorAll('input[name="bulk-action"]');

            let selectedOrders = new Set();

            // Toggle filters section
            const filterToggle = document.getElementById('filter-toggle');
            const filtersSection = document.getElementById('filters-section');
            if (filterToggle && filtersSection) {
                filterToggle.addEventListener('click', function() {
                    filtersSection.classList.toggle('hidden');
                });
            }

            // Checkbox functionality
            function updateSelection() {
                selectedOrders.clear();
                orderCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        selectedOrders.add(checkbox.value);
                    }
                });

                const selectedCount = selectedOrders.size;
                selectedCountSpan.textContent = selectedCount;
                selectedOrdersCount.textContent = `بر روی ${selectedCount} سفارش انتخاب شده`;

                // Enable/disable bulk actions button
                bulkActionsBtn.disabled = selectedCount === 0;

                // Show/hide bulk actions info
                if (selectedCount > 0) {
                    bulkActionsInfo.classList.remove('hidden');
                } else {
                    bulkActionsInfo.classList.add('hidden');
                }

                // Update select all checkboxes
                const allChecked = selectedCount === orderCheckboxes.length;
                const someChecked = selectedCount > 0 && selectedCount < orderCheckboxes.length;

                selectAll.checked = allChecked;
                selectAllHeader.checked = allChecked;

                if (someChecked) {
                    selectAll.indeterminate = true;
                    selectAllHeader.indeterminate = true;
                } else {
                    selectAll.indeterminate = false;
                    selectAllHeader.indeterminate = false;
                }
            }

            // Select all functionality
            selectAllHeader.addEventListener('change', function() {
                const isChecked = this.checked;
                orderCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            selectAll.addEventListener('change', function() {
                const isChecked = this.checked;
                orderCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            // Individual checkbox functionality
            orderCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelection);
            });

            // Clear selection
            clearSelectionBtn.addEventListener('click', function() {
                orderCheckboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });
                updateSelection();
            });

            // Bulk actions modal
            bulkActionsBtn.addEventListener('click', function() {
                if (!this.disabled) {
                    bulkActionsModal.classList.remove('hidden');
                }
            });

            cancelBulkAction.addEventListener('click', function() {
                bulkActionsModal.classList.add('hidden');
                // Reset form
                bulkActionRadios.forEach(radio => radio.checked = false);
                confirmBulkAction.disabled = true;
            });

            // Bulk action selection
            bulkActionRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    confirmBulkAction.disabled = false;
                });
            });

            // Confirm bulk action
            confirmBulkAction.addEventListener('click', function() {
                const selectedAction = document.querySelector('input[name="bulk-action"]:checked');
                if (!selectedAction) return;

                const orderIds = Array.from(selectedOrders);

                // در این نسخه، عملیات گروهی را غیرفعال می‌کنیم چون route مربوطه وجود ندارد
                // در صورت نیاز می‌توانید routeهای مربوطه را اضافه کنید
                showToast('عملیات گروهی در حال حاضر در دسترس نیست. لطفا از دکمه‌های عمل فردی استفاده کنید.', 'warning');
                bulkActionsModal.classList.add('hidden');
            });

            function showToast(message, type = 'info') {
                const toast = document.createElement('div');
                toast.className = `fixed top-4 left-4 z-50 px-4 py-2 rounded-lg shadow-lg text-white ${
                    type === 'success' ? 'bg-green-500' :
                        type === 'error' ? 'bg-red-500' :
                            type === 'warning' ? 'bg-orange-500' :
                                'bg-blue-500'
                }`;
                toast.textContent = message;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }

            // Initialize selection
            updateSelection();
        });
    </script>
@endsection

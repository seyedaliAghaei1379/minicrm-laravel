@extends('layouts.sidebar')
@section('title', 'مدیریت سفارشات')
@section('page-title', 'مدیریت سفارشات')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه‌های اصلی -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">مدیریت سفارشات</h2>
                <p class="text-gray-600 mt-1">مدیریت و پیگیری سفارشات مشتریان</p>
            </div>
            <div class="flex flex-wrap gap-3 justify-end">
                <a href="{{ route('orders.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                    </svg>
                    سفارش جدید
                </a>
                <button onclick="exportOrders()"
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    خروجی Excel
                </button>
            </div>
        </div>

        <!-- کارت‌های آماری -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- کل سفارشات -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">کل سفارشات</p>
                        <h3 class="text-3xl font-bold">{{ $stats['total_orders'] ?? 0 }}</h3>
                        <p class="text-blue-100 text-xs mt-1">سفارش ثبت شده</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>همه سفارشات سیستم</span>
                </div>
            </div>

            <!-- درآمد کل -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm mb-1">درآمد کل</p>
                        <h3 class="text-3xl font-bold">{{ number_format($stats['total_revenue'] ?? 0) }}</h3>
                        <p class="text-green-100 text-xs mt-1">تومان</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-green-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>مجموع درآمد از سفارشات</span>
                </div>
            </div>

            <!-- سفارشات در انتظار -->
            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm mb-1">سفارشات در انتظار</p>
                        <h3 class="text-3xl font-bold">{{ $stats['pending_orders'] ?? 0 }}</h3>
                        <p class="text-yellow-100 text-xs mt-1">سفارش</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-yellow-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>نیازمند اقدام</span>
                </div>
            </div>

            <!-- سفارشات تکمیل شده -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all duration-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm mb-1">سفارشات تکمیل شده</p>
                        <h3 class="text-3xl font-bold">{{ $stats['completed_orders'] ?? 0 }}</h3>
                        <p class="text-purple-100 text-xs mt-1">سفارش</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-purple-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    <span>تحویل داده شده</span>
                </div>
            </div>
        </div>

        <!-- فیلترهای پیشرفته -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold text-gray-800">فیلتر و جستجو</h3>
                <button id="toggleFilters" class="text-blue-500 hover:text-blue-700 text-sm flex items-center gap-1">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                    </svg>
                    نمایش/پنهان فیلترها
                </button>
            </div>

            <form action="{{ route('orders.index') }}" method="GET" class="space-y-4" id="filtersForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- جستجو -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="شماره سفارش یا مشتری..."
                               value="{{ request('search') }}">
                    </div>

                    <!-- وضعیت سفارش -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت سفارش</label>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>در انتظار تایید</option>
                            <option value="confirmed" {{ request('status') == 'confirmed' ? 'selected' : '' }}>تایید شده</option>
                            <option value="processing" {{ request('status') == 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                            <option value="shipped" {{ request('status') == 'shipped' ? 'selected' : '' }}>ارسال شده</option>
                            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>تحویل داده شده</option>
                            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>لغو شده</option>
                        </select>
                    </div>

                    <!-- مشتری -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">مشتری</label>
                        <select name="customer_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه مشتریان</option>
                            @foreach($customers ?? [] as $customer)
                                <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- انبار -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">انبار</label>
                        <select name="warehouse_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه انبارها</option>
                            @foreach($warehouses ?? [] as $warehouse)
                                <option value="{{ $warehouse->id }}" {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                    {{ $warehouse->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <!-- فیلترهای پیشرفته (قابل پنهان‌سازی) -->
                <div id="advancedFilters" class="hidden space-y-4 pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- تاریخ از -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ از</label>
                            <input type="date" name="date_from"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   value="{{ request('date_from') }}">
                        </div>

                        <!-- تاریخ تا -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ تا</label>
                            <input type="date" name="date_to"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   value="{{ request('date_to') }}">
                        </div>

                        <!-- مرتب‌سازی -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">مرتب‌سازی بر اساس</label>
                            <select name="sort_by"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="ordered_at" {{ request('sort_by', 'ordered_at') == 'ordered_at' ? 'selected' : '' }}>تاریخ سفارش</option>
                                <option value="order_number" {{ request('sort_by') == 'order_number' ? 'selected' : '' }}>شماره سفارش</option>
                                <option value="final_price" {{ request('sort_by') == 'final_price' ? 'selected' : '' }}>مبلغ نهایی</option>
                                <option value="status" {{ request('sort_by') == 'status' ? 'selected' : '' }}>وضعیت</option>
                                <option value="created_at" {{ request('sort_by') == 'created_at' ? 'selected' : '' }}>تاریخ ایجاد</option>
                            </select>
                        </div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- جهت مرتب‌سازی -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">جهت مرتب‌سازی</label>
                            <select name="sort_dir"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="desc" {{ request('sort_dir', 'desc') == 'desc' ? 'selected' : '' }}>نزولی (جدیدترین)</option>
                                <option value="asc" {{ request('sort_dir') == 'asc' ? 'selected' : '' }}>صعودی (قدیمی‌ترین)</option>
                            </select>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های اقدام -->
                <div class="flex gap-2 justify-end pt-4">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                        </svg>
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('orders.index') }}"
                       class="bg-gray-500 hover:bg-gray-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                        </svg>
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- جدول سفارشات -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h3 class="text-lg font-semibold text-gray-800">لیست سفارشات</h3>

                <div class="flex items-center gap-3 text-sm">
                    <span class="text-gray-600">
                        نمایش {{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }} از {{ $orders->total() }} نتیجه
                    </span>
                    <select id="perPage" class="border border-gray-300 rounded-lg px-3 py-1">
                        <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15 در صفحه</option>
                        <option value="30" {{ request('per_page') == 30 ? 'selected' : '' }}>30 در صفحه</option>
                        <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50 در صفحه</option>
                        <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100 در صفحه</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-full" id="orders-table">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" onclick="sortTable(0)">
                            شماره سفارش
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" onclick="sortTable(1)">
                            مشتری
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" onclick="sortTable(2)">
                            انبار
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" onclick="sortTable(3)">
                            مبلغ نهایی
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" onclick="sortTable(4)">
                            وضعیت سفارش
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" onclick="sortTable(5)">
                            وضعیت انبار
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider cursor-pointer" onclick="sortTable(6)">
                            تاریخ سفارش
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            عملیات
                        </th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- شماره سفارش -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="text-blue-600 hover:text-blue-800 font-mono text-sm font-medium flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                    </svg>
                                    {{ $order->order_number }}
                                </a>
                            </td>

                            <!-- اطلاعات مشتری -->
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $order->customer->name ?? 'نامشخص' }}</div>
                                        @if($order->customer->phone ?? false)
                                            <div class="text-sm text-gray-500">{{ $order->customer->phone }}</div>
                                        @endif
                                    </div>
                                </div>
                            </td>

                            <!-- انبار -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $order->warehouse->name ?? 'نامشخص' }}</div>
                                <div class="text-xs text-gray-500">انبار</div>
                            </td>

                            <!-- مبلغ نهایی -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-semibold text-gray-900">
                                    {{ number_format($order->final_price) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- وضعیت سفارش -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => 'yellow',
                                        'confirmed' => 'blue',
                                        'processing' => 'purple',
                                        'shipped' => 'indigo',
                                        'delivered' => 'green',
                                        'cancelled' => 'red'
                                    ];
                                    $statusTexts = [
                                        'pending' => 'در انتظار تایید',
                                        'confirmed' => 'تایید شده',
                                        'processing' => 'در حال پردازش',
                                        'shipped' => 'ارسال شده',
                                        'delivered' => 'تحویل داده شده',
                                        'cancelled' => 'لغو شده'
                                    ];
                                    $color = $statusColors[$order->status] ?? 'gray';
                                    $text = $statusTexts[$order->status] ?? 'نامشخص';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $color }}-100 text-{{ $color }}-800">
                                    {{ $text }}
                                </span>
                            </td>

                            <!-- وضعیت انبار -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $warehouseStatusColors = [
                                        'pending' => 'yellow',
                                        'preparing' => 'blue',
                                        'ready_to_ship' => 'purple',
                                        'shipped' => 'indigo',
                                        'delivered' => 'green',
                                        'cancelled' => 'red'
                                    ];
                                    $warehouseStatusTexts = [
                                        'pending' => 'در انتظار',
                                        'preparing' => 'در حال آماده‌سازی',
                                        'ready_to_ship' => 'آماده ارسال',
                                        'shipped' => 'ارسال شده',
                                        'delivered' => 'تحویل داده شده',
                                        'cancelled' => 'لغو شده'
                                    ];
                                    $wColor = $warehouseStatusColors[$order->warehouse_status] ?? 'gray';
                                    $wText = $warehouseStatusTexts[$order->warehouse_status] ?? 'نامشخص';
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $wColor }}-100 text-{{ $wColor }}-800">
                                    {{ $wText }}
                                </span>
                            </td>

                            <!-- تاریخ -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                <div>{{ $order->ordered_at->format('Y/m/d') }}</div>
                                <div class="text-xs text-gray-500">{{ $order->ordered_at->format('H:i') }}</div>
                            </td>

                            <!-- عملیات -->
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <!-- مشاهده -->
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده جزئیات">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                    </a>

                                    <!-- ویرایش - فقط برای سفارشات pending -->
                                    @if($order->status === 'pending')
                                        <a href="{{ route('orders.edit', $order->id) }}"
                                           class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors"
                                           title="ویرایش">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                            </svg>
                                        </a>
                                    @endif

                                    <!-- چاپ فاکتور -->
                                    <a href="{{ route('orders.print', $order->id) }}" target="_blank"
                                       class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 p-2 rounded-lg transition-colors"
                                       title="چاپ فاکتور">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                                        </svg>
                                    </a>

                                    <!-- منو اقدامات سریع -->
                                    <div class="relative group">
                                        <button class="text-gray-600 hover:text-gray-900 bg-gray-50 hover:bg-gray-100 p-2 rounded-lg transition-colors"
                                                title="اقدامات بیشتر">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h.01M12 12h.01M19 12h.01M6 12a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0zm7 0a1 1 0 11-2 0 1 1 0 012 0z"/>
                                            </svg>
                                        </button>

                                        <div class="absolute left-0 mt-2 w-48 bg-white rounded-lg shadow-lg border border-gray-200 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 z-10">
                                            <div class="py-1 z-50">
                                                <!-- تایید سفارش -->
                                                @if($order->status === 'pending')
                                                    <form action="{{ route('orders.confirm', $order->id) }}" method="POST" class="block">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full text-right px-4 py-2 text-sm text-red-700 hover:bg-red-100 transition-colors"
                                                                onclick="return confirm('آیا از تایید این سفارش اطمینان دارید؟')">
                                                            تایید سفارش
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- لغو سفارش -->
                                                @if(in_array($order->status, ['confirmed', 'processing', 'preparing']))
                                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="block">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full text-right px-4 py-2 text-sm text-red-700 hover:bg-red-100 transition-colors"
                                                                onclick="return confirm('آیا از لغو این سفارش اطمینان دارید؟')">
                                                            لغو سفارش
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- ارسال سفارش -->
                                                @if($order->warehouse_status === 'ready_to_ship')
                                                    <form action="{{ route('orders.ship', $order->id) }}" method="POST" class="block">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full text-right px-4 py-2 text-sm text-blue-700 hover:bg-blue-100 transition-colors"
                                                                onclick="return confirm('آیا از ارسال این سفارش اطمینان دارید؟')">
                                                            ثبت ارسال
                                                        </button>
                                                    </form>
                                                @endif
                                            </div>
                                        </div>
                                    </div>

                                    <!-- حذف - فقط برای سفارشات pending -->
                                    @if($order->status === 'pending')
                                        <form action="{{ route('orders.destroy', $order->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors"
                                                    onclick="return confirm('آیا از حذف این سفارش اطمینان دارید؟')"
                                                    title="حذف">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ سفارشی یافت نشد</p>
                                    <p class="text-sm mb-4">می‌توانید اولین سفارش را ایجاد کنید</p>
                                    <a href="{{ route('orders.create') }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                        </svg>
                                        ایجاد سفارش جدید
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            @if($orders->hasPages())
                <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
                    <div class="flex flex-col sm:flex-row justify-between items-center gap-4">
                        <div class="text-sm text-gray-700">
                            نمایش {{ $orders->firstItem() }} تا {{ $orders->lastItem() }} از {{ $orders->total() }} نتیجه
                        </div>
                        <div class="flex gap-2">
                            {{ $orders->links() }}
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // نمایش/پنهان فیلترهای پیشرفته
            const toggleFilters = document.getElementById('toggleFilters');
            const advancedFilters = document.getElementById('advancedFilters');

            if (toggleFilters && advancedFilters) {
                toggleFilters.addEventListener('click', function() {
                    advancedFilters.classList.toggle('hidden');
                });
            }

            // تغییر تعداد آیتم در صفحه
            const perPageSelect = document.getElementById('perPage');
            if (perPageSelect) {
                perPageSelect.addEventListener('change', function() {
                    const url = new URL(window.location.href);
                    url.searchParams.set('per_page', this.value);
                    window.location.href = url.toString();
                });
            }

            // تابع خروجی Excel
            window.exportOrders = function() {
                // این تابع می‌تواند با AJAX به کنترلر متصل شود
                alert('قابلیت خروجی Excel به زودی اضافه خواهد شد');
            };
        });
    </script>
@endsection

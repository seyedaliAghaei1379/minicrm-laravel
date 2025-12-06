@extends('layouts.sidebar')
@section('title', 'مدیریت سفارشات')
@section('page-title', 'مدیریت سفارشات')

@push('styles')
    <style>
        .status-badge {
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            font-size: 0.75rem;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 0.25rem;
        }

        .warehouse-orders-badge {
            position: absolute;
            top: -8px;
            right: -8px;
            background-color: #ef4444;
            color: white;
            border-radius: 50%;
            width: 20px;
            height: 20px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 0.75rem;
            font-weight: bold;
        }

        .sortable-header:hover {
            background-color: #f3f4f6;
        }

        .persian-datepicker-container {
            z-index: 9999 !important;
        }

        .datepicker-input-icon {
            cursor: pointer;
            pointer-events: all;
        }
    </style>
@endpush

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

                <!-- دکمه سفارشات انبار -->
                <a href="{{ route('warehouse.orders') }}"
                   class="relative bg-orange-500 hover:bg-orange-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    سفارشات انبار
                    @if($warehousePendingCount ?? 0 > 0)
                        <span class="warehouse-orders-badge">{{ $warehousePendingCount }}</span>
                    @endif
                </a>

                <button onclick="exportOrders()"
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    خروجی Excel
                </button>

                <!-- دکمه گزارشات پیشرفته -->
                <a href="{{ route('reports.sales') }}"
                   class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                    </svg>
                    گزارشات
                </a>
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
                <h3 class="text-lg font-semibold text-gray-800">فیلتر و جستجوی پیشرفته</h3>
                <div class="flex gap-2">
                    <button id="toggleFilters" class="text-blue-500 hover:text-blue-700 text-sm flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"/>
                        </svg>
                        نمایش/پنهان فیلترها
                    </button>
                    <button type="button" onclick="resetFilters()" class="text-gray-500 hover:text-gray-700 text-sm flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                        </svg>
                        پاک کردن همه
                    </button>
                </div>
            </div>

            <form action="{{ route('orders.index') }}" method="GET" class="space-y-4" id="filtersForm">
                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                    <!-- جستجوی سریع -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">جستجوی سریع</label>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="شماره سفارش، مشتری، تلفن..."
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
                            <option value="returned" {{ request('status') == 'returned' ? 'selected' : '' }}>مرجوع شده</option>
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
                                    {{ $customer->name }} - {{ $customer->mobile ?? '' }}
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
                <div id="advancedFilters" class="space-y-4 pt-4 border-t border-gray-200">
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <!-- تاریخ سفارش از (شمسی) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ سفارش از (شمسی)</label>
                            <div class="relative">
                                <input type="text"
                                       name="date_from_jalali"
                                       id="date_from_jalali"
                                       class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="1402/01/01"
                                       autocomplete="off"
                                       value="{{ request('date_from_jalali') }}">
                                <div class="absolute left-2 top-1/2 -translate-y-1/2">
                                    <svg class="w-5 h-5 text-gray-400 cursor-pointer datepicker-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- تاریخ سفارش تا (شمسی) -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ سفارش تا (شمسی)</label>
                            <div class="relative">
                                <input type="text"
                                       name="date_to_jalali"
                                       id="date_to_jalali"
                                       class="w-full px-3 py-2 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       placeholder="1402/01/01"
                                       autocomplete="off"
                                       value="{{ request('date_to_jalali') }}">
                                <div class="absolute left-2 top-1/2 -translate-y-1/2">
                                    <svg class="w-5 h-5 text-gray-400 cursor-pointer datepicker-input-icon" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                </div>
                            </div>
                        </div>

                        <!-- مبلغ سفارش -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">مبلغ سفارش</label>
                            <select name="amount_filter"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">همه مقادیر</option>
                                <option value="lt_1000000" {{ request('amount_filter') == 'lt_1000000' ? 'selected' : '' }}>کمتر از ۱,۰۰۰,۰۰۰ تومان</option>
                                <option value="1000000_5000000" {{ request('amount_filter') == '1000000_5000000' ? 'selected' : '' }}>بین ۱ تا ۵ میلیون</option>
                                <option value="gt_5000000" {{ request('amount_filter') == 'gt_5000000' ? 'selected' : '' }}>بیشتر از ۵ میلیون</option>
                            </select>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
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

                    <!-- فیلترهای وضعیت انبار -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- وضعیت انبار -->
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

                        <!-- نوع پرداخت -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">نوع پرداخت</label>
                            <select name="payment_type"
                                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="">همه انواع</option>
                                <option value="cash" {{ request('payment_type') == 'cash' ? 'selected' : '' }}>نقدی</option>
                                <option value="credit" {{ request('payment_type') == 'credit' ? 'selected' : '' }}>اعتباری</option>
                                <option value="installment" {{ request('payment_type') == 'installment' ? 'selected' : '' }}>اقساطی</option>
                                <option value="online" {{ request('payment_type') == 'online' ? 'selected' : '' }}>آنلاین</option>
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
                        بازنشانی
                    </a>
                </div>
            </form>
        </div>

        <!-- تب‌های فیلتر سریع -->
        <div class="bg-white rounded-xl shadow-lg p-4">
            <div class="flex flex-wrap gap-2">
                <a href="{{ route('orders.index', ['status' => 'pending']) }}"
                   class="px-4 py-2 rounded-lg {{ request('status') == 'pending' ? 'bg-yellow-100 text-yellow-800 border border-yellow-300' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    در انتظار تایید ({{ $stats['pending_orders'] ?? 0 }})
                </a>
                <a href="{{ route('orders.index', ['status' => 'confirmed']) }}"
                   class="px-4 py-2 rounded-lg {{ request('status') == 'confirmed' ? 'bg-blue-100 text-blue-800 border border-blue-300' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    تایید شده ({{ $stats['confirmed_orders'] ?? 0 }})
                </a>
                <a href="{{ route('orders.index', ['status' => 'processing']) }}"
                   class="px-4 py-2 rounded-lg {{ request('status') == 'processing' ? 'bg-purple-100 text-purple-800 border border-purple-300' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    در حال پردازش ({{ $stats['processing_orders'] ?? 0 }})
                </a>
                <a href="{{ route('orders.index', ['status' => 'shipped']) }}"
                   class="px-4 py-2 rounded-lg {{ request('status') == 'shipped' ? 'bg-indigo-100 text-indigo-800 border border-indigo-300' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    ارسال شده ({{ $stats['shipped_orders'] ?? 0 }})
                </a>
                <a href="{{ route('orders.index', ['status' => 'delivered']) }}"
                   class="px-4 py-2 rounded-lg {{ request('status') == 'delivered' ? 'bg-green-100 text-green-800 border border-green-300' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    تحویل داده شده ({{ $stats['completed_orders'] ?? 0 }})
                </a>
                <a href="{{ route('orders.index', ['warehouse_status' => 'ready_to_ship']) }}"
                   class="px-4 py-2 rounded-lg {{ request('warehouse_status') == 'ready_to_ship' ? 'bg-orange-100 text-orange-800 border border-orange-300' : 'bg-gray-100 text-gray-700 hover:bg-gray-200' }}">
                    آماده ارسال
                </a>
            </div>
        </div>

        <!-- جدول سفارشات -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4">
                <h3 class="text-lg font-semibold text-gray-800">لیست سفارشات</h3>

                <div class="flex items-center gap-3 text-sm">
                    <span class="text-gray-600">
                        نمایش {{ $orders->firstItem() ?? 0 }} - {{ $orders->lastItem() ?? 0 }} از {{ $orders->total() }} نتیجه
                    </span>
                    <select id="perPage" class="border border-gray-300 rounded-lg px-3 py-1 focus:outline-none focus:ring-2 focus:ring-blue-500">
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
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sortable-header">
                            شماره سفارش
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sortable-header">
                            مشتری
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sortable-header">
                            انبار
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sortable-header">
                            مبلغ نهایی
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sortable-header">
                            وضعیت سفارش
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sortable-header">
                            وضعیت انبار
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider sortable-header">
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
                                <div class="flex items-center gap-2">
                                    <a href="{{ route('orders.show', $order->id) }}"
                                       class="text-blue-600 hover:text-blue-800 font-mono text-sm font-medium flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                        </svg>
                                        {{ $order->order_number }}
                                    </a>
                                    @if($order->has_unread_notifications ?? false)
                                        <span class="w-2 h-2 bg-red-500 rounded-full" title="اعلان‌های خوانده نشده"></span>
                                    @endif
                                </div>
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
                                        <div class="text-xs text-gray-400">{{ $order->customer->mobile ?? '' }}</div>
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
                                @if($order->payment_type)
                                    <div class="text-xs mt-1">
                                        <span class="px-2 py-1 bg-gray-100 rounded">{{ $order->payment_type_label }}</span>
                                    </div>
                                @endif
                            </td>

                            <!-- وضعیت سفارش -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $statusColors = [
                                        'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => '⏳'],
                                        'confirmed' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'icon' => '✅'],
                                        'processing' => ['bg' => 'bg-purple-100', 'text' => 'text-purple-800', 'icon' => '🔄'],
                                        'shipped' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-800', 'icon' => '🚚'],
                                        'delivered' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'icon' => '📦'],
                                        'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => '❌'],
                                        'returned' => ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'icon' => '↩️']
                                    ];
                                    $statusTexts = [
                                        'pending' => 'در انتظار تایید',
                                        'confirmed' => 'تایید شده',
                                        'processing' => 'در حال پردازش',
                                        'shipped' => 'ارسال شده',
                                        'delivered' => 'تحویل داده شده',
                                        'cancelled' => 'لغو شده',
                                        'returned' => 'مرجوع شده'
                                    ];
                                    $status = $statusColors[$order->status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'icon' => '❓'];
                                    $text = $statusTexts[$order->status] ?? 'نامشخص';
                                @endphp
                                <span class="status-badge {{ $status['bg'] }} {{ $status['text'] }}">
                                    <span>{{ $status['icon'] }}</span>
                                    {{ $text }}
                                </span>
                            </td>

                            <!-- وضعیت انبار -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $warehouseStatusColors = [
                                        'pending' => ['bg' => 'bg-yellow-100', 'text' => 'text-yellow-800', 'icon' => '⏳'],
                                        'preparing' => ['bg' => 'bg-blue-100', 'text' => 'text-blue-800', 'icon' => '📝'],
                                        'ready_to_ship' => ['bg' => 'bg-orange-100', 'text' => 'text-orange-800', 'icon' => '📦'],
                                        'shipped' => ['bg' => 'bg-indigo-100', 'text' => 'text-indigo-800', 'icon' => '🚚'],
                                        'delivered' => ['bg' => 'bg-green-100', 'text' => 'text-green-800', 'icon' => '✅'],
                                        'cancelled' => ['bg' => 'bg-red-100', 'text' => 'text-red-800', 'icon' => '❌']
                                    ];
                                    $warehouseStatusTexts = [
                                        'pending' => 'در انتظار',
                                        'preparing' => 'در حال آماده‌سازی',
                                        'ready_to_ship' => 'آماده ارسال',
                                        'shipped' => 'ارسال شده',
                                        'delivered' => 'تحویل داده شده',
                                        'cancelled' => 'لغو شده'
                                    ];
                                    $wStatus = $warehouseStatusColors[$order->warehouse_status] ?? ['bg' => 'bg-gray-100', 'text' => 'text-gray-800', 'icon' => '❓'];
                                    $wText = $warehouseStatusTexts[$order->warehouse_status] ?? 'نامشخص';
                                @endphp
                                <span class="status-badge {{ $wStatus['bg'] }} {{ $wStatus['text'] }}">
                                    <span>{{ $wStatus['icon'] }}</span>
                                    {{ $wText }}
                                </span>
                            </td>

                            <!-- تاریخ (شمسی و میلادی) -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900" title="شمسی">
                                    <span class="font-medium">{{ $order->ordered_at_jalali ?? $order->ordered_at->toJalali()->format('Y/m/d') }}</span>
                                </div>
                                <div class="text-xs text-gray-500">
                                    <span title="میلادی">{{ $order->ordered_at->format('Y/m/d') }}</span>
                                </div>
                                <div class="text-xs text-gray-400">
                                    {{ $order->ordered_at->format('H:i') }}
                                </div>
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
                                                                class="w-full text-right px-4 py-2 text-sm text-blue-700 hover:bg-blue-50 transition-colors flex items-center gap-2"
                                                                onclick="return confirm('آیا از تایید این سفارش اطمینان دارید؟')">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                            </svg>
                                                            تایید سفارش
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- آماده‌سازی در انبار -->
                                                @if($order->warehouse_status === 'pending' && in_array($order->status, ['confirmed', 'processing']))
                                                    <a href="{{ route('orders.prepare-form', $order->id) }}"
                                                       class="block w-full text-right px-4 py-2 text-sm text-purple-700 hover:bg-purple-50 transition-colors flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                        </svg>
                                                        آماده‌سازی در انبار
                                                    </a>
                                                @endif

                                                <!-- ارسال سفارش -->
                                                @if($order->warehouse_status === 'ready_to_ship')
                                                    <a href="{{ route('orders.ship-form', $order->id) }}"
                                                       class="block w-full text-right px-4 py-2 text-sm text-indigo-700 hover:bg-indigo-50 transition-colors flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                                        </svg>
                                                        ارسال سفارش
                                                    </a>
                                                @endif

                                                <!-- تحویل سفارش -->
                                                @if($order->status === 'shipped' && $order->warehouse_status === 'shipped')
                                                    <form action="{{ route('orders.deliver', $order->id) }}" method="POST" class="block">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full text-right px-4 py-2 text-sm text-green-700 hover:bg-green-50 transition-colors flex items-center gap-2"
                                                                onclick="return confirm('آیا از تحویل این سفارش اطمینان دارید؟')">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                            </svg>
                                                            تحویل سفارش
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- لغو سفارش -->
                                                @if(in_array($order->status, ['pending', 'confirmed', 'processing']))
                                                    <form action="{{ route('orders.cancel', $order->id) }}" method="POST" class="block">
                                                        @csrf
                                                        <button type="submit"
                                                                class="w-full text-right px-4 py-2 text-sm text-red-700 hover:bg-red-50 transition-colors flex items-center gap-2"
                                                                onclick="return confirm('آیا از لغو این سفارش اطمینان دارید؟ این عمل قابل بازگشت نیست.')">
                                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                                                            </svg>
                                                            لغو سفارش
                                                        </button>
                                                    </form>
                                                @endif

                                                <!-- مرجوعی -->
                                                @if($order->status === 'delivered')
                                                    <a href="{{ route('orders.return-form', $order->id) }}"
                                                       class="block w-full text-right px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors flex items-center gap-2">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h10a8 8 0 018 8v2M3 10l6 6m-6-6l6-6"/>
                                                        </svg>
                                                        ثبت مرجوعی
                                                    </a>
                                                @endif

                                                <!-- مشاهده تاریخچه -->
                                                <a href="{{ route('orders.status-history', $order->id) }}"
                                                   class="block w-full text-right px-4 py-2 text-sm text-gray-700 hover:bg-gray-50 transition-colors flex items-center gap-2">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                                    </svg>
                                                    مشاهده تاریخچه
                                                </a>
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
                                                    onclick="return confirm('آیا از حذف این سفارش اطمینان دارید؟ این عمل قابل بازگشت نیست.')"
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
                                    <p class="text-sm mb-4">با استفاده از فیلترهای بالا سفارشات مورد نظر خود را پیدا کنید</p>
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

        <!-- خلاصه اطلاعات -->
        @if(!empty($summary))
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">خلاصه اطلاعات</h3>
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                    <div class="text-center">
                        <div class="text-2xl font-bold text-blue-600">{{ $summary['total_orders'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600">تعداد سفارشات</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-green-600">{{ number_format($summary['total_revenue'] ?? 0) }}</div>
                        <div class="text-sm text-gray-600">مجموع مبلغ (تومان)</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-purple-600">{{ $summary['avg_order_value'] ? number_format($summary['avg_order_value']) : 0 }}</div>
                        <div class="text-sm text-gray-600">میانگین هر سفارش</div>
                    </div>
                    <div class="text-center">
                        <div class="text-2xl font-bold text-orange-600">{{ $summary['unique_customers'] ?? 0 }}</div>
                        <div class="text-sm text-gray-600">مشتریان منحصر بفرد</div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                // نمایش/پنهان فیلترهای پیشرفته
                const toggleFilters = document.getElementById('toggleFilters');
                const advancedFilters = document.getElementById('advancedFilters');

                if (toggleFilters && advancedFilters) {
                    // نمایش/مخفی کردن فیلترهای پیشرفته با انیمیشن
                    toggleFilters.addEventListener('click', function(e) {
                        e.preventDefault();
                        advancedFilters.classList.toggle('hidden');

                        // تغییر آیکون
                        const icon = this.querySelector('svg');
                        if (advancedFilters.classList.contains('hidden')) {
                            this.innerHTML = `
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                            </svg>
                            نمایش فیلترها
                        `;
                        } else {
                            this.innerHTML = `
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                            </svg>
                            پنهان فیلترها
                        `;
                        }
                    });

                    // اگر فیلتری فعال باشد، بخش پیشرفته را نشان بده
                    const urlParams = new URLSearchParams(window.location.search);
                    const hasAdvancedFilters = ['date_from_jalali', 'date_to_jalali', 'amount_filter', 'warehouse_status', 'payment_type']
                        .some(param => urlParams.has(param));

                    if (hasAdvancedFilters) {
                        advancedFilters.classList.remove('hidden');
                        toggleFilters.innerHTML = `
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"/>
                        </svg>
                        پنهان فیلترها
                    `;
                    }
                }

                // تغییر تعداد آیتم در صفحه
                const perPageSelect = document.getElementById('perPage');
                if (perPageSelect) {
                    perPageSelect.addEventListener('change', function() {
                        const url = new URL(window.location.href);
                        url.searchParams.set('per_page', this.value);
                        url.searchParams.set('page', 1); // بازگشت به صفحه اول
                        window.location.href = url.toString();
                    });
                }

                // فعال کردن تاریخ‌شکن‌های شمسی
                initPersianDatepickers();

                // مرتب‌سازی جدول
                initTableSorting();

                // اعتبارسنجی تاریخ‌ها
                initDateValidation();

                // تنظیمات پیشفرض برای datepicker
                $.fn.persianDatepicker.defaults = {
                    format: 'YYYY/MM/DD',
                    autoClose: true,
                    initialValue: false,
                    calendar: {
                        persian: {
                            locale: 'fa',
                            showHint: true
                        }
                    },
                    navigator: {
                        enabled: true,
                        scroll: {
                            enabled: true
                        }
                    },
                    toolbox: {
                        enabled: true,
                        calendarSwitch: {
                            enabled: false
                        },
                        todayButton: {
                            enabled: true,
                            text: {
                                fa: 'امروز'
                            }
                        },
                        submitButton: {
                            enabled: true,
                            text: {
                                fa: 'تایید'
                            }
                        }
                    },
                    timePicker: {
                        enabled: false
                    },
                    observer: true
                };

                // تابع برای پاک کردن همه فیلترها
                window.resetFilters = function() {
                    if (confirm('آیا از پاک کردن همه فیلترها اطمینان دارید؟')) {
                        window.location.href = "{{ route('orders.index') }}";
                    }
                };
            });

            // تابع فعال‌سازی تاریخ‌شکن‌های شمسی
            function initPersianDatepickers() {
                // تاریخ از
                $('#date_from_jalali').persianDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValue: false,
                    autoClose: true,
                    calendar: {
                        persian: {
                            locale: 'fa',
                            showHint: true
                        }
                    },
                    navigator: {
                        enabled: true,
                        scroll: {
                            enabled: true
                        }
                    },
                    toolbox: {
                        enabled: true,
                        calendarSwitch: {
                            enabled: false
                        },
                        todayButton: {
                            enabled: true,
                            text: {
                                fa: 'امروز'
                            }
                        },
                        submitButton: {
                            enabled: true,
                            text: {
                                fa: 'تایید'
                            }
                        }
                    },
                    timePicker: {
                        enabled: false
                    },
                    observer: true,
                    onSelect: function(unixDate) {
                        const selectedDate = $(this).val();
                        $('#date_from_jalali').val(selectedDate);

                        // اگر تاریخ تا مشخص نشده، آن را برابر تاریخ از قرار بده
                        if (!$('#date_to_jalali').val()) {
                            $('#date_to_jalali').val(selectedDate);
                        }
                    }
                });

                // تاریخ تا
                $('#date_to_jalali').persianDatepicker({
                    format: 'YYYY/MM/DD',
                    initialValue: false,
                    autoClose: true,
                    calendar: {
                        persian: {
                            locale: 'fa',
                            showHint: true
                        }
                    },
                    navigator: {
                        enabled: true,
                        scroll: {
                            enabled: true
                        }
                    },
                    toolbox: {
                        enabled: true,
                        calendarSwitch: {
                            enabled: false
                        },
                        todayButton: {
                            enabled: true,
                            text: {
                                fa: 'امروز'
                            }
                        },
                        submitButton: {
                            enabled: true,
                            text: {
                                fa: 'تایید'
                            }
                        }
                    },
                    timePicker: {
                        enabled: false
                    },
                    observer: true,
                    onSelect: function(unixDate) {
                        const selectedDate = $(this).val();
                        $('#date_to_jalali').val(selectedDate);
                    }
                });
            }

            // تابع اعتبارسنجی تاریخ‌ها
            function initDateValidation() {
                const form = document.getElementById('filtersForm');

                form.addEventListener('submit', function(e) {
                    const dateFrom = $('#date_from_jalali').val();
                    const dateTo = $('#date_to_jalali').val();

                    if (dateFrom && dateTo) {
                        // تبدیل تاریخ‌های شمسی به میلادی برای مقایسه
                        const fromDate = new persianDate(dateFrom).toCalendar('gregorian');
                        const toDate = new persianDate(dateTo).toCalendar('gregorian');

                        if (fromDate > toDate) {
                            e.preventDefault();
                            alert('تاریخ "از" نمی‌تواند بزرگتر از تاریخ "تا" باشد.');
                            $('#date_from_jalali').focus();
                            return false;
                        }
                    }

                    // اضافه کردن پارامترهای تاریخ میلادی به فرم (در صورت نیاز به ذخیره در دیتابیس)
                    if (dateFrom) {
                        const miladiFrom = new persianDate(dateFrom).toCalendar('gregorian');
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'date_from';
                        hiddenInput.value = miladiFrom.format('YYYY-MM-DD');
                        form.appendChild(hiddenInput);
                    }

                    if (dateTo) {
                        const miladiTo = new persianDate(dateTo).toCalendar('gregorian');
                        const hiddenInput = document.createElement('input');
                        hiddenInput.type = 'hidden';
                        hiddenInput.name = 'date_to';
                        hiddenInput.value = miladiTo.format('YYYY-MM-DD');
                        form.appendChild(hiddenInput);
                    }
                });
            }

            // تابع مرتب‌سازی جدول
            function initTableSorting() {
                const headers = document.querySelectorAll('.sortable-header');

                headers.forEach((header, index) => {
                    header.addEventListener('click', function() {
                        const currentSort = new URLSearchParams(window.location.search).get('sort_by');
                        const currentDir = new URLSearchParams(window.location.search).get('sort_dir') || 'desc';

                        let sortBy = '';
                        let sortDir = 'asc';

                        // تعیین فیلد مرتب‌سازی بر اساس ایندکس ستون
                        switch(index) {
                            case 0: sortBy = 'order_number'; break;
                            case 1: sortBy = 'customer_id'; break;
                            case 2: sortBy = 'warehouse_id'; break;
                            case 3: sortBy = 'final_price'; break;
                            case 4: sortBy = 'status'; break;
                            case 5: sortBy = 'warehouse_status'; break;
                            case 6: sortBy = 'ordered_at'; break;
                        }

                        // اگر قبلاً بر اساس همین فیلد مرتب شده بود، جهت را تغییر بده
                        if (currentSort === sortBy) {
                            sortDir = currentDir === 'asc' ? 'desc' : 'asc';
                        }

                        const url = new URL(window.location.href);
                        url.searchParams.set('sort_by', sortBy);
                        url.searchParams.set('sort_dir', sortDir);
                        window.location.href = url.toString();
                    });
                });
            }

            // تابع خروجی Excel
            window.exportOrders = function() {
                // ساخت URL با پارامترهای فعلی
                const currentUrl = new URL(window.location.href);
                currentUrl.searchParams.set('export', 'excel');

                // نمایش پیام در حال پردازش
                Swal.fire({
                    title: 'در حال آماده‌سازی فایل',
                    text: 'لطفاً کمی صبر کنید...',
                    allowOutsideClick: false,
                    didOpen: () => {
                        Swal.showLoading();
                    }
                });

                // درخواست به سرور برای تولید فایل Excel
                fetch(currentUrl.toString(), {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest',
                        'Accept': 'application/json'
                    }
                })
                    .then(response => {
                        if (!response.ok) {
                            throw new Error('خطا در دریافت فایل');
                        }
                        return response.blob();
                    })
                    .then(blob => {
                        Swal.close();

                        // ایجاد لینک برای دانلود فایل
                        const url = window.URL.createObjectURL(blob);
                        const a = document.createElement('a');
                        a.style.display = 'none';
                        a.href = url;
                        a.download = `سفارشات_${new persianDate().format('YYYY-MM-DD_HH-mm')}.xlsx`;
                        document.body.appendChild(a);
                        a.click();
                        window.URL.revokeObjectURL(url);
                    })
                    .catch(error => {
                        Swal.fire({
                            icon: 'error',
                            title: 'خطا',
                            text: 'خطا در تولید فایل Excel: ' + error.message
                        });
                    });
            };

            // تابع برای ارسال اعلان
            function sendNotification(orderId) {
                Swal.fire({
                    title: 'ارسال اعلان',
                    input: 'select',
                    inputOptions: {
                        'sms': 'پیامک',
                        'email': 'ایمیل',
                        'both': 'هر دو'
                    },
                    inputPlaceholder: 'نوع اعلان را انتخاب کنید',
                    showCancelButton: true,
                    confirmButtonText: 'ارسال',
                    cancelButtonText: 'انصراف',
                    showLoaderOnConfirm: true,
                    preConfirm: (type) => {
                        if (!type) {
                            Swal.showValidationMessage('لطفاً نوع اعلان را انتخاب کنید');
                            return false;
                        }

                        return fetch(`/orders/${orderId}/send-notification`, {
                            method: 'POST',
                            headers: {
                                'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                                'Content-Type': 'application/json'
                            },
                            body: JSON.stringify({ type: type })
                        })
                            .then(response => {
                                if (!response.ok) {
                                    throw new Error('خطا در ارسال اعلان');
                                }
                                return response.json();
                            })
                            .catch(error => {
                                Swal.showValidationMessage(`خطا: ${error.message}`);
                            });
                    },
                    allowOutsideClick: () => !Swal.isLoading()
                }).then((result) => {
                    if (result.isConfirmed && result.value) {
                        Swal.fire({
                            icon: 'success',
                            title: 'اعلان ارسال شد',
                            text: 'اعلان با موفقیت ارسال گردید.'
                        });
                    }
                });
            }

            // تابع برای مشاهده سریع جزئیات سفارش
            function quickView(orderId) {
                // اینجا می‌توانید modal یا popup برای نمایش سریع سفارش ایجاد کنید
                fetch(`/orders/${orderId}/quick-view`, {
                    headers: {
                        'X-Requested-With': 'XMLHttpRequest'
                    }
                })
                    .then(response => response.text())
                    .then(html => {
                        // نمایش modal با جزئیات سفارش
                        Swal.fire({
                            title: 'جزئیات سفارش',
                            html: html,
                            width: '800px',
                            showCloseButton: true,
                            showConfirmButton: false
                        });
                    });
            }
        </script>
    @endpush
@endsection

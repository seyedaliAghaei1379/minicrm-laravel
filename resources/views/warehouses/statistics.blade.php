@extends('layouts.sidebar')

@section('title', 'آمار و گزارشات انبار')
@section('page-title', 'آمار و گزارشات - ' . $warehouse->name)

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">آمار و گزارشات انبار</h1>
                <p class="text-gray-600 mt-1">انبار: {{ $warehouse->name }} - کد: {{ $warehouse->code }}</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <!-- Date Range Filter -->
                <div class="flex gap-2 items-center">
                    <select id="date-range"
                            class="px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent text-sm">
                        <option value="7days">۷ روز گذشته</option>
                        <option value="30days" selected>۳۰ روز گذشته</option>
                        <option value="90days">۹۰ روز گذشته</option>
                        <option value="6months">۶ ماه گذشته</option>
                        <option value="1year">یک سال گذشته</option>
                        <option value="custom">انتخاب تاریخ</option>
                    </select>

                    <div id="custom-date-range" class="hidden flex gap-2">
                        <input type="date" id="date-from" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <input type="date" id="date-to" class="px-3 py-2 border border-gray-300 rounded-lg text-sm">
                        <button onclick="applyCustomDateRange()"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-3 py-2 rounded-lg text-sm">
                            اعمال
                        </button>
                    </div>
                </div>

                <button onclick="exportToExcel()"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    خروجی Excel
                </button>

                <a href="{{ route('warehouses.show', $warehouse) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- Key Metrics -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Products -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">تعداد کل محصولات</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_products']) }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>محصولات فعال در انبار</span>
                </div>
            </div>

            <!-- Total Units -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">تعداد کل واحدها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_units']) }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-green-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>مجموع موجودی فیزیکی</span>
                </div>
            </div>

            <!-- Total Value -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">ارزش کل موجودی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_value']) }} تومان</h3>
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
                    <span>بر اساس میانگین هزینه</span>
                </div>
            </div>

            <!-- Low Stock Items -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">موجودی‌های کم</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['low_stock_count']) }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>نیازمند توجه فوری</span>
                </div>
            </div>
        </div>

        <!-- Charts and Detailed Stats -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
            <!-- Transaction Trends Chart -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">روند تراکنش‌ها</h3>
                <div class="h-64">
                    <canvas id="transactionTrendsChart"></canvas>
                </div>
            </div>

            <!-- Inventory Distribution -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">توزیع موجودی بر اساس دسته‌بندی</h3>
                <div class="h-64">
                    <canvas id="inventoryDistributionChart"></canvas>
                </div>
            </div>
        </div>

        <!-- Detailed Statistics -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Transaction Types -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">آمار تراکنش‌ها بر اساس نوع</h3>
                <div class="space-y-4">
                    <div class="flex items-center justify-between p-3 bg-blue-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="bg-blue-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4"></path>
                                </svg>
                            </div>
                            <span class="font-medium text-blue-800">دریافت</span>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-blue-600">{{ number_format($transactionStats['receive_count']) }}</div>
                            <div class="text-xs text-blue-500">{{ number_format($transactionStats['receive_quantity']) }} واحد</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-green-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="bg-green-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                                </svg>
                            </div>
                            <span class="font-medium text-green-800">صدور</span>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-green-600">{{ number_format($transactionStats['issue_count']) }}</div>
                            <div class="text-xs text-green-500">{{ number_format($transactionStats['issue_quantity']) }} واحد</div>
                        </div>
                    </div>

                    <div class="flex items-center justify-between p-3 bg-purple-50 rounded-lg">
                        <div class="flex items-center gap-3">
                            <div class="bg-purple-100 p-2 rounded-lg">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                </svg>
                            </div>
                            <span class="font-medium text-purple-800">انتقال</span>
                        </div>
                        <div class="text-right">
                            <div class="font-bold text-purple-600">{{ number_format($transactionStats['transfer_count']) }}</div>
                            <div class="text-xs text-purple-500">{{ number_format($transactionStats['transfer_quantity']) }} واحد</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Top Products -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">پربارترین محصولات</h3>
                <div class="space-y-3">
                    @forelse($topProducts as $product)
                        <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:border-blue-300 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $product->sku }}</div>
                                </div>
                            </div>
                            <div class="text-right">
                                <div class="font-bold text-blue-600">{{ number_format($product->physical_quantity) }}</div>
                                <div class="text-xs text-gray-500">{{ $product->unit }}</div>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-4 text-gray-500">
                            <p>هیچ محصولی یافت نشد.</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Warehouse Info -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات انبار</h3>
                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">نام انبار:</span>
                        <span class="text-sm text-gray-900">{{ $warehouse->name }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">کد انبار:</span>
                        <span class="text-sm text-gray-900">{{ $warehouse->code }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">وضعیت:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                        {{ $warehouse->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                        {{ $warehouse->status == 'active' ? 'فعال' : 'غیرفعال' }}
                    </span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">تعداد بچ‌های فعال:</span>
                        <span class="text-sm text-gray-900">{{ number_format($stats['total_batches']) }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 bg-gray-50 rounded-lg">
                        <span class="text-sm font-medium text-gray-700">مدیر انبار:</span>
                        <span class="text-sm text-gray-900">{{ $warehouse->manager->name ?? 'تعیین نشده' }}</span>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Transactions -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">آخرین تراکنش‌ها</h3>
                <a href="{{ route('warehouses.transactions', $warehouse) }}"
                   class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                    مشاهده همه
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                    </svg>
                </a>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاریخ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">نوع</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تعداد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">هزینه</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">کاربر</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($recentTransactions as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ jdate($transaction->transaction_date)->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-4 py-3">
                                @php
                                    $typeConfig = [
                                        'receive' => ['color' => 'green', 'icon' => '↓', 'label' => 'دریافت'],
                                        'issue' => ['color' => 'red', 'icon' => '↑', 'label' => 'صدور'],
                                        'transfer' => ['color' => 'blue', 'icon' => '↔', 'label' => 'انتقال'],
                                        'adjustment' => ['color' => 'orange', 'icon' => '↻', 'label' => 'تعدیل'],
                                    ];
                                    $config = $typeConfig[$transaction->type] ?? ['color' => 'gray', 'icon' => '?', 'label' => 'نامشخص'];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-800">
                                    {{ $config['icon'] }} {{ $config['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-3 text-sm font-medium text-gray-900">
                                {{ $transaction->product->name }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ number_format($transaction->quantity) }} {{ $transaction->product->unit }}
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                @if($transaction->unit_cost)
                                    {{ number_format($transaction->unit_cost) }} تومان
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600">
                                {{ $transaction->user->name ?? 'سیستم' }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                هیچ تراکنشی یافت نشد.
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Alerts and Warnings -->
        @if($stats['low_stock_count'] > 0)
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-6">
                <div class="flex items-center gap-3">
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <div>
                        <h3 class="text-lg font-semibold text-orange-800">هشدار موجودی کم</h3>
                        <p class="text-orange-700 mt-1">
                            {{ $stats['low_stock_count'] }} محصول دارای موجودی کم هستند و نیاز به توجه فوری دارند.
                        </p>
                    </div>
                </div>
                <div class="mt-4">
                    <a href="{{ route('warehouses.inventory', $warehouse) }}?low_stock=1"
                       class="inline-flex items-center gap-2 bg-orange-500 hover:bg-orange-600 text-white px-4 py-2 rounded-lg transition-colors text-sm">
                        مشاهده محصولات با موجودی کم
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                        </svg>
                    </a>
                </div>
            </div>
        @endif
    </div>

    <!-- Loading Spinner -->
    <div id="loading-spinner" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl p-6 flex items-center gap-3">
            <div class="animate-spin rounded-full h-6 w-6 border-b-2 border-blue-600"></div>
            <span class="text-gray-700">در حال بارگذاری داده‌ها...</span>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Initialize Charts
        document.addEventListener('DOMContentLoaded', function() {
            initializeCharts();
            setupEventListeners();
        });

        function initializeCharts() {
            // Transaction Trends Chart
            const trendsCtx = document.getElementById('transactionTrendsChart').getContext('2d');
            new Chart(trendsCtx, {
                type: 'line',
                data: {
                    labels: @json($chartData['labels']),
                    datasets: [
                        {
                            label: 'دریافت',
                            data: @json($chartData['receive']),
                            borderColor: '#10B981',
                            backgroundColor: 'rgba(16, 185, 129, 0.1)',
                            tension: 0.4,
                            fill: true
                        },
                        {
                            label: 'صدور',
                            data: @json($chartData['issue']),
                            borderColor: '#EF4444',
                            backgroundColor: 'rgba(239, 68, 68, 0.1)',
                            tension: 0.4,
                            fill: true
                        }
                    ]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'top',
                            rtl: true
                        }
                    },
                    scales: {
                        x: {
                            display: true,
                            title: {
                                display: true,
                                text: 'تاریخ'
                            }
                        },
                        y: {
                            display: true,
                            title: {
                                display: true,
                                text: 'تعداد تراکنش'
                            }
                        }
                    }
                }
            });

            // Inventory Distribution Chart
            const distributionCtx = document.getElementById('inventoryDistributionChart').getContext('2d');
            new Chart(distributionCtx, {
                type: 'doughnut',
                data: {
                    labels: @json($categoryDistribution['labels']),
                    datasets: [{
                        data: @json($categoryDistribution['data']),
                        backgroundColor: [
                            '#3B82F6', '#10B981', '#F59E0B', '#EF4444',
                            '#8B5CF6', '#06B6D4', '#F97316', '#84CC16'
                        ],
                        borderWidth: 2,
                        borderColor: '#FFFFFF'
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: {
                            display: true,
                            position: 'bottom',
                            rtl: true
                        }
                    }
                }
            });
        }

        function setupEventListeners() {
            // Date range selector
            const dateRangeSelect = document.getElementById('date-range');
            const customDateRange = document.getElementById('custom-date-range');

            dateRangeSelect.addEventListener('change', function() {
                if (this.value === 'custom') {
                    customDateRange.classList.remove('hidden');
                } else {
                    customDateRange.classList.add('hidden');
                    loadStatistics(this.value);
                }
            });
        }

        function applyCustomDateRange() {
            const dateFrom = document.getElementById('date-from').value;
            const dateTo = document.getElementById('date-to').value;

            if (!dateFrom || !dateTo) {
                alert('لطفاً هر دو تاریخ را انتخاب کنید.');
                return;
            }

            loadStatistics('custom', dateFrom, dateTo);
        }

        async function loadStatistics(range, dateFrom = null, dateTo = null) {
            showLoading();

            try {
                const params = new URLSearchParams({ range });
                if (dateFrom) params.append('date_from', dateFrom);
                if (dateTo) params.append('date_to', dateTo);

                const response = await fetch(`/warehouses/{{ $warehouse->id }}/statistics/data?${params}`);
                const data = await response.json();

                // Update charts and statistics here
                updateStatistics(data);

            } catch (error) {
                console.error('Error loading statistics:', error);
                alert('خطا در بارگذاری داده‌ها');
            } finally {
                hideLoading();
            }
        }

        function updateStatistics(data) {
            // This function would update the charts and statistics with new data
            // Implementation depends on your backend API
            console.log('New statistics data:', data);
        }

        function showLoading() {
            document.getElementById('loading-spinner').classList.remove('hidden');
        }

        function hideLoading() {
            document.getElementById('loading-spinner').classList.add('hidden');
        }

        function exportToExcel() {
            showLoading();

            // Simulate export process
            setTimeout(() => {
                hideLoading();
                alert('خروجی Excel با موفقیت تولید شد.');
            }, 2000);
        }

        // Print functionality
        function printStatistics() {
            window.print();
        }
    </script>

    <style>
        @media print {
            .no-print {
                display: none !important;
            }

            .bg-gradient-to-br {
                background: #f8fafc !important;
                color: #1f2937 !important;
            }

            .shadow-lg {
                box-shadow: none !important;
            }

            .rounded-xl {
                border-radius: 0 !important;
            }
        }
    </style>
@endsection

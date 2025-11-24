@extends('layouts.sidebar')

@section('title', 'داشبورد گزارش‌ها')
@section('page-title', 'داشبورد گزارش‌ها')

@section('content')
    <div class="min-h-screen bg-gray-50 space-y-6 p-4 md:p-6">
        <!-- آمار کلی -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- تعداد محصولات فعال -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-xs font-medium mb-1">محصولات فعال</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($quickStats['total_products']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">محصول</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- تعداد انبارها -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-xs font-medium mb-1">انبارهای فعال</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($quickStats['total_warehouses']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">انبار</p>
                    </div>
                    <div class="bg-green-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- تعداد سفارشات -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">سفارشات فعال</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($quickStats['total_orders']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">سفارش</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- ارزش کل موجودی -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">ارزش کل موجودی</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($quickStats['total_inventory_value']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- کارت‌های هشدار -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <!-- کالاهای کم موجود -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-orange-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">کالاهای کم موجود</p>
                        <h3 class="text-xl font-bold text-orange-700">{{ number_format($quickStats['low_stock_items']) }}</h3>
                        <p class="text-xs text-orange-500 mt-1">نیاز به بررسی فوری</p>
                    </div>
                    <div class="bg-orange-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- بچ‌های منقضی شده -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-600 text-xs font-medium mb-1">بچ‌های منقضی شده</p>
                        <h3 class="text-xl font-bold text-red-700">{{ number_format($quickStats['expired_batches']) }}</h3>
                        <p class="text-xs text-red-500 mt-1">نیاز به اقدام فوری</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- نمودارها و داده‌ها -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- نمودار فروش هفتگی -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-semibold text-gray-800">فروش ۷ روز گذشته</h3>
                </div>
                <div id="salesChart"></div>
            </div>

            <!-- محصولات پرفروش -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                <h3 class="text-base font-semibold text-gray-800 mb-5">محصولات پرفروش</h3>
                <div class="space-y-3">
                    @forelse($topProducts as $product)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">{{ $product->product->name ?? 'N/A' }}</p>
                                    <p class="text-xs text-gray-500">{{ number_format($product->total_quantity) }} عدد فروش</p>
                                </div>
                            </div>
                            <div class="text-left">
                                <p class="text-sm font-semibold text-green-600">{{ number_format($product->total_revenue) }} تومان</p>
                            </div>
                        </div>
                    @empty
                        <div class="text-center py-8 text-gray-400">
                            <p>داده‌ای برای نمایش وجود ندارد</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- دسترسی سریع به گزارش‌ها -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
            <h3 class="text-base font-semibold text-gray-800 mb-4">گزارش‌های سریع</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
{{--                <a href="{{ route('reports.inventory') }}" class="flex flex-col items-center gap-2 p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors group">--}}
{{--                    <div class="w-11 h-11 bg-blue-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">--}}
{{--                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">--}}
{{--                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>--}}
{{--                        </svg>--}}
{{--                    </div>--}}
{{--                    <span class="text-xs font-medium text-gray-700">موجودی انبار</span>--}}
{{--                </a>--}}

                <a href="{{ route('reports.sales') }}" class="flex flex-col items-center gap-2 p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors group">
                    <div class="w-11 h-11 bg-green-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">گزارش فروش</span>
                </a>

                <a href="{{ route('reports.profit-loss') }}" class="flex flex-col items-center gap-2 p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors group">
                    <div class="w-11 h-11 bg-purple-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">سود و زیان</span>
                </a>

                <a href="{{ route('reports.expiring-batches') }}" class="flex flex-col items-center gap-2 p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors group">
                    <div class="w-11 h-11 bg-orange-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">در حال انقضا</span>
                </a>

                <a href="{{ route('reports.low-stock') }}" class="flex flex-col items-center gap-2 p-3 bg-red-50 rounded-lg hover:bg-red-100 transition-colors group">
                    <div class="w-11 h-11 bg-red-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">موجودی کم</span>
                </a>

                <a href="{{ route('reports.customers') }}" class="flex flex-col items-center gap-2 p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors group">
                    <div class="w-11 h-11 bg-indigo-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">مشتریان</span>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // نمودار فروش هفتگی
        const salesChartData = {!! json_encode($salesChart->pluck('total')->toArray()) !!};
        const salesChartLabels = {!! json_encode($salesChart->pluck('date')->toArray()) !!};

        const salesOptions = {
            series: [{
                name: 'فروش',
                data: salesChartData
            }],
            chart: {
                type: 'line',
                height: 280,
                fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 3 },
            colors: ['#3b82f6'],
            xaxis: {
                categories: salesChartLabels,
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: '#6b7280'
                    }
                }
            },
            yaxis: {
                labels: {
                    formatter: function(value) {
                        return value.toLocaleString('fa-IR');
                    },
                    style: {
                        fontSize: '10px',
                        colors: '#6b7280'
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(value) {
                        return value.toLocaleString('fa-IR') + ' تومان';
                    }
                }
            },
            grid: {
                borderColor: '#e5e7eb',
                strokeDashArray: 6
            }
        };

        const salesChart = new ApexCharts(document.querySelector("#salesChart"), salesOptions);
        salesChart.render();
    </script>
@endpush

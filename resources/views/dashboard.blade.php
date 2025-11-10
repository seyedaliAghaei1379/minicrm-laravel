@extends('layouts.sidebar')

@section('title', 'داشبورد')
@section('page-title', 'داشبورد')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-zinc-100 to-gray-200 space-y-6 p-4 md:p-6">
        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Sales -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-xs font-medium mb-1">فروش امروز</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($todaySales ?? 0) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Orders -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-xs font-medium mb-1">سفارشات امروز</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $todayOrders ?? 0 }}</h3>
                        <p class="text-xs text-gray-400 mt-1">سفارش</p>
                    </div>
                    <div class="bg-green-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4m0 0L7 13m0 0-.4 2M7 13l-2.293-2.293c-.63-.63-.184-1.707.707-1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Customers -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">مشتریان</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalCustomers ?? 0 }}</h3>
                        <p class="text-xs text-gray-400 mt-1">مشتری</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H9a2 2 0 01-2-2v-1a6 6 0 1112 0v1a2 2 0 01-2 2zm-6-9a4 4 0 100-8 4 4 0 000 8zm10 0a4 4 0 100-8 4 4 0 000 8z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Low Stock Products -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">کالای کم موجود</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $lowStockProducts ?? 0 }}</h3>
                        <p class="text-xs text-gray-400 mt-1">محصول</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts Row -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- Sales Chart -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
                <div class="flex items-center justify-between mb-5">
                    <h3 class="text-base font-semibold text-gray-800">نمودار فروش 7 روز اخیر</h3>
                    <div class="flex gap-2">
                        <button class="px-3 py-1 text-xs bg-blue-50 text-blue-600 rounded-md hover:bg-blue-100 transition-all font-medium">
                            هفتگی
                        </button>
                        <button class="px-3 py-1 text-xs bg-gray-100 text-gray-500 rounded-md hover:bg-gray-200 transition-all font-medium">
                            ماهانه
                        </button>
                    </div>
                </div>
                <div id="salesChart"></div>
            </div>

            <!-- Orders Status -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
                <h3 class="text-base font-semibold text-gray-800 mb-5">وضعیت سفارشات</h3>
                <div id="ordersChart"></div>
            </div>
        </div>

        <!-- Recent Orders & Low Stock -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- Recent Orders -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
                <div class="p-5 border-b border-zinc-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-semibold text-gray-800">آخرین سفارشات</h3>
                        <a href="{{ route('orders.index') }}" class="text-blue-600 hover:text-blue-700 text-xs flex items-center gap-1">
                            مشاهده همه
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="divide-y divide-zinc-200">
                    @forelse($recentOrders ?? [] as $order)
                        <div class="p-4 hover:bg-zinc-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">#{{ $order->order_number }}</p>
                                        <p class="text-xs text-gray-500">{{ $order->customer->name }}</p>
                                    </div>
                                </div>
                                <div class="text-left">
                                    <p class="text-sm font-semibold text-gray-800">{{ number_format($order->final_price) }} تومان</p>
                                    <span class="text-xs px-2 py-0.5 rounded-full bg-{{ $order->status_color }}-50 text-{{ $order->status_color }}-600 font-medium">
                                        {{ $order->status_text }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                            </svg>
                            <p class="text-sm">سفارشی وجود ندارد</p>
                        </div>
                    @endforelse
                </div>
            </div>

            <!-- Low Stock Products -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
                <div class="p-5 border-b border-zinc-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-semibold text-gray-800">محصولات کم موجود</h3>
                        <a href="{{ route('inventory.index') }}" class="text-orange-600 hover:text-orange-700 text-xs flex items-center gap-1">
                            مشاهده همه
                            <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="divide-y divide-zinc-200">
                    @forelse($lowStockItems ?? [] as $item)
                        <div class="p-4 hover:bg-zinc-50 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 bg-orange-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-4.5 h-4.5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-1.5-1.5M4 7l1.5-1.5m16 0L12 16 4 7.5m16 0v10a1 1 0 01-1 1H5a1 1 0 01-1-1V7.5"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">{{ $item->product->name }}</p>
                                        <p class="text-xs text-gray-500">SKU: {{ $item->product->sku }}</p>
                                    </div>
                                </div>
                                <div class="text-left">
                                    <p class="text-sm font-semibold text-orange-600">{{ $item->quantity }} عدد</p>
                                    <p class="text-xs text-gray-400">حداقل: {{ $item->min_stock }}</p>
                                </div>
                            </div>
                        </div>
                    @empty
                        <div class="p-8 text-center text-gray-400">
                            <svg class="w-10 h-10 mx-auto mb-2 text-green-400" fill="currentColor" viewBox="0 0 20 20">
                                <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                            </svg>
                            <p class="text-sm">همه محصولات موجود هستند</p>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <h3 class="text-base font-semibold text-gray-800 mb-4">دسترسی سریع</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                <a href="{{ route('orders.create') }}" class="flex flex-col items-center gap-2 p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors group">
                    <div class="w-11 h-11 bg-blue-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">سفارش جدید</span>
                </a>

                <a href="{{ route('customers.create') }}" class="flex flex-col items-center gap-2 p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors group">
                    <div class="w-11 h-11 bg-purple-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">مشتری جدید</span>
                </a>

                <a href="{{ route('products.create') }}" class="flex flex-col items-center gap-2 p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors group">
                    <div class="w-11 h-11 bg-green-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-1.5-1.5M4 7l1.5-1.5m16 0L12 16 4 7.5m16 0v10a1 1 0 01-1 1H5a1 1 0 01-1-1V7.5"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">محصول جدید</span>
                </a>

                <a href="{{ route('expenses.create') }}" class="flex flex-col items-center gap-2 p-3 bg-red-50 rounded-lg hover:bg-red-100 transition-colors group">
                    <div class="w-11 h-11 bg-red-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">هزینه جدید</span>
                </a>

                <a href="{{ route('inventory.index') }}" class="flex flex-col items-center gap-2 p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors group">
                    <div class="w-11 h-11 bg-orange-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">موجودی انبار</span>
                </a>

                <a href="{{ route('suppliers.index') }}" class="flex flex-col items-center gap-2 p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors group">
                    <div class="w-11 h-11 bg-indigo-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-10v10a1 1 0 001 1h1a1 1 0 001-1V6a1 1 0 00-1-1h-1z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">تأمین‌کنندگان</span>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Sales Chart
        const salesOptions = {
            series: [{
                name: 'فروش',
                data: {!! json_encode($salesChartData ?? [1200000, 1900000, 3000000, 5000000, 2300000, 3200000, 4100000]) !!}
            }],
            chart: {
                type: 'area',
                height: 240,
                fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                toolbar: { show: false },
                zoom: { enabled: false }
            },
            dataLabels: { enabled: false },
            stroke: { curve: 'smooth', width: 2.5 },
            fill: {
                type: 'gradient',
                gradient: { shadeIntensity: 0.8, opacityFrom: 0.4, opacityTo: 0.05 }
            },
            colors: ['#60a5fa'],
            xaxis: {
                categories: {!! json_encode($salesChartLabels ?? ['شنبه', 'یکشنبه', 'دوشنبه', 'سه‌شنبه', 'چهارشنبه', 'پنجشنبه', 'جمعه']) !!},
                labels: { style: { fontSize: '11px', colors: ['#6b7280'] } }
            },
            yaxis: {
                labels: {
                    formatter: value => value.toLocaleString('fa-IR'),
                    style: { fontSize: '10px', colors: ['#6b7280'] }
                }
            },
            tooltip: {
                y: { formatter: value => value.toLocaleString('fa-IR') + ' تومان' }
            },
            grid: { borderColor: '#e5e7eb', strokeDashArray: 6 }
        };

        const salesChart = new ApexCharts(document.querySelector("#salesChart"), salesOptions);
        salesChart.render();

        // Orders Status Chart
        const ordersOptions = {
            series: {!! json_encode($ordersStatusData ?? [5, 10, 8, 25, 2]) !!},
            chart: { type: 'donut', height: 240, fontFamily: 'Vazirmatn, Tahoma' },
            labels: ['در انتظار', 'در حال پردازش', 'ارسال شده', 'تحویل داده شده', 'لغو شده'],
            colors: ['#fbbf24', '#60a5fa', '#fb923c', '#34d399', '#f87171'],
            legend: { position: 'bottom', fontSize: '11px', markers: { width: 8, height: 8 } },
            dataLabels: { enabled: true, style: { fontSize: '10px' } },
            plotOptions: {
                pie: {
                    donut: {
                        size: '60%',
                        labels: {
                            show: true,
                            total: {
                                show: true,
                                label: 'مجموع',
                                fontSize: '12px',
                                formatter: w => w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                            }
                        }
                    }
                }
            }
        };

        const ordersChart = new ApexCharts(document.querySelector("#ordersChart"), ordersOptions);
        ordersChart.render();
    </script>
@endpush

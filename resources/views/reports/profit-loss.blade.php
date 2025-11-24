@extends('layouts.sidebar')

@section('title', 'گزارش سود و زیان')
@section('page-title', 'گزارش سود و زیان')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-zinc-100 to-gray-200 space-y-6 p-4 md:p-6">

        <!-- Header Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- درآمد کل -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-xs font-medium mb-1">درآمد کل</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_revenue']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- بهای تمام شده -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-orange-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">بهای تمام شده</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_cogs']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- سود ناخالص -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-xs font-medium mb-1">سود ناخالص</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['gross_profit']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-green-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- حاشیه سود -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">حاشیه سود</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['gross_profit_margin'], 1) }}%</h3>
                        <p class="text-xs text-gray-400 mt-1">درصد</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- بازه زمانی -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">از تاریخ</label>
                    <input type="date" name="date_from" value="{{ $dateFrom }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">تا تاریخ</label>
                    <input type="date" name="date_to" value="{{ $dateTo }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- Actions -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('reports.profit-loss') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors">
                        ریست
                    </a>
                </div>
            </form>
        </div>

        <!-- Charts -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- نمودار سود ماهانه -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
                <h3 class="text-base font-semibold text-gray-800 mb-5">نمودار سود ماهانه</h3>
                <div id="profitChart" style="height: 300px;"></div>
            </div>

            <!-- توزیع سود بر اساس دسته‌بندی -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
                <h3 class="text-base font-semibold text-gray-800 mb-5">سود بر اساس دسته‌بندی</h3>
                <div id="categoryChart" style="height: 300px;"></div>
            </div>
        </div>

        <!-- Product Analysis -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
            <div class="p-5 border-b border-zinc-200">
                <h3 class="text-base font-semibold text-gray-800">تحلیل سودآوری محصولات</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تعداد فروش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">درآمد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">بهای تمام شده</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">سود</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حاشیه سود</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($productAnalysis as $product)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- محصول -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 8-4-4-6 6"></path>
                                        </svg>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">{{ $product->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $product->product->sku }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- تعداد فروش -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-center font-medium text-gray-900">
                                    {{ number_format($product->total_quantity) }}
                                </div>
                            </td>

                            <!-- درآمد -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($product->total_revenue) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- بهای تمام شده -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ number_format($product->total_cogs) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- سود -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium {{ $product->total_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($product->total_profit) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- حاشیه سود -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $margin = $product->total_revenue > 0 ? ($product->total_profit / $product->total_revenue) * 100 : 0;
                                @endphp
                                <div class="text-sm font-medium {{ $margin >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($margin, 1) }}%
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Category Analysis -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200 mt-5">
            <div class="p-5 border-b border-zinc-200">
                <h3 class="text-base font-semibold text-gray-800">تحلیل سودآوری دسته‌بندی‌ها</h3>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">دسته‌بندی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تعداد فروش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">درآمد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">بهای تمام شده</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">سود</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حاشیه سود</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($categoryAnalysis as $category)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- دسته‌بندی -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-purple-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                        </svg>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $category->product->category->name ?? 'بدون دسته‌بندی' }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- تعداد فروش -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-center font-medium text-gray-900">
                                    {{ number_format($category->total_quantity) }}
                                </div>
                            </td>

                            <!-- درآمد -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($category->total_revenue) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- بهای تمام شده -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ number_format($category->total_cogs) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- سود -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium {{ $category->total_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($category->total_profit) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- حاشیه سود -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $margin = $category->total_revenue > 0 ? ($category->total_profit / $category->total_revenue) * 100 : 0;
                                @endphp
                                <div class="text-sm font-medium {{ $margin >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($margin, 1) }}%
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Export Section -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 mt-5">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">خروجی گزارش</h3>
                    <p class="text-sm text-gray-600 mt-1">گزارش سود و زیان را دریافت کنید</p>
                </div>
                <div class="flex gap-3">
                    <button onclick="window.print()"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        پرینت گزارش
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Profit Chart
            const profitData = {!! json_encode($monthlyProfit->pluck('profit')) !!};
            const revenueData = {!! json_encode($monthlyProfit->pluck('revenue')) !!};
            const cogsData = {!! json_encode($monthlyProfit->pluck('cogs')) !!};
            const profitLabels = {!! json_encode($monthlyProfit->pluck('month')->map(function($month) {
            return verta($month + '-01').format('F Y');
        })) !!};

            const profitOptions = {
                series: [
                    {
                        name: 'درآمد',
                        data: revenueData
                    },
                    {
                        name: 'بهای تمام شده',
                        data: cogsData
                    },
                    {
                        name: 'سود ناخالص',
                        data: profitData
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 300,
                    fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                    toolbar: { show: true }
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        endingShape: 'rounded'
                    },
                },
                dataLabels: {
                    enabled: false
                },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                colors: ['#3b82f6', '#f59e0b', '#10b981'],
                xaxis: {
                    categories: profitLabels,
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
                fill: {
                    opacity: 0.8
                },
                tooltip: {
                    y: {
                        formatter: function(value) {
                            return value.toLocaleString('fa-IR') + ' تومان';
                        }
                    }
                },
                legend: {
                    position: 'top',
                    fontSize: '12px'
                }
            };

            const profitChart = new ApexCharts(document.querySelector("#profitChart"), profitOptions);
            profitChart.render();

            // Category Chart
            const categoryLabels = {!! json_encode($categoryAnalysis->pluck('product.category.name')->map(function($name) {
            return $name ?? 'بدون دسته‌بندی';
        })) !!};
            const categoryProfits = {!! json_encode($categoryAnalysis->pluck('total_profit')) !!};

            const categoryOptions = {
                series: categoryProfits,
                chart: {
                    type: 'pie',
                    height: 300,
                    fontFamily: 'Vazirmatn, Tahoma, sans-serif'
                },
                labels: categoryLabels,
                colors: ['#3b82f6', '#f59e0b', '#10b981', '#ef4444', '#8b5cf6', '#06b6d4', '#84cc16', '#f97316'],
                legend: {
                    position: 'bottom',
                    fontSize: '11px'
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val, opts) {
                        return opts.w.config.series[opts.seriesIndex].toLocaleString('fa-IR');
                    },
                    style: {
                        fontSize: '10px'
                    }
                },
                tooltip: {
                    y: {
                        formatter: function(value) {
                            return value.toLocaleString('fa-IR') + ' تومان';
                        }
                    }
                }
            };

            const categoryChart = new ApexCharts(document.querySelector("#categoryChart"), categoryOptions);
            categoryChart.render();

            // Auto-refresh every 10 minutes
            setInterval(() => {
                window.location.reload();
            }, 600000);
        });
    </script>
@endpush

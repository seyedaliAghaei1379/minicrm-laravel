@extends('layouts.sidebar')

@section('title', 'گزارش حرکت محصولات')
@section('page-title', 'گزارش حرکت محصولات')

@section('content')
    <div class="min-h-screen bg-gray-50 space-y-6 p-4 md:p-6">
        <!-- آمار کلی -->
        <div class="grid grid-cols-1 md:grid-cols-4 gap-5">
            <!-- تعداد محصولات -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-xs font-medium mb-1">تعداد محصولات</p>
                        <h3 class="text-2xl font-bold text-blue-700">{{ number_format($stats['total_products']) }}</h3>
                        <p class="text-xs text-blue-500 mt-1">محصول فعال</p>
                    </div>
                    <div class="bg-blue-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 8-4-4-6 6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- مجموع ورودی -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-xs font-medium mb-1">مجموع ورودی</p>
                        <h3 class="text-2xl font-bold text-green-700">{{ number_format($stats['total_in']) }}</h3>
                        <p class="text-xs text-green-500 mt-1">واحد</p>
                    </div>
                    <div class="bg-green-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- مجموع خروجی -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-600 text-xs font-medium mb-1">مجموع خروجی</p>
                        <h3 class="text-2xl font-bold text-red-700">{{ number_format($stats['total_out']) }}</h3>
                        <p class="text-xs text-red-500 mt-1">واحد</p>
                    </div>
                    <div class="bg-red-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- تعداد تراکنش‌ها -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">تعداد تراکنش‌ها</p>
                        <h3 class="text-2xl font-bold text-purple-700">{{ number_format($stats['total_transactions']) }}</h3>
                        <p class="text-xs text-purple-500 mt-1">تراکنش تایید شده</p>
                    </div>
                    <div class="bg-purple-100 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- فیلترها -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
            <form method="GET" action="{{ route('reports.product-movement') }}" class="grid grid-cols-1 md:grid-cols-5 gap-4">
                <!-- فیلتر تاریخ از -->
                <div>
                    <label for="date_from" class="block text-sm font-medium text-gray-700 mb-2">از تاریخ</label>
                    <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- فیلتر تاریخ تا -->
                <div>
                    <label for="date_to" class="block text-sm font-medium text-gray-700 mb-2">تا تاریخ</label>
                    <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}"
                           class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                </div>

                <!-- فیلتر انبار -->
                <div>
                    <label for="warehouse_id" class="block text-sm font-medium text-gray-700 mb-2">انبار</label>
                    <select id="warehouse_id" name="warehouse_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">همه انبارها</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- فیلتر مرتب‌سازی -->
                <div>
                    <label for="sort_by" class="block text-sm font-medium text-gray-700 mb-2">مرتب‌سازی بر اساس</label>
                    <select id="sort_by" name="sort_by" class="w-full border border-gray-300 rounded-lg px-3 py-2 focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="net_movement" {{ request('sort_by', 'net_movement') == 'net_movement' ? 'selected' : '' }}>حرکت خالص</option>
                        <option value="total_in" {{ request('sort_by') == 'total_in' ? 'selected' : '' }}>ورودی کل</option>
                        <option value="total_out" {{ request('sort_by') == 'total_out' ? 'selected' : '' }}>خروجی کل</option>
                        <option value="transaction_count" {{ request('sort_by') == 'transaction_count' ? 'selected' : '' }}>تعداد تراکنش</option>
                    </select>
                </div>

                <!-- دکمه‌های اقدام -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="w-full bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 transition-colors">
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('reports.product-movement') }}" class="w-full bg-gray-500 text-white px-4 py-2 rounded-lg hover:bg-gray-600 transition-colors text-center">
                        بازنشانی
                    </a>
                </div>
            </form>
        </div>

        <!-- نمودار تحلیل حرکت -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
            <!-- نمودار حرکت خالص -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                <h3 class="text-base font-semibold text-gray-800 mb-5">تحلیل حرکت خالص محصولات</h3>
                <div id="netMovementChart"></div>
            </div>

            <!-- نمودار مقایسه ورودی و خروجی -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
                <h3 class="text-base font-semibold text-gray-800 mb-5">مقایسه ورودی و خروجی</h3>
                <div id="inOutComparisonChart"></div>
            </div>
        </div>

        <!-- جدول حرکت محصولات -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-gray-200">
            <div class="p-5 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-800">جزئیات حرکت محصولات</h3>
                    <div class="flex items-center gap-3">
                        <div class="text-sm text-gray-500">
                            {{ $movements->total() }} محصول یافت شد
                        </div>
                        <button onclick="exportToExcel()" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 transition-colors text-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            خروجی Excel
                        </button>
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ورودی کل</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">خروجی کل</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">حرکت خالص</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تعداد تراکنش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">اقدامات</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($movements as $movement)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $movement->product->name ?? 'N/A' }}</div>
                                        <div class="text-sm text-gray-500">
                                            SKU: {{ $movement->product->sku ?? 'N/A' }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-green-500 rounded-full"></div>
                                    <div class="text-sm font-medium text-green-600">{{ number_format($movement->total_in) }}</div>
                                </div>
                                <div class="text-xs text-gray-500">{{ $movement->product->unit ?? 'عدد' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-2 h-2 bg-red-500 rounded-full"></div>
                                    <div class="text-sm font-medium text-red-600">{{ number_format($movement->total_out) }}</div>
                                </div>
                                <div class="text-xs text-gray-500">{{ $movement->product->unit ?? 'عدد' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    @if($movement->net_movement > 0)
                                        <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                                        </svg>
                                        <div class="text-sm font-medium text-green-600">+{{ number_format($movement->net_movement) }}</div>
                                    @elseif($movement->net_movement < 0)
                                        <svg class="w-4 h-4 text-red-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                                        </svg>
                                        <div class="text-sm font-medium text-red-600">{{ number_format($movement->net_movement) }}</div>
                                    @else
                                        <div class="text-sm font-medium text-gray-500">0</div>
                                    @endif
                                </div>
                                <div class="text-xs text-gray-500">{{ $movement->product->unit ?? 'عدد' }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ number_format($movement->transaction_count) }}</div>
                                <div class="text-xs text-gray-500">تراکنش</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($movement->net_movement > 0)
                                    <span class="px-2 py-1 text-xs rounded-full bg-green-100 text-green-800">
                                    افزایش موجودی
                                </span>
                                @elseif($movement->net_movement < 0)
                                    <span class="px-2 py-1 text-xs rounded-full bg-red-100 text-red-800">
                                    کاهش موجودی
                                </span>
                                @else
                                    <span class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                    بدون تغییر
                                </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <button onclick="showProductDetails({{ $movement->product_id }})"
                                            class="text-blue-600 hover:text-blue-800 text-sm flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                        جزئیات
                                    </button>
                                    <a href="{{ route('products.show', $movement->product_id) }}"
                                       class="text-green-600 hover:text-green-800 text-sm flex items-center gap-1">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                        مشاهده
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-400">
                                <div class="flex flex-col items-center justify-center">
                                    <svg class="w-12 h-12 text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-sm">هیچ داده حرکتی برای نمایش وجود ندارد</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            @if($movements->hasPages())
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                    {{ $movements->links() }}
                </div>
            @endif
        </div>

        <!-- خلاصه گزارش -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-gray-200">
            <h3 class="text-base font-semibold text-gray-800 mb-4">خلاصه تحلیل حرکت</h3>
            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="text-center p-4 bg-blue-50 rounded-lg">
                    <div class="text-2xl font-bold text-blue-600">{{ $topIncreasingProducts->count() }}</div>
                    <div class="text-sm text-blue-800">محصول با افزایش موجودی</div>
                </div>
                <div class="text-center p-4 bg-red-50 rounded-lg">
                    <div class="text-2xl font-bold text-red-600">{{ $topDecreasingProducts->count() }}</div>
                    <div class="text-sm text-red-800">محصول با کاهش موجودی</div>
                </div>
                <div class="text-center p-4 bg-gray-50 rounded-lg">
                    <div class="text-2xl font-bold text-gray-600">{{ $stableProducts->count() }}</div>
                    <div class="text-sm text-gray-800">محصول با حرکت متعادل</div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال جزئیات محصول -->
    <div id="productDetailsModal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-xl max-w-2xl w-full mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-lg font-semibold text-gray-800">جزئیات حرکت محصول</h3>
                    <button onclick="closeModal()" class="text-gray-400 hover:text-gray-600">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                    </button>
                </div>
            </div>
            <div class="p-6" id="productDetailsContent">
                <!-- محتوای مودال توسط JavaScript پر می‌شود -->
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // داده‌های نمونه برای نمودارها
        const topProducts = @json($movements->take(10));

        // نمودار حرکت خالص
        const netMovementOptions = {
            series: [{
                name: 'حرکت خالص',
                data: topProducts.map(product => product.net_movement)
            }],
            chart: {
                type: 'bar',
                height: 300,
                fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                toolbar: { show: false }
            },
            plotOptions: {
                bar: {
                    borderRadius: 4,
                    horizontal: true,
                }
            },
            dataLabels: {
                enabled: false
            },
            colors: ['#3b82f6'],
            xaxis: {
                categories: topProducts.map(product => product.product?.name?.substring(0, 20) + '...' || 'N/A'),
                labels: {
                    style: {
                        fontSize: '11px',
                        colors: '#6b7280'
                    }
                }
            },
            yaxis: {
                labels: {
                    style: {
                        fontSize: '10px',
                        colors: '#6b7280'
                    }
                }
            },
            tooltip: {
                y: {
                    formatter: function(value) {
                        return value.toLocaleString('fa-IR') + ' واحد';
                    }
                }
            }
        };

        const netMovementChart = new ApexCharts(document.querySelector("#netMovementChart"), netMovementOptions);
        netMovementChart.render();

        // نمودار مقایسه ورودی و خروجی
        const inOutComparisonOptions = {
            series: [{
                name: 'ورودی',
                data: topProducts.map(product => product.total_in)
            }, {
                name: 'خروجی',
                data: topProducts.map(product => product.total_out)
            }],
            chart: {
                type: 'bar',
                height: 300,
                fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                toolbar: { show: false },
                stacked: false
            },
            plotOptions: {
                bar: {
                    horizontal: false,
                    columnWidth: '55%',
                },
            },
            dataLabels: {
                enabled: false
            },
            colors: ['#10b981', '#ef4444'],
            xaxis: {
                categories: topProducts.map(product => product.product?.name?.substring(0, 15) + '...' || 'N/A'),
                labels: {
                    style: {
                        fontSize: '10px',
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
            legend: {
                position: 'top',
                horizontalAlign: 'left',
                fontSize: '12px'
            }
        };

        const inOutComparisonChart = new ApexCharts(document.querySelector("#inOutComparisonChart"), inOutComparisonOptions);
        inOutComparisonChart.render();

        // توابع مدیریت مودال
        function showProductDetails(productId) {
            // در اینجا می‌توانید درخواست AJAX برای دریافت جزئیات محصول ارسال کنید
            fetch(`/api/products/${productId}/movement-details?date_from={{ $dateFrom }}&date_to={{ $dateTo }}`)
                .then(response => response.json())
                .then(data => {
                    document.getElementById('productDetailsContent').innerHTML = `
                    <div class="space-y-4">
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <div class="text-sm text-blue-600">نام محصول</div>
                                <div class="text-lg font-semibold text-blue-800">${data.product.name}</div>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <div class="text-sm text-green-600">ورودی کل</div>
                                <div class="text-lg font-semibold text-green-800">${data.total_in.toLocaleString('fa-IR')}</div>
                            </div>
                            <div class="bg-red-50 p-4 rounded-lg">
                                <div class="text-sm text-red-600">خروجی کل</div>
                                <div class="text-lg font-semibold text-red-800">${data.total_out.toLocaleString('fa-IR')}</div>
                            </div>
                            <div class="bg-purple-50 p-4 rounded-lg">
                                <div class="text-sm text-purple-600">حرکت خالص</div>
                                <div class="text-lg font-semibold ${data.net_movement > 0 ? 'text-green-600' : data.net_movement < 0 ? 'text-red-600' : 'text-gray-600'}">
                                    ${data.net_movement > 0 ? '+' : ''}${data.net_movement.toLocaleString('fa-IR')}
                                </div>
                            </div>
                        </div>

                        <div class="border-t pt-4">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">آخرین تراکنش‌ها</h4>
                            <div class="space-y-2">
                                ${data.recent_transactions.map(transaction => `
                                    <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                        <div class="flex items-center gap-3">
                                            <span class="px-2 py-1 text-xs rounded-full ${transaction.type === 'IN' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800'}">
                                                ${transaction.type === 'IN' ? 'ورود' : 'خروج'}
                                            </span>
                                            <div>
                                                <div class="text-sm font-medium">${transaction.quantity.toLocaleString('fa-IR')} واحد</div>
                                                <div class="text-xs text-gray-500">${transaction.date}</div>
                                            </div>
                                        </div>
                                        <div class="text-xs text-gray-500">${transaction.description}</div>
                                    </div>
                                `).join('')}
                            </div>
                        </div>
                    </div>
                `;
                    document.getElementById('productDetailsModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('خطا در دریافت اطلاعات محصول');
                });
        }

        function closeModal() {
            document.getElementById('productDetailsModal').classList.add('hidden');
        }

        // تابع خروجی Excel
        function exportToExcel() {
            // در اینجا می‌توانید منطق خروجی Excel را پیاده‌سازی کنید
            alert('قابلیت خروجی Excel در حال توسعه است');

            // نمونه کد برای درخواست خروجی
            // window.location.href = '/reports/product-movement/export?' + new URLSearchParams({
            //     date_from: '{{ $dateFrom }}',
            //     date_to: '{{ $dateTo }}',
            //     warehouse_id: '{{ request('warehouse_id') }}'
            // });
        }

        // بستن مودال با کلید ESC
        document.addEventListener('keydown', function(event) {
            if (event.key === 'Escape') {
                closeModal();
            }
        });
    </script>
@endpush

@push('styles')
    <style>
        table {
            border-collapse: collapse;
            width: 100%;
        }

        th, td {
            padding: 12px 16px;
            text-align: right;
        }

        thead th {
            background-color: #f9fafb;
            font-weight: 600;
            color: #374151;
            border-bottom: 1px solid #e5e7eb;
        }

        tbody tr:hover {
            background-color: #f9fafb;
        }

        /* استایل‌های سفارشی برای نمودارها */
        .apexcharts-tooltip {
            direction: rtl;
            text-align: right;
        }
    </style>
@endpush

@extends('layouts.sidebar')

@section('title', 'گزارش فروش')
@section('page-title', 'گزارش فروش')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-zinc-100 to-gray-200 space-y-6 p-4 md:p-6">

        <!-- Header Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- کل سفارشات -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-xs font-medium mb-1">کل سفارشات</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_orders']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">سفارش</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- درآمد کل -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-xs font-medium mb-1">درآمد کل</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_revenue']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-green-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- پرداخت شده -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">پرداخت شده</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_paid']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- میانگین سفارش -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-orange-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">میانگین سفارش</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['average_order_value']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-4 gap-4">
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

                <!-- مشتری -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">مشتری</label>
                    <select name="customer_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">همه مشتریان</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ request('customer_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- وضعیت -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">وضعیت</label>
                    <select name="status" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">همه وضعیت‌ها</option>
                        @foreach($statuses as $status)
                            <option value="{{ $status }}" {{ request('status') == $status ? 'selected' : '' }}>
                                {{ __("orders.status.{$status}") }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- Actions -->
                <div class="md:col-span-4 flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('reports.sales') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors">
                        ریست
                    </a>
                </div>
            </form>
        </div>

        <!-- Charts & Top Products -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- نمودار فروش روزانه -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 lg:col-span-2">
                <h3 class="text-base font-semibold text-gray-800 mb-5">نمودار فروش روزانه</h3>
                <div id="salesChart" style="height: 300px;"></div>
            </div>

            <!-- محصولات پرفروش -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 lg:col-span-1">
                <h3 class="text-base font-semibold text-gray-800 mb-4">محصولات پرفروش</h3>
                <div class="space-y-4">
                    @foreach($topProducts as $index => $product)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-green-500 to-blue-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ $index + 1 }}
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-medium text-gray-900">{{ $product->product->name }}</div>
                                    <div class="text-xs text-gray-500">{{ number_format($product->total_quantity) }} عدد</div>
                                </div>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-semibold text-green-600">
                                    {{ number_format($product->total_revenue) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Orders Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
            <div class="p-5 border-b border-zinc-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-800">لیست سفارشات</h3>
                    <div class="text-sm text-gray-500">
                        {{ $orders->total() }} سفارش یافت شد
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره سفارش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مشتری</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ سفارش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مبلغ نهایی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت پرداخت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($orders as $order)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- شماره سفارش -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-mono text-blue-600 font-medium">#{{ $order->order_number }}</div>
                            </td>

                            <!-- مشتری -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">{{ $order->customer->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $order->customer->company_name }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- تاریخ سفارش -->
{{--                            <td class="px-4 py-4 whitespace-nowrap">--}}
{{--                                <div class="text-sm text-gray-900">--}}
{{--                                    {{ verta($order->ordered_at)->format('Y/m/d H:i') }}--}}
{{--                                </div>--}}
{{--                            </td>--}}

                            <!-- مبلغ نهایی -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($order->final_price) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- وضعیت -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $order->status == 'delivered' ? 'bg-green-100 text-green-800' :
                                       ($order->status == 'processing' ? 'bg-blue-100 text-blue-800' :
                                       ($order->status == 'shipped' ? 'bg-purple-100 text-purple-800' : 'bg-yellow-100 text-yellow-800')) }}">
                                    {{ __("orders.status.{$order->status}") }}
                                </span>
                            </td>

                            <!-- وضعیت پرداخت -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' :
                                       ($order->payment_status == 'pending' ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800') }}">
                                    {{ __("orders.payment_status.{$order->payment_status}") }}
                                </span>
                            </td>

                            <!-- عملیات -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <a href="{{ route('orders.show', $order->id) }}"
                                   class="text-blue-600 hover:text-blue-900 text-sm font-medium flex items-center gap-1">
                                    مشاهده
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-sm">هیچ سفارشی یافت نشد</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($orders->hasPages())
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                    {{ $orders->links() }}
                </div>
            @endif
        </div>

        <!-- Export Section -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">خروجی گزارش</h3>
                    <p class="text-sm text-gray-600 mt-1">گزارش فروش را دریافت کنید</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('reports.sales.export-pdf') }}?{{ http_build_query(request()->all()) }}"
                       class="bg-red-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-red-700 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        خروجی PDF
                    </a>
                    <button onclick="window.print()"
                            class="bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                        </svg>
                        پرینت
                    </button>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Sales Chart
        {{--document.addEventListener('DOMContentLoaded', function() {--}}
        {{--    const salesData = {!! json_encode($dailySales->pluck('total')) !!};--}}
        {{--    const salesLabels = {!! json_encode($dailySales->pluck('date')->map(function($date) {--}}
        {{--    return verta($date).format('j F');--}}
        {{--})) !!};--}}

            const options = {
                series: [{
                    name: 'فروش روزانه',
                    data: salesData
                }],
                chart: {
                    type: 'area',
                    height: 300,
                    fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                    toolbar: { show: true },
                    zoom: { enabled: false }
                },
                dataLabels: { enabled: false },
                stroke: {
                    curve: 'smooth',
                    width: 2.5
                },
                fill: {
                    type: 'gradient',
                    gradient: {
                        shadeIntensity: 0.8,
                        opacityFrom: 0.6,
                        opacityTo: 0.1,
                        stops: [0, 90, 100]
                    }
                },
                colors: ['#10b981'],
                xaxis: {
                    categories: salesLabels,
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
                    strokeDashArray: 4
                }
            };

            const chart = new ApexCharts(document.querySelector("#salesChart"), options);
            chart.render();

            // Auto-refresh every 5 minutes
            setInterval(() => {
                window.location.reload();
            }, 300000);
        });
    </script>
@endpush

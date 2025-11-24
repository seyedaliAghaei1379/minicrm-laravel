@extends('layouts.sidebar')

@section('title', 'گزارش پرداخت‌ها')
@section('page-title', 'گزارش پرداخت‌ها')

@section('content')
    <div class="min-h-screen bg-gray-50">
        <!-- Header -->
        <div class="bg-white shadow-sm border-b border-gray-200">
            <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-4">
                <div class="flex items-center justify-between">
                    <div>
                        <h1 class="text-2xl font-bold text-gray-900">گزارش پرداخت‌ها</h1>
                        <p class="mt-1 text-sm text-gray-500">مدیریت و پیگیری وضعیت پرداخت‌های سفارشات</p>
                    </div>
                    <div class="flex items-center space-x-3 space-x-reverse">
                        <button onclick="exportToPDF()" class="inline-flex items-center px-4 py-2 border border-red-600 text-sm font-medium rounded-md text-red-600 bg-white hover:bg-red-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-red-500">
                            <svg class="ml-2 -mr-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                            </svg>
                            خروجی PDF
                        </button>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6">
            <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6 mb-6">
                <form method="GET" action="{{ route('reports.payments') }}" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <!-- Date From -->
                    <div>
                        <label for="date_from" class="block text-sm font-medium text-gray-700 mb-1">از تاریخ</label>
                        <input type="date" id="date_from" name="date_from" value="{{ $dateFrom }}"
                               class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <!-- Date To -->
                    <div>
                        <label for="date_to" class="block text-sm font-medium text-gray-700 mb-1">تا تاریخ</label>
                        <input type="date" id="date_to" name="date_to" value="{{ $dateTo }}"
                               class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                    </div>

                    <!-- Payment Status -->
                    <div>
                        <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-1">وضعیت پرداخت</label>
                        <select id="payment_status" name="payment_status" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="paid" {{ request('payment_status') == 'paid' ? 'selected' : '' }}>پرداخت شده</option>
                            <option value="pending" {{ request('payment_status') == 'pending' ? 'selected' : '' }}>در انتظار پرداخت</option>
                            <option value="failed" {{ request('payment_status') == 'failed' ? 'selected' : '' }}>ناموفق</option>
                            <option value="refunded" {{ request('payment_status') == 'refunded' ? 'selected' : '' }}>عودت داده شده</option>
                        </select>
                    </div>

                    <!-- Order Status -->
                    <div>
                        <label for="order_status" class="block text-sm font-medium text-gray-700 mb-1">وضعیت سفارش</label>
                        <select id="order_status" name="order_status" class="block w-full border border-gray-300 rounded-md shadow-sm py-2 px-3 focus:outline-none focus:ring-blue-500 focus:border-blue-500 sm:text-sm">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="pending" {{ request('order_status') == 'pending' ? 'selected' : '' }}>در انتظار</option>
                            <option value="processing" {{ request('order_status') == 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                            <option value="shipped" {{ request('order_status') == 'shipped' ? 'selected' : '' }}>ارسال شده</option>
                            <option value="delivered" {{ request('order_status') == 'delivered' ? 'selected' : '' }}>تحویل داده شده</option>
                            <option value="cancelled" {{ request('order_status') == 'cancelled' ? 'selected' : '' }}>لغو شده</option>
                        </select>
                    </div>

                    <!-- Action Buttons -->
                    <div class="md:col-span-4 flex justify-end space-x-3 space-x-reverse pt-2">
                        <button type="submit" class="inline-flex items-center px-4 py-2 border border-transparent text-sm font-medium rounded-md shadow-sm text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            <svg class="ml-2 -mr-1 h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                            </svg>
                            اعمال فیلتر
                        </button>
                        <a href="{{ route('reports.payments') }}" class="inline-flex items-center px-4 py-2 border border-gray-300 text-sm font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500">
                            بازنشانی
                        </a>
                    </div>
                </form>
            </div>

            <!-- Stats Cards -->
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-6">
                <!-- Total Orders -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-4 flex-1">
                            <p class="text-sm font-medium text-gray-500">کل سفارشات</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_orders']) }}</p>
                        </div>
                    </div>
                </div>

                <!-- Total Revenue -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-4 flex-1">
                            <p class="text-sm font-medium text-gray-500">کل درآمد</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_revenue']) }} تومان</p>
                        </div>
                    </div>
                </div>

                <!-- Total Paid -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-purple-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-4 flex-1">
                            <p class="text-sm font-medium text-gray-500">پرداخت شده</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_paid']) }} تومان</p>
                        </div>
                    </div>
                </div>

                <!-- Total Pending -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <div class="flex items-center">
                        <div class="flex-shrink-0">
                            <div class="w-12 h-12 bg-orange-100 rounded-lg flex items-center justify-center">
                                <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                        </div>
                        <div class="mr-4 flex-1">
                            <p class="text-sm font-medium text-gray-500">در انتظار پرداخت</p>
                            <p class="text-2xl font-semibold text-gray-900">{{ number_format($stats['total_pending']) }} تومان</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Payment Distribution Chart -->
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
                <!-- Payment Status Distribution -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">توزیع وضعیت پرداخت</h3>
                    <div id="paymentStatusChart" class="h-64"></div>
                </div>

                <!-- Payment Trend -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">روند پرداخت‌ها</h3>
                    <div id="paymentTrendChart" class="h-64"></div>
                </div>
            </div>

            <!-- Orders Table -->
            <div class="bg-white shadow-sm rounded-lg border border-gray-200 overflow-hidden">
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                شماره سفارش
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                مشتری
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                تاریخ سفارش
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                مبلغ سفارش
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                وضعیت سفارش
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                وضعیت پرداخت
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                روش پرداخت
                            </th>
                            <th scope="col" class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                اقدامات
                            </th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($orders as $order)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">#{{ $order->order_number }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->id }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">{{ $order->customer->name }}</div>
                                    <div class="text-sm text-gray-500">{{ $order->customer->phone }}</div>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
{{--                                    {{ verta($order->ordered_at)->format('Y/m/d H:i') }}--}}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ number_format($order->final_price) }} تومان
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $order->status == 'delivered' ? 'bg-green-100 text-green-800' :
                                           ($order->status == 'processing' ? 'bg-blue-100 text-blue-800' :
                                           ($order->status == 'shipped' ? 'bg-purple-100 text-purple-800' :
                                           ($order->status == 'cancelled' ? 'bg-red-100 text-red-800' : 'bg-yellow-100 text-yellow-800'))) }}">
                                        {{ __("orders.status.{$order->status}") }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $order->payment_status == 'paid' ? 'bg-green-100 text-green-800' :
                                           ($order->payment_status == 'pending' ? 'bg-yellow-100 text-yellow-800' :
                                           ($order->payment_status == 'failed' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                        @if($order->payment_status == 'paid')
                                            <svg class="ml-1 -mr-0.5 h-3 w-3 text-green-800" fill="currentColor" viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3"/>
                                            </svg>
                                        @elseif($order->payment_status == 'pending')
                                            <svg class="ml-1 -mr-0.5 h-3 w-3 text-yellow-800" fill="currentColor" viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3"/>
                                            </svg>
                                        @else
                                            <svg class="ml-1 -mr-0.5 h-3 w-3 text-red-800" fill="currentColor" viewBox="0 0 8 8">
                                                <circle cx="4" cy="4" r="3"/>
                                            </svg>
                                        @endif
                                        {{ __("orders.payment_status.{$order->payment_status}") }}
                                    </span>
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                    {{ $order->payment_method ? __("orders.payment_method.{$order->payment_method}") : '---' }}
                                </td>
                                <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                    <div class="flex space-x-2 space-x-reverse">
                                        <a href="{{ route('orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-900">
                                            مشاهده
                                        </a>
                                        @if($order->payment_status == 'pending')
                                            <button onclick="markAsPaid({{ $order->id }})" class="text-green-600 hover:text-green-900">
                                                标记为已支付
                                            </button>
                                        @endif
                                        @if($order->payment_status == 'paid' && $order->status != 'cancelled')
                                            <button onclick="refundPayment({{ $order->id }})" class="text-orange-600 hover:text-orange-900">
                                                بازپرداخت
                                            </button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="px-6 py-12 text-center">
                                    <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    <h3 class="mt-2 text-sm font-medium text-gray-900">سفارشی یافت نشد</h3>
                                    <p class="mt-1 text-sm text-gray-500">هیچ سفارشی با فیلترهای انتخاب شده مطابقت ندارد.</p>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($orders->hasPages())
                    <div class="bg-white px-4 py-3 border-t border-gray-200 sm:px-6">
                        {{ $orders->links() }}
                    </div>
                @endif
            </div>

            <!-- Summary Section -->
            <div class="mt-6 grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Payment Summary -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">خلاصه پرداخت‌ها</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">نرخ تبدیل پرداخت:</span>
                            <span class="text-sm font-medium text-gray-900">
                            @php
                                $conversionRate = $stats['total_orders'] > 0 ?
                                    (($orders->where('payment_status', 'paid')->count() / $stats['total_orders']) * 100) : 0;
                            @endphp
                                {{ number_format($conversionRate, 1) }}%
                        </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">میانگین مبلغ پرداخت:</span>
                            <span class="text-sm font-medium text-gray-900">
                            @php
                                $avgPayment = $orders->where('payment_status', 'paid')->avg('final_price') ?? 0;
                            @endphp
                                {{ number_format($avgPayment) }} تومان
                        </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">کل پرداخت‌های ناموفق:</span>
                            <span class="text-sm font-medium text-red-600">
                            {{ $orders->where('payment_status', 'failed')->count() }}
                        </span>
                        </div>
                    </div>
                </div>

                <!-- Recent Payment Activities -->
                <div class="bg-white rounded-lg shadow-sm border border-gray-200 p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">فعالیت‌های اخیر پرداخت</h3>
                    <div class="space-y-3">
                        @php
                            $recentPayments = $orders->where('payment_status', 'paid')->sortByDesc('ordered_at')->take(3);
                        @endphp
                        @forelse($recentPayments as $payment)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center space-x-3 space-x-reverse">
                                    <div class="w-8 h-8 bg-green-100 rounded-full flex items-center justify-center">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-900">#{{ $payment->order_number }}</p>
                                        <p class="text-xs text-gray-500">{{ verta($payment->ordered_at)->format('H:i - Y/m/d') }}</p>
                                    </div>
                                </div>
                                <span class="text-sm font-medium text-green-600">
                                +{{ number_format($payment->final_price) }}
                            </span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center">هیچ پرداختی در این بازه زمانی وجود ندارد</p>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
        <script>
            function exportToPDF() {
                // Get current filter parameters
                const params = new URLSearchParams(window.location.search);

                // Redirect to PDF export endpoint with current filters
                window.location.href = '{{ route("reports.export.payments-pdf") }}?' + params.toString();
            }

            function markAsPaid(orderId) {
                if (confirm('آیا از标记 این سفارش به عنوان پرداخت شده اطمینان دارید؟')) {
                    fetch(`/orders/${orderId}/mark-paid`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert('خطا در标记 پرداخت');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('خطا در برقراری ارتباط');
                        });
                }
            }

            function refundPayment(orderId) {
                if (confirm('آیا از بازپرداخت این سفارش اطمینان دارید؟')) {
                    fetch(`/orders/${orderId}/refund`, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        }
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                location.reload();
                            } else {
                                alert('خطا در بازپرداخت');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            alert('خطا در برقراری ارتباط');
                        });
                }
            }

            // Payment Status Chart
            @php
                $paidCount = $orders->where('payment_status', 'paid')->count();
                $pendingCount = $orders->where('payment_status', 'pending')->count();
                $failedCount = $orders->where('payment_status', 'failed')->count();
                $refundedCount = $orders->where('payment_status', 'refunded')->count();
            @endphp

            const paymentStatusOptions = {
                series: [{{ $paidCount }}, {{ $pendingCount }}, {{ $failedCount }}, {{ $refundedCount }}],
                chart: {
                    type: 'donut',
                    height: 300,
                    fontFamily: 'Vazirmatn, Tahoma, sans-serif'
                },
                labels: ['پرداخت شده', 'در انتظار', 'ناموفق', 'عودت داده شده'],
                colors: ['#10B981', '#FBBF24', '#EF4444', '#6366F1'],
                legend: {
                    position: 'bottom',
                    fontSize: '12px'
                },
                dataLabels: {
                    enabled: true,
                    formatter: function(val) {
                        return Math.round(val) + "%"
                    }
                },
                plotOptions: {
                    pie: {
                        donut: {
                            size: '55%',
                            labels: {
                                show: true,
                                total: {
                                    show: true,
                                    label: 'کل سفارشات',
                                    fontSize: '14px',
                                    formatter: function(w) {
                                        return w.globals.seriesTotals.reduce((a, b) => a + b, 0)
                                    }
                                }
                            }
                        }
                    }
                }
            };

            const paymentStatusChart = new ApexCharts(document.querySelector("#paymentStatusChart"), paymentStatusOptions);
            paymentStatusChart.render();

            // Payment Trend Chart (Last 7 days)
            @php
                $trendData = [];
                $trendLabels = [];
                for ($i = 6; $i >= 0; $i--) {
                    $date = now()->subDays($i)->format('Y-m-d');
                    $dailyTotal = $orders->where('payment_status', 'paid')
                                        ->where('ordered_at', '>=', $date . ' 00:00:00')
                                        ->where('ordered_at', '<=', $date . ' 23:59:59')
                                        ->sum('final_price');
                    $trendData[] = $dailyTotal;
                    $trendLabels[] = verta($date)->format('m/d');
                }
            @endphp

            const paymentTrendOptions = {
                series: [{
                    name: 'مبلغ پرداختی',
                    data: {!! json_encode($trendData) !!}
                }],
                chart: {
                    type: 'line',
                    height: 300,
                    fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                    toolbar: { show: false }
                },
                colors: ['#3B82F6'],
                stroke: {
                    width: 3,
                    curve: 'smooth'
                },
                markers: {
                    size: 5,
                    hover: {
                        size: 7
                    }
                },
                xaxis: {
                    categories: {!! json_encode($trendLabels) !!},
                    labels: {
                        style: {
                            fontSize: '11px'
                        }
                    }
                },
                yaxis: {
                    labels: {
                        formatter: function(value) {
                            return value.toLocaleString('fa-IR');
                        },
                        style: {
                            fontSize: '11px'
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
                    borderColor: '#E5E7EB',
                    strokeDashArray: 4
                }
            };

            const paymentTrendChart = new ApexCharts(document.querySelector("#paymentTrendChart"), paymentTrendOptions);
            paymentTrendChart.render();
        </script>
    @endpush
@endsection

@extends('layouts.sidebar')

@section('title', 'گزارش مشتریان')
@section('page-title', 'گزارش مشتریان')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-zinc-100 to-gray-200 space-y-6 p-4 md:p-6">

        <!-- Header Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- کل مشتریان -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-blue-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-xs font-medium mb-1">کل مشتریان</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_customers']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">مشتری</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- مجموع فروش -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-green-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-xs font-medium mb-1">مجموع فروش</p>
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

            <!-- میانگین خرید -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">میانگین خرید</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['average_order_value']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- برترین مشتری -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-orange-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">برترین مشتری</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['top_customer_revenue']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"></path>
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
                    <a href="{{ route('reports.customers') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors">
                        ریست
                    </a>
                </div>
            </form>
        </div>

        <!-- Top Customers -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-5">
            <!-- مشتریان برتر -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 lg:col-span-1">
                <h3 class="text-base font-semibold text-gray-800 mb-4">مشتریان برتر</h3>
                <div class="space-y-4">
                    @foreach($topCustomers as $index => $customer)
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="flex items-center gap-3">
                                <div class="w-8 h-8 bg-gradient-to-r from-blue-500 to-purple-600 rounded-full flex items-center justify-center text-white text-xs font-bold">
                                    {{ $index + 1 }}
                                </div>
                                <div class="text-right">
                                    <div class="text-sm font-medium text-gray-900">{{ $customer->name }}</div>
                                    <div class="text-xs text-gray-500">{{ $customer->orders_count }} سفارش</div>
                                </div>
                            </div>
                            <div class="text-left">
                                <div class="text-sm font-semibold text-green-600">
                                    {{ number_format($customer->total_spent) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>

            <!-- Customers Table -->
            <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200 lg:col-span-2">
                <div class="p-5 border-b border-zinc-200">
                    <div class="flex items-center justify-between">
                        <h3 class="text-base font-semibold text-gray-800">لیست مشتریان</h3>
                        <div class="text-sm text-gray-500">
                            {{ $customers->total() }} مشتری یافت شد
                        </div>
                    </div>
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead class="bg-gray-50 border-b border-gray-200">
                        <tr>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مشتری</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">اطلاعات تماس</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تعداد سفارشات</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مجموع خرید</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">میانگین خرید</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @forelse($customers as $customer)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <!-- مشتری -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-3">
                                        <div class="flex-shrink-0 w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                            </svg>
                                        </div>
                                        <div class="text-right">
                                            <div class="text-sm font-medium text-gray-900">{{ $customer->name }}</div>
                                            <div class="text-xs text-gray-500">
                                                @if($customer->company_name)
                                                    {{ $customer->company_name }}
                                                @else
                                                    شخصی
                                                @endif
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- اطلاعات تماس -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">{{ $customer->mobile ?? $customer->phone }}</div>
                                    <div class="text-xs text-gray-500">{{ $customer->email }}</div>
                                </td>

                                <!-- تعداد سفارشات -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-center font-medium text-gray-900">
                                        {{ number_format($customer->orders_count) }}
                                    </div>
                                </td>

                                <!-- مجموع خرید -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm font-medium text-gray-900">
                                        {{ number_format($customer->total_spent) }}
                                    </div>
                                    <div class="text-xs text-gray-500">تومان</div>
                                </td>

                                <!-- میانگین خرید -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="text-sm text-gray-900">
                                        {{ number_format($customer->total_spent / max($customer->orders_count, 1)) }}
                                    </div>
                                    <div class="text-xs text-gray-500">تومان</div>
                                </td>

                                <!-- وضعیت -->
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $customer->status == 'active' ? 'bg-green-100 text-green-800' :
                                           ($customer->status == 'inactive' ? 'bg-gray-100 text-gray-800' : 'bg-orange-100 text-orange-800') }}">
                                        {{ $customer->status_text }}
                                    </span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-4 py-8 text-center text-gray-500">
                                    <div class="flex flex-col items-center justify-center gap-2">
                                        <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        </svg>
                                        <p class="text-sm">هیچ مشتری‌ای یافت نشد</p>
                                    </div>
                                </td>
                            </tr>
                        @endforelse
                        </tbody>
                    </table>
                </div>

                <!-- Pagination -->
                @if($customers->hasPages())
                    <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                        {{ $customers->links() }}
                    </div>
                @endif
            </div>
        </div>

        <!-- Export Section -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">خروجی گزارش</h3>
                    <p class="text-sm text-gray-600 mt-1">گزارش مشتریان را دریافت کنید</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('reports.customers') }}?{{ http_build_query(request()->all()) }}&export=excel"
                       class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        خروجی Excel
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
    <script>
        // Customer analysis chart
        document.addEventListener('DOMContentLoaded', function() {
            // Add hover effects for customer rows
            const customerRows = document.querySelectorAll('tbody tr');
            customerRows.forEach(row => {
                row.addEventListener('click', function() {
                    const customerName = this.querySelector('.text-sm.font-medium').textContent;
                    // You can add modal or redirect logic here
                    console.log('Clicked customer:', customerName);
                });
            });

            // Auto-refresh every 10 minutes
            setInterval(() => {
                window.location.reload();
            }, 600000);
        });
    </script>
@endpush

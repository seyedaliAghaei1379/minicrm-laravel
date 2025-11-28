@extends('layouts.sidebar')

@section('title', 'تراکنش‌های انبار')
@section('page-title', 'تراکنش‌های انبار - ' . $warehouse->name)

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">تراکنش‌های انبار</h1>
                <p class="text-gray-600 mt-1">انبار: {{ $warehouse->name }} - کد: {{ $warehouse->code }}</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <button id="filter-toggle"
                        class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                    </svg>
                    فیلترها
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

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-5 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">کل تراکنش‌ها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $transactions->total() }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">دریافت‌ها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $receiveCount }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">صدورها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $issueCount }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">انتقال‌ها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $transferCount }}</h3>
                    </div>
                    <div class="bg-purple-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-red-500 to-red-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm">تعدیل‌ها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $adjustmentCount ?? 0 }}</h3>
                    </div>
                    <div class="bg-red-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters Section -->
        <div id="filters-section" class="bg-white rounded-xl shadow-lg p-5 hidden">
            <form action="{{ route('warehouses.transactions', $warehouse) }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">نوع تراکنش</label>
                        <select name="type"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه انواع</option>
                            <option value="receive" {{ request('type') == 'receive' ? 'selected' : '' }}>دریافت</option>
                            <option value="issue" {{ request('type') == 'issue' ? 'selected' : '' }}>صدور</option>
                            <option value="transfer" {{ request('type') == 'transfer' ? 'selected' : '' }}>انتقال</option>
                            <option value="adjustment" {{ request('type') == 'adjustment' ? 'selected' : '' }}>تعدیل</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">از تاریخ</label>
                        <input type="date" name="date_from"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ request('date_from') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تا تاریخ</label>
                        <input type="date" name="date_to"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               value="{{ request('date_to') }}">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="محصول، کاربر..."
                               value="{{ request('search') }}">
                    </div>
                </div>

                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('warehouses.transactions', $warehouse) }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- Transactions Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">لیست تراکنش‌ها</h3>
                <div class="text-sm text-gray-600">
                    نمایش {{ $transactions->firstItem() }} تا {{ $transactions->lastItem() }} از {{ $transactions->total() }} تراکنش
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">شناسه</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاریخ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">نوع</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تعداد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">هزینه واحد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">کاربر</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">جزئیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($transactions as $transaction)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                #{{ $transaction->id }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                <div>{{ jdate($transaction->transaction_date)->format('Y/m/d') }}</div>
                                <div class="text-xs text-gray-400">{{ jdate($transaction->transaction_date)->format('H:i') }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @php
                                    $typeConfig = [
                                        'IN' => ['color' => 'green', 'icon' => '↓', 'label' => 'دریافت'],
                                        'OUT' => ['color' => 'red', 'icon' => '↑', 'label' => 'صدور'],
                                        'TRANSFER' => ['color' => 'blue', 'icon' => '↔', 'label' => 'انتقال'],
                                        'ADJUSTMENT' => ['color' => 'orange', 'icon' => '↻', 'label' => 'تعدیل'],
                                    ];
                                    $config = $typeConfig[$transaction->transaction_type] ?? ['color' => 'gray', 'icon' => '?', 'label' => 'نامشخص'];
                                @endphp
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $config['color'] }}-100 text-{{ $config['color'] }}-800">
                                    {{ $config['icon'] }} {{ $config['label'] }}
                                </span>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-8 w-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                    <div class="mr-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $transaction->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $transaction->product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                <div class="flex items-center gap-2">
                                    <span>{{ number_format($transaction->quantity) }}</span>
                                    <span class="text-xs text-gray-400">{{ $transaction->product->unit }}</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                @if($transaction->unit_cost)
                                    {{ number_format($transaction->unit_cost) }} تومان
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                {{ $transaction->creator->name ?? 'سیستم' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <button onclick="showTransactionDetails({{ $transaction->id }})"
                                        class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                        title="مشاهده جزئیات">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ تراکنشی یافت نشد</p>
                                    <p class="text-sm">تراکنش‌های انبار در اینجا نمایش داده می‌شوند.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($transactions->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            نمایش
                            <span class="font-medium text-gray-800">{{ $transactions->firstItem() }}</span>
                            تا
                            <span class="font-medium text-gray-800">{{ $transactions->lastItem() }}</span>
                            از
                            <span class="font-medium text-gray-800">{{ $transactions->total() }}</span>
                            نتیجه
                        </div>

                        <div class="flex items-center gap-1">
                            <a href="{{ $transactions->previousPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ $transactions->onFirstPage()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </a>

                            <div class="flex items-center gap-1 mx-2">
                                @php
                                    $current = $transactions->currentPage();
                                    $last = $transactions->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @for($i = $start; $i <= $end; $i++)
                                    <a href="{{ $transactions->url($i) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200 min-w-[40px] text-center
                                  {{ $i == $current
                                     ? 'bg-blue-500 border-blue-500 text-white shadow-lg shadow-blue-500/25'
                                     : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500' }}">
                                        {{ $i }}
                                    </a>
                                @endfor
                            </div>

                            <a href="{{ $transactions->nextPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ !$transactions->hasMorePages()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                بعدی
                                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Transaction Details Modal -->
    <div id="transaction-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-y-auto">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">جزئیات تراکنش</h3>
                <p class="text-sm text-gray-600 mt-1" id="transaction-title"></p>
            </div>

            <div class="p-6 space-y-4" id="transaction-details">
                <!-- Details will be loaded here -->
            </div>

            <div class="p-6 border-t border-gray-200">
                <button type="button" onclick="closeTransactionModal()"
                        class="w-full bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                    بستن
                </button>
            </div>
        </div>
    </div>

    <script>
        // Toggle filters section
        document.getElementById('filter-toggle').addEventListener('click', function() {
            document.getElementById('filters-section').classList.toggle('hidden');
        });

        // Show transaction details
        async function showTransactionDetails(transactionId) {
            try {
                const response = await fetch(`/warehouse-transactions/${transactionId}`);

                if (!response.ok) {
                    throw new Error('تراکنش یافت نشد');
                }

                const transaction = await response.json();

                document.getElementById('transaction-title').textContent =
                    `تراکنش #${transaction.id} - ${getTypeLabel(transaction.transaction_type)}`;

                document.getElementById('transaction-details').innerHTML = `
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-800 mb-2">اطلاعات پایه</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">شناسه:</span>
                            <span class="font-medium">#${transaction.id}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">تاریخ:</span>
                            <span class="font-medium">${new Date(transaction.transaction_date).toLocaleDateString('fa-IR')}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">نوع:</span>
                            <span class="font-medium">${getTypeLabel(transaction.transaction_type)}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">وضعیت:</span>
                            <span class="font-medium ${transaction.status === 'APPROVED' ? 'text-green-600' : 'text-orange-600'}">
                                ${getStatusLabel(transaction.status)}
                            </span>
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 rounded-lg p-4">
                    <h4 class="font-medium text-gray-800 mb-2">اطلاعات محصول</h4>
                    <div class="space-y-2 text-sm">
                        <div class="flex justify-between">
                            <span class="text-gray-600">محصول:</span>
                            <span class="font-medium">${transaction.product.name}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">کد:</span>
                            <span class="font-medium">${transaction.product.sku}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">انبار:</span>
                            <span class="font-medium">${transaction.warehouse.name}</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="text-gray-600">تعداد:</span>
                            <span class="font-medium">${transaction.quantity.toLocaleString()} ${transaction.product.unit}</span>
                        </div>
                        ${transaction.unit_cost ? `
                        <div class="flex justify-between">
                            <span class="text-gray-600">هزینه واحد:</span>
                            <span class="font-medium">${transaction.unit_cost.toLocaleString()} تومان</span>
                        </div>
                        ` : ''}
                    </div>
                </div>
            </div>

            ${transaction.notes ? `
            <div class="bg-yellow-50 border border-yellow-200 rounded-lg p-4">
                <h4 class="font-medium text-yellow-800 mb-2">توضیحات</h4>
                <p class="text-sm text-yellow-700">${transaction.notes}</p>
            </div>
            ` : ''}

            ${transaction.batch_details && transaction.batch_details.length > 0 ? `
            <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                <h4 class="font-medium text-blue-800 mb-2">جزئیات بچ‌ها</h4>
                <div class="space-y-2">
                    ${transaction.batch_details.map(batch => `
                        <div class="flex justify-between items-center text-sm">
                            <div>
                                <span class="text-blue-700 font-medium">${batch.batch_number}</span>
                                <span class="text-blue-600 text-xs mr-2">(${batch.quantity_used} واحد)</span>
                            </div>
                            <span class="font-medium">${(batch.total_cost || batch.quantity_used * batch.unit_cost).toLocaleString()} تومان</span>
                        </div>
                    `).join('')}
                </div>
            </div>
            ` : ''}
        `;

                document.getElementById('transaction-modal').classList.remove('hidden');
            } catch (error) {
                console.error('Error loading transaction details:', error);
                alert('خطا در بارگذاری جزئیات تراکنش');
            }
        }

        // Helper functions
        function getTypeLabel(type) {
            const types = {
                'IN': 'دریافت',
                'OUT': 'صدور',
                'TRANSFER': 'انتقال',
                'ADJUSTMENT': 'تعدیل'
            };
            return types[type] || type;
        }

        function getStatusLabel(status) {
            const statuses = {
                'PENDING': 'در انتظار',
                'APPROVED': 'تایید شده',
                'REJECTED': 'رد شده',
                'COMPLETED': 'تکمیل شده'
            };
            return statuses[status] || status;
        }

        // Close modal on outside click
        document.getElementById('transaction-modal').addEventListener('click', function(e) {
            if (e.target === this) {
                closeTransactionModal();
            }
        });
        function closeTransactionModal() {
            // مخفی کردن modal
            document.getElementById('transaction-modal').classList.add('hidden');

            // پاک کردن محتوای modal (اختیاری - برای جلوگیری از نمایش داده‌های قدیمی)
            document.getElementById('transaction-details').innerHTML = '';
            document.getElementById('transaction-title').textContent = '';

            // غیرفعال کردن scroll بدن وقتی modal بسته می‌شود
            document.body.style.overflow = 'auto';
        }
    </script>
@endsection

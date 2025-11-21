@extends('layouts.sidebar')

@section('title', 'گزارش موجودی انبار - ' . $warehouse->name)
@section('page-title', 'گزارش موجودی انبار')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-blue-100 p-4 rounded-xl">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">گزارش موجودی انبار</h1>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-gray-600">{{ $warehouse->name }}</span>
                        <span class="text-gray-500">{{ $warehouse->code }}</span>
                        <span class="text-xs text-gray-400">تاریخ گزارش: {{ jdate()->format('Y/m/d') }}</span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <button onclick="window.print()"
                        class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    چاپ گزارش
                </button>
                <button id="export-excel"
                        class="bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                    </svg>
                    خروجی Excel
                </button>
                <a href="{{ route('warehouses.show', $warehouse) }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- Report Filters -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">فیلترهای گزارش</h3>
            <form id="report-filters" class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">دسته‌بندی</label>
                    <select name="category_id" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">همه دسته‌بندی‌ها</option>
                        @foreach(\App\Models\ProductCategory::active()->get() as $category)
                            <option value="{{ $category->id }}">{{ $category->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">وضعیت موجودی</label>
                    <select name="stock_status" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="">همه وضعیت‌ها</option>
                        <option value="in_stock">موجود</option>
                        <option value="low_stock">موجودی کم</option>
                        <option value="out_of_stock">ناموجود</option>
                        <option value="over_stock">موجودی زیاد</option>
                    </select>
                </div>
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">مرتب‌سازی بر اساس</label>
                    <select name="sort_by" class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="quantity_asc">کمترین موجودی</option>
                        <option value="quantity_desc">بیشترین موجودی</option>
                        <option value="value_asc">کمترین ارزش</option>
                        <option value="value_desc">بیشترین ارزش</option>
                        <option value="name_asc">نام محصول (صعودی)</option>
                        <option value="name_desc">نام محصول (نزولی)</option>
                    </select>
                </div>
                <div class="flex items-end">
                    <button type="submit"
                            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال فیلتر
                    </button>
                </div>
            </form>
        </div>

        <!-- Summary Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">کل محصولات</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $report->count() }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">کل واحدها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($report->sum('physical_quantity')) }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">ارزش کل موجودی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($report->sum('total_value')) }}</h3>
                    </div>
                    <div class="bg-purple-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">میانگین ارزش هر محصول</p>
                        <h3 class="text-2xl font-bold mt-1">
                            @php
                                $avgValue = $report->count() > 0 ? $report->sum('total_value') / $report->count() : 0;
                            @endphp
                            {{ number_format($avgValue) }}
                        </h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Inventory Report Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <h3 class="text-lg font-semibold text-gray-800">لیست موجودی‌ها</h3>
                <div class="flex items-center gap-2 text-sm text-gray-600">
                    <span>تعداد رکوردها:</span>
                    <span class="font-medium text-gray-800">{{ $report->count() }}</span>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="inventory-table">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">دسته‌بندی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی فیزیکی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">میانگین قیمت تمام شده</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ارزش موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($report as $inventory)
                        @php
                            $product = $inventory->product;
                            $stockStatus = $product->stock_status;
                            $statusColor = match($stockStatus) {
                                'out_of_stock' => 'red',
                                'low_stock' => 'orange',
                                'over_stock' => 'blue',
                                'in_stock' => 'green',
                                default => 'gray'
                            };
                            $statusText = match($stockStatus) {
                                'out_of_stock' => 'ناموجود',
                                'low_stock' => 'موجودی کم',
                                'over_stock' => 'موجودی زیاد',
                                'in_stock' => 'موجود',
                                default => 'نامشخص'
                            };
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $loop->iteration }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    @if($product->image)
                                        <img src="{{ asset('storage/' . $product->image) }}"
                                             alt="{{ $product->name }}"
                                             class="h-10 w-10 rounded-lg object-cover">
                                    @else
                                        <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                            </svg>
                                        </div>
                                    @endif
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $product->name }}</div>
                                        <div class="text-sm text-gray-500">{{ $product->sku }}</div>
                                        <div class="text-xs text-gray-400">{{ $product->unit }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $product->category->name ?? 'بدون دسته‌بندی' }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <span class="text-sm font-medium text-gray-900">{{ number_format($inventory->physical_quantity, 2) }}</span>
                                    <span class="text-xs text-gray-500">{{ $product->unit }}</span>
                                </div>
                                @if($product->min_stock)
                                    <div class="text-xs text-gray-500 mt-1">
                                        حداقل: {{ $product->min_stock }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($inventory->average_cost) }} تومان
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($inventory->total_value) }} تومان
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ number_format($inventory->physical_quantity * $inventory->average_cost) }} تومان
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-{{ $statusColor }}-100 text-{{ $statusColor }}-800">
                                    {{ $statusText }}
                                </span>
                                @if($stockStatus === 'low_stock')
                                    <div class="text-xs text-{{ $statusColor }}-600 mt-1">
                                        {{ number_format($inventory->physical_quantity - $product->min_stock) }} واحد کمتر از حداقل
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده محصول">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('warehouses.adjust-form', ['warehouse' => $warehouse, 'product_id' => $product->id]) }}"
                                       class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors"
                                       title="تعدیل موجودی">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('products.batches', $product) }}?warehouse_id={{ $warehouse->id }}"
                                       class="text-purple-600 hover:text-purple-900 bg-purple-50 hover:bg-purple-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده بچ‌ها">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ موجودی یافت نشد</p>
                                    <p class="text-sm mb-4">در این انبار هیچ محصولی موجود نیست</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Summary Footer -->
            @if($report->count() > 0)
                <div class="bg-gray-50 border-t border-gray-200 p-4">
                    <div class="grid grid-cols-1 md:grid-cols-4 gap-4 text-sm">
                        <div class="text-center">
                            <span class="text-gray-600">تعداد کل محصولات:</span>
                            <span class="font-medium text-gray-800 mr-2">{{ $report->count() }}</span>
                        </div>
                        <div class="text-center">
                            <span class="text-gray-600">مجموع واحدها:</span>
                            <span class="font-medium text-gray-800 mr-2">{{ number_format($report->sum('physical_quantity')) }}</span>
                        </div>
                        <div class="text-center">
                            <span class="text-gray-600">ارزش کل موجودی:</span>
                            <span class="font-medium text-gray-800 mr-2">{{ number_format($report->sum('total_value')) }} تومان</span>
                        </div>
                        <div class="text-center">
                            <span class="text-gray-600">میانگین ارزش هر محصول:</span>
                            <span class="font-medium text-gray-800 mr-2">
                                @php
                                    $avgValue = $report->count() > 0 ? $report->sum('total_value') / $report->count() : 0;
                                @endphp
                                {{ number_format($avgValue) }} تومان
                            </span>
                        </div>
                    </div>
                </div>
            @endif
        </div>

        <!-- Charts Section -->
        @if($report->count() > 0)
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- Stock Value Distribution -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">توزیع ارزش موجودی</h3>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="valueDistributionChart"></canvas>
                    </div>
                </div>

                <!-- Stock Status Overview -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">وضعیت موجودی‌ها</h3>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="stockStatusChart"></canvas>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Print Styles -->
    <style>
        @media print {
            .sidebar, .bg-gray-100, button, a, [class*="shadow"] {
                display: none !important;
            }
            .bg-white {
                background: white !important;
                box-shadow: none !important;
            }
            .rounded-xl {
                border-radius: 0 !important;
            }
            .p-6 {
                padding: 1rem !important;
            }
            .space-y-6 > * + * {
                margin-top: 1rem !important;
            }
            #report-filters, .flex-wrap {
                display: none !important;
            }
        }
    </style>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Export to Excel
            document.getElementById('export-excel').addEventListener('click', function() {
                // Simulate Excel export
                const table = document.getElementById('inventory-table');
                let csv = [];

                // Headers
                let headers = [];
                table.querySelectorAll('thead th').forEach(th => {
                    headers.push(th.textContent.trim());
                });
                csv.push(headers.join(','));

                // Rows
                table.querySelectorAll('tbody tr').forEach(row => {
                    let rowData = [];
                    row.querySelectorAll('td').forEach(cell => {
                        // Remove action buttons and icons from export
                        if (!cell.querySelector('a, button')) {
                            rowData.push(cell.textContent.trim().replace(/,/g, ''));
                        }
                    });
                    csv.push(rowData.join(','));
                });

                // Download
                const csvContent = "data:text/csv;charset=utf-8," + csv.join('\n');
                const encodedUri = encodeURI(csvContent);
                const link = document.createElement("a");
                link.setAttribute("href", encodedUri);
                link.setAttribute("download", "inventory-report-{{ $warehouse->code }}-{{ date('Y-m-d') }}.csv");
                document.body.appendChild(link);
                link.click();
                document.body.removeChild(link);
            });

            // Initialize Charts
            @if($report->count() > 0)
            initializeCharts();
            @endif

            function initializeCharts() {
                // Value Distribution Chart
                const valueCtx = document.getElementById('valueDistributionChart').getContext('2d');
                const valueChart = new Chart(valueCtx, {
                    type: 'doughnut',
                    data: {
                        labels: ['بالاترین ارزش', 'ارزش متوسط', 'پایین‌ترین ارزش'],
                        datasets: [{
                            data: [
                                {{ $report->sortByDesc('total_value')->take(5)->sum('total_value') }},
                                {{ $report->sum('total_value') - $report->sortByDesc('total_value')->take(5)->sum('total_value') - $report->sortBy('total_value')->take(5)->sum('total_value') }},
                                {{ $report->sortBy('total_value')->take(5)->sum('total_value') }}
                            ],
                            backgroundColor: [
                                '#10B981',
                                '#3B82F6',
                                '#EF4444'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                position: 'bottom',
                                rtl: true
                            }
                        }
                    }
                });

                // Stock Status Chart
                const statusCtx = document.getElementById('stockStatusChart').getContext('2d');

                // Count products by status
                const statusCounts = {
                    in_stock: {{ $report->filter(fn($item) => $item->product->stock_status === 'in_stock')->count() }},
                    low_stock: {{ $report->filter(fn($item) => $item->product->stock_status === 'low_stock')->count() }},
                    out_of_stock: {{ $report->filter(fn($item) => $item->product->stock_status === 'out_of_stock')->count() }},
                    over_stock: {{ $report->filter(fn($item) => $item->product->stock_status === 'over_stock')->count() }}
                };

                const statusChart = new Chart(statusCtx, {
                    type: 'bar',
                    data: {
                        labels: ['موجود', 'موجودی کم', 'ناموجود', 'موجودی زیاد'],
                        datasets: [{
                            label: 'تعداد محصولات',
                            data: [
                                statusCounts.in_stock,
                                statusCounts.low_stock,
                                statusCounts.out_of_stock,
                                statusCounts.over_stock
                            ],
                            backgroundColor: [
                                '#10B981',
                                '#F59E0B',
                                '#EF4444',
                                '#3B82F6'
                            ]
                        }]
                    },
                    options: {
                        responsive: true,
                        maintainAspectRatio: false,
                        plugins: {
                            legend: {
                                display: false
                            }
                        },
                        scales: {
                            y: {
                                beginAtZero: true,
                                ticks: {
                                    stepSize: 1
                                }
                            }
                        }
                    }
                });
            }

            // Filter form submission
            document.getElementById('report-filters').addEventListener('submit', function(e) {
                e.preventDefault();
                // In a real implementation, this would submit the form and reload the page with filters
                // For now, we'll just show a message
                alert('فیلترها اعمال شدند (در نسخه واقعی، صفحه با فیلترهای جدید بارگذاری می‌شود)');
            });
        });
    </script>
@endsection

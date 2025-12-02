@extends('layouts.sidebar')

@section('title', 'انتخاب دسته‌ها')
@section('page-title', 'انتخاب دسته‌ها برای سفارش')
@section('content')
    <div class="space-y-6">
        <!-- هدر و ناوبری -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">انتخاب دسته‌های موجودی</h2>
                <p class="text-gray-600 mt-1">انتخاب دسته‌های FIFO برای سفارش #{{ $order->order_number }}</p>
            </div>
            <div class="flex justify-end gap-2">
                <form id="batchForm" action="{{ route('orders.adjust-reservation', $order) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <input type="hidden" name="item_id" id="selected_item_id">
                    <input type="hidden" name="batches" id="selected_batches">
                    <button type="submit" id="submitBtn"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg opacity-50 cursor-not-allowed">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        ثبت رزرو دسته‌ها
                    </button>
                </form>
                <a href="{{ route('orders.show', $order) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- اطلاعات سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">شماره سفارش</p>
                            <p class="text-lg font-semibold">{{ $order->order_number }}</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">مشتری</p>
                            <p class="text-lg font-semibold">{{ $order->customer->name }}</p>
                        </div>
                    </div>
                </div>
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">انبار</p>
                            <p class="text-lg font-semibold">{{ $order->warehouse->name }}</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- لیست آیتم‌های سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                اقلام سفارش
            </h3>

            <div class="space-y-6">
                @foreach($order->items as $index => $item)
                    <div class="border border-gray-200 rounded-xl p-6 hover:border-blue-300 transition-all batch-section"
                         data-item-id="{{ $item->id }}"
                         data-required-qty="{{ $item->quantity }}"
                         data-product-id="{{ $item->product_id }}">
                        <!-- هدر آیتم -->
                        <div class="flex flex-col md:flex-row md:items-center justify-between mb-6">
                            <div class="flex items-start gap-4 mb-4 md:mb-0">
                                <div class="w-12 h-12 bg-blue-50 rounded-lg flex items-center justify-center">
                                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="text-lg font-semibold text-gray-800">{{ $item->product->name }}</h4>
                                    <div class="flex flex-wrap gap-4 mt-2">
                                <span class="text-sm text-gray-600">
                                    <span class="font-medium">SKU:</span> {{ $item->product->sku }}
                                </span>
                                        <span class="text-sm text-gray-600">
                                    <span class="font-medium">واحد:</span> {{ $item->product->unit }}
                                </span>
                                    </div>
                                </div>
                            </div>

                            <div class="flex flex-wrap gap-4">
                                <div class="bg-blue-50 px-4 py-2 rounded-lg">
                                    <span class="text-sm text-gray-600">تعداد سفارش:</span>
                                    <span class="text-lg font-semibold text-blue-700">{{ number_format($item->quantity) }}</span>
                                </div>
                                <div class="bg-green-50 px-4 py-2 rounded-lg">
                                    <span class="text-sm text-gray-600">موجودی کل:</span>
                                    <span class="text-lg font-semibold text-green-700">{{ number_format($item->available_stock) }}</span>
                                </div>
                                <div class="bg-purple-50 px-4 py-2 rounded-lg">
                                    <span class="text-sm text-gray-600">قیمت واحد:</span>
                                    <span class="text-lg font-semibold text-purple-700">{{ number_format($item->unit_price) }} تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- دسته‌های موجود -->
                        <div class="mb-6">
                            <h5 class="text-sm font-medium text-gray-700 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                دسته‌های موجود (FIFO)
                            </h5>

                            <div class="overflow-x-auto">
                                <table class="min-w-full divide-y divide-gray-200">
                                    <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            انتخاب
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            شماره دسته
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            تاریخ ورود
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            تاریخ انقضا
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            موجودی
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            هزینه واحد
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            انتخاب تعداد
                                        </th>
                                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                            مجموع هزینه
                                        </th>
                                    </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                    @foreach($item->batches as $batchIndex => $batch)
                                        <tr class="batch-row" data-batch-id="{{ $batch->id }}">
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <input type="checkbox"
                                                       class="batch-checkbox w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                                                       data-batch-id="{{ $batch->id }}"
                                                       data-max-qty="{{ $batch->remaining_quantity }}"
                                                       data-unit-cost="{{ $batch->unit_cost }}">
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                        <span class="px-3 py-1 text-xs font-medium bg-gray-100 text-gray-800 rounded-full">
                                            {{ $batch->batch_number }}
                                        </span>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap text-sm text-gray-900">
                                                {{ verta($batch->received_date)->format('Y/m/d') }}
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                @if($batch->expiry_date)
                                                    @php
                                                        $expiryDate = \Carbon\Carbon::parse($batch->expiry_date);
                                                        $daysLeft = now()->diffInDays($expiryDate, false);
                                                    @endphp
                                                    <div class="flex items-center gap-2">
                                                <span class="text-sm {{ $daysLeft <= 30 ? 'text-red-600' : 'text-gray-900' }}">
                                                    {{ verta($batch->expiry_date)->format('Y/m/d') }}
                                                </span>
                                                        @if($daysLeft <= 30)
                                                            <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded">
                                                        {{ $daysLeft > 0 ? $daysLeft . ' روز' : 'منقضی' }}
                                                    </span>
                                                        @endif
                                                    </div>
                                                @else
                                                    <span class="text-sm text-gray-500">ندارد</span>
                                                @endif
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ number_format($batch->remaining_quantity) }}
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900">
                                                    {{ number_format($batch->unit_cost) }} تومان
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="flex items-center gap-2">
                                                    <input type="number"
                                                           class="batch-qty w-24 px-3 py-1.5 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                           min="0"
                                                           max="{{ $batch->remaining_quantity }}"
                                                           step="0.001"
                                                           value="0"
                                                           disabled
                                                           data-batch-id="{{ $batch->id }}">
                                                    <span class="text-sm text-gray-500">{{ $item->product->unit }}</span>
                                                </div>
                                            </td>
                                            <td class="px-4 py-3 whitespace-nowrap">
                                                <div class="text-sm font-medium text-gray-900 batch-total-cost" data-batch-id="{{ $batch->id }}">
                                                    ۰ تومان
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <!-- خلاصه انتخاب -->
                        <div class="bg-gray-50 rounded-xl p-4">
                            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                                <div class="text-center p-3 bg-white rounded-lg border">
                                    <div class="text-sm text-gray-500">تعداد انتخاب شده</div>
                                    <div class="text-2xl font-bold text-blue-600 selected-qty-{{ $item->id }}">0</div>
                                    <div class="text-xs text-gray-400">از {{ number_format($item->quantity) }}</div>
                                </div>
                                <div class="text-center p-3 bg-white rounded-lg border">
                                    <div class="text-sm text-gray-500">هزینه کل انتخاب</div>
                                    <div class="text-2xl font-bold text-green-600 selected-cost-{{ $item->id }}">۰ تومان</div>
                                    <div class="text-xs text-gray-400">میانگین: <span class="avg-cost-{{ $item->id }}">۰</span> تومان</div>
                                </div>
                                <div class="text-center p-3 bg-white rounded-lg border">
                                    <div class="text-sm text-gray-500">مانده برای انتخاب</div>
                                    <div class="text-2xl font-bold {{ $item->quantity > 0 ? 'text-orange-600' : 'text-green-600' }} remaining-qty-{{ $item->id }}">
                                        {{ number_format($item->quantity) }}
                                    </div>
                                    <div class="text-xs text-gray-400">{{ $item->product->unit }}</div>
                                </div>
                                <div class="text-center p-3 bg-white rounded-lg border">
                                    <div class="text-sm text-gray-500">وضعیت انتخاب</div>
                                    <div class="mt-2">
                                <span class="status-badge-{{ $item->id }} px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                    انتخاب نشده
                                </span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- پنل خلاصه کلی -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                </svg>
                خلاصه انتخاب دسته‌ها
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-6">
                <div class="bg-blue-50 p-6 rounded-xl">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">تعداد آیتم‌های کامل شده</p>
                            <p class="text-2xl font-bold text-blue-700" id="completed-items">0</p>
                            <p class="text-sm text-gray-400">از {{ count($order->items) }} آیتم</p>
                        </div>
                    </div>
                </div>

                <div class="bg-green-50 p-6 rounded-xl">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">هزینه تخمینی کل</p>
                            <p class="text-2xl font-bold text-green-700" id="total-estimated-cost">۰ تومان</p>
                            <p class="text-sm text-gray-400">میانگین FIFO</p>
                        </div>
                    </div>
                </div>

                <div class="bg-purple-50 p-6 rounded-xl">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="w-12 h-12 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">وضعیت رزرو</p>
                            <p class="text-2xl font-bold text-purple-700" id="reservation-status">آماده</p>
                            <p class="text-sm text-gray-400">برای ثبت نهایی</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- جزئیات انتخاب‌ها -->
            <div class="border border-gray-200 rounded-xl p-4">
                <h4 class="text-sm font-medium text-gray-700 mb-4">جزئیات انتخاب دسته‌ها</h4>
                <div id="selected-batches-details" class="space-y-3">
                    <div class="text-center py-8 text-gray-400">
                        <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                        </svg>
                        <p>هنوز دسته‌ای انتخاب نشده است</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- راهنما -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
            <h4 class="text-lg font-semibold text-yellow-800 mb-3 flex items-center gap-2">
                <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                راهنمای انتخاب دسته‌ها
            </h4>
            <ul class="space-y-2 text-yellow-700">
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>دسته‌ها به ترتیب FIFO (اولین ورود، اولین خروج) نمایش داده می‌شوند</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>ابتدا گزینه انتخاب را فعال کنید، سپس تعداد مورد نظر را وارد نمایید</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>مجموع تعداد انتخاب شده برای هر آیتم باید برابر با تعداد سفارش باشد</span>
                </li>
                <li class="flex items-start gap-2">
                    <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                    </svg>
                    <span>سیستم به صورت خودکار هزینه کل و میانگین را محاسبه می‌کند</span>
                </li>
            </ul>
        </div>
    </div>

    <!-- اسکریپت مدیریت انتخاب دسته‌ها -->
    <script>
        // شیء ذخیره‌سازی انتخاب‌ها
        const selectedBatches = {};

        // متغیرهای ردیابی
        let allItemsCompleted = false;
        let totalEstimatedCost = 0;

        document.addEventListener('DOMContentLoaded', function() {
            // رویداد انتخاب چک‌باکس
            document.querySelectorAll('.batch-checkbox').forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    const batchId = this.dataset.batchId;
                    const qtyInput = document.querySelector(`.batch-qty[data-batch-id="${batchId}"]`);

                    if (this.checked) {
                        qtyInput.disabled = false;
                        qtyInput.focus();
                    } else {
                        qtyInput.disabled = true;
                        qtyInput.value = 0;
                        updateBatchCost(batchId, 0);
                    }

                    updateItemSummary(this.closest('.batch-section').dataset.itemId);
                    updateGlobalSummary();
                });
            });

            // رویداد تغییر مقدار تعداد
            document.querySelectorAll('.batch-qty').forEach(input => {
                input.addEventListener('input', function() {
                    const batchId = this.dataset.batchId;
                    const maxQty = parseFloat(this.max);
                    const enteredQty = parseFloat(this.value) || 0;

                    if (enteredQty > maxQty) {
                        this.value = maxQty;
                        updateBatchCost(batchId, maxQty);
                    } else if (enteredQty < 0) {
                        this.value = 0;
                        updateBatchCost(batchId, 0);
                    } else {
                        updateBatchCost(batchId, enteredQty);
                    }

                    const itemSection = this.closest('.batch-section');
                    updateItemSummary(itemSection.dataset.itemId);
                    updateGlobalSummary();
                });
            });

            // دکمه اتوماتیک (پر کردن خودکار بر اساس FIFO)
            document.querySelectorAll('.batch-section').forEach(section => {
                const itemId = section.dataset.itemId;
                const requiredQty = parseFloat(section.dataset.requiredQty);
                const autoBtn = document.createElement('button');
                autoBtn.className = 'bg-green-500 hover:bg-green-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 mt-4';
                autoBtn.innerHTML = `
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                </svg>
                پر کردن خودکار (FIFO)
            `;
                autoBtn.onclick = () => autoFillItem(itemId, requiredQty);
                section.querySelector('.bg-gray-50').appendChild(autoBtn);
            });
        });

        // تابع به‌روزرسانی هزینه دسته
        function updateBatchCost(batchId, qty) {
            const checkbox = document.querySelector(`.batch-checkbox[data-batch-id="${batchId}"]`);
            const unitCost = parseFloat(checkbox.dataset.unitCost);
            const totalCost = qty * unitCost;

            const totalCostElement = document.querySelector(`.batch-total-cost[data-batch-id="${batchId}"]`);
            totalCostElement.textContent = totalCost.toLocaleString('fa-IR') + ' تومان';
        }

        // تابع به‌روزرسانی خلاصه آیتم
        function updateItemSummary(itemId) {
            const section = document.querySelector(`.batch-section[data-item-id="${itemId}"]`);
            const requiredQty = parseFloat(section.dataset.requiredQty);

            let totalSelectedQty = 0;
            let totalSelectedCost = 0;

            // محاسبه مجموع‌های انتخاب شده برای این آیتم
            section.querySelectorAll('.batch-checkbox:checked').forEach(checkbox => {
                const batchId = checkbox.dataset.batchId;
                const qtyInput = document.querySelector(`.batch-qty[data-batch-id="${batchId}"]`);
                const qty = parseFloat(qtyInput.value) || 0;
                const unitCost = parseFloat(checkbox.dataset.unitCost);

                totalSelectedQty += qty;
                totalSelectedCost += qty * unitCost;
            });

            // به‌روزرسانی اعداد
            const selectedQtyElement = document.querySelector(`.selected-qty-${itemId}`);
            const selectedCostElement = document.querySelector(`.selected-cost-${itemId}`);
            const remainingQtyElement = document.querySelector(`.remaining-qty-${itemId}`);
            const avgCostElement = document.querySelector(`.avg-cost-${itemId}`);
            const statusBadge = document.querySelector(`.status-badge-${itemId}`);

            selectedQtyElement.textContent = totalSelectedQty.toLocaleString('fa-IR');
            selectedCostElement.textContent = totalSelectedCost.toLocaleString('fa-IR') + ' تومان';

            const remainingQty = requiredQty - totalSelectedQty;
            remainingQtyElement.textContent = remainingQty.toLocaleString('fa-IR');

            // به‌روزرسانی رنگ‌ها بر اساس وضعیت
            if (remainingQty === 0) {
                remainingQtyElement.classList.remove('text-orange-600');
                remainingQtyElement.classList.add('text-green-600');
                statusBadge.textContent = 'کامل شده';
                statusBadge.className = 'status-badge px-3 py-1 text-xs rounded-full bg-green-100 text-green-800';
            } else if (remainingQty < 0) {
                remainingQtyElement.classList.remove('text-orange-600');
                remainingQtyElement.classList.add('text-red-600');
                statusBadge.textContent = 'بیش از حد';
                statusBadge.className = 'status-badge px-3 py-1 text-xs rounded-full bg-red-100 text-red-800';
            } else if (totalSelectedQty > 0) {
                remainingQtyElement.classList.add('text-orange-600');
                statusBadge.textContent = 'نیمه کامل';
                statusBadge.className = 'status-badge px-3 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800';
            } else {
                remainingQtyElement.classList.add('text-orange-600');
                statusBadge.textContent = 'انتخاب نشده';
                statusBadge.className = 'status-badge px-3 py-1 text-xs rounded-full bg-gray-100 text-gray-800';
            }

            // محاسبه میانگین هزینه
            const avgCost = totalSelectedQty > 0 ? totalSelectedCost / totalSelectedQty : 0;
            avgCostElement.textContent = avgCost.toLocaleString('fa-IR', {maximumFractionDigits: 0});

            // ذخیره در شیء انتخاب‌ها
            selectedBatches[itemId] = {
                selectedQty: totalSelectedQty,
                requiredQty: requiredQty,
                batches: []
            };

            // جمع‌آوری اطلاعات دسته‌های انتخاب شده
            section.querySelectorAll('.batch-checkbox:checked').forEach(checkbox => {
                const batchId = checkbox.dataset.batchId;
                const qtyInput = document.querySelector(`.batch-qty[data-batch-id="${batchId}"]`);
                const qty = parseFloat(qtyInput.value) || 0;

                if (qty > 0) {
                    selectedBatches[itemId].batches.push({
                        batch_id: batchId,
                        quantity: qty
                    });
                }
            });
        }

        // تابع به‌روزرسانی خلاصه کلی
        function updateGlobalSummary() {
            let completedItems = 0;
            totalEstimatedCost = 0;
            let allValid = true;

            // بررسی همه آیتم‌ها
            document.querySelectorAll('.batch-section').forEach(section => {
                const itemId = section.dataset.itemId;
                const requiredQty = parseFloat(section.dataset.requiredQty);
                const remainingElement = document.querySelector(`.remaining-qty-${itemId}`);
                const remaining = parseFloat(remainingElement.textContent.replace(/,/g, ''));

                if (remaining === 0) {
                    completedItems++;
                } else {
                    allValid = false;
                }

                // محاسبه هزینه تخمینی
                const costElement = document.querySelector(`.selected-cost-${itemId}`);
                const costText = costElement.textContent.replace(/[^0-9]/g, '');
                if (costText) {
                    totalEstimatedCost += parseFloat(costText);
                }
            });

            // به‌روزرسانی نمایش
            document.getElementById('completed-items').textContent = completedItems;
            document.getElementById('total-estimated-cost').textContent =
                totalEstimatedCost.toLocaleString('fa-IR') + ' تومان';

            // به‌روزرسانی وضعیت دکمه
            const submitBtn = document.getElementById('submitBtn');
            if (allValid && completedItems === document.querySelectorAll('.batch-section').length) {
                submitBtn.disabled = false;
                submitBtn.classList.remove('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.add('cursor-pointer');
                document.getElementById('reservation-status').textContent = 'آماده ثبت';
                document.getElementById('reservation-status').className = 'text-2xl font-bold text-green-700';
            } else {
                submitBtn.disabled = true;
                submitBtn.classList.add('opacity-50', 'cursor-not-allowed');
                submitBtn.classList.remove('cursor-pointer');
                document.getElementById('reservation-status').textContent = 'ناقص';
                document.getElementById('reservation-status').className = 'text-2xl font-bold text-orange-700';
            }

            // به‌روزرسانی جزئیات
            updateSelectedBatchesDetails();
        }

        // تابع پر کردن خودکار بر اساس FIFO
        function autoFillItem(itemId, requiredQty) {
            const section = document.querySelector(`.batch-section[data-item-id="${itemId}"]`);
            let remainingQty = requiredQty;

            // خاموش کردن تمام انتخاب‌های قبلی
            section.querySelectorAll('.batch-checkbox:checked').forEach(cb => cb.checked = false);
            section.querySelectorAll('.batch-qty').forEach(input => {
                input.value = 0;
                input.disabled = true;
            });

            // انتخاب دسته‌ها به ترتیب FIFO
            section.querySelectorAll('.batch-row').forEach(row => {
                if (remainingQty <= 0) return;

                const batchId = row.dataset.batchId;
                const maxQty = parseFloat(row.querySelector('.batch-checkbox').dataset.maxQty);
                const qtyToTake = Math.min(remainingQty, maxQty);

                if (qtyToTake > 0) {
                    const checkbox = row.querySelector('.batch-checkbox');
                    const qtyInput = row.querySelector('.batch-qty');

                    checkbox.checked = true;
                    qtyInput.disabled = false;
                    qtyInput.value = qtyToTake;

                    updateBatchCost(batchId, qtyToTake);
                    remainingQty -= qtyToTake;
                }
            });

            updateItemSummary(itemId);
            updateGlobalSummary();
        }

        // تابع به‌روزرسانی جزئیات انتخاب‌ها
        function updateSelectedBatchesDetails() {
            const detailsContainer = document.getElementById('selected-batches-details');

            if (Object.keys(selectedBatches).length === 0) {
                detailsContainer.innerHTML = `
                <div class="text-center py-8 text-gray-400">
                    <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p>هنوز دسته‌ای انتخاب نشده است</p>
                </div>
            `;
                return;
            }

            let html = '<div class="space-y-4">';

            Object.keys(selectedBatches).forEach(itemId => {
                const item = selectedBatches[itemId];
                const section = document.querySelector(`.batch-section[data-item-id="${itemId}"]`);
                const productName = section.querySelector('h4').textContent;

                html += `
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center justify-between mb-2">
                        <h5 class="font-medium text-gray-800">${productName}</h5>
                        <span class="px-3 py-1 text-xs rounded-full ${item.selectedQty === item.requiredQty ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">
                            ${item.selectedQty} از ${item.requiredQty}
                        </span>
                    </div>
                    <div class="text-sm text-gray-600 space-y-1">
            `;

                item.batches.forEach(batch => {
                    const batchRow = document.querySelector(`.batch-row[data-batch-id="${batch.batch_id}"]`);
                    const batchNumber = batchRow.querySelector('span').textContent;
                    const unitCost = parseFloat(batchRow.querySelector('.batch-checkbox').dataset.unitCost);
                    const totalCost = batch.quantity * unitCost;

                    html += `
                    <div class="flex justify-between items-center">
                        <span>${batchNumber}</span>
                        <div class="flex items-center gap-4">
                            <span>${batch.quantity.toLocaleString('fa-IR')} عدد</span>
                            <span>${totalCost.toLocaleString('fa-IR')} تومان</span>
                        </div>
                    </div>
                `;
                });

                html += '</div></div>';
            });

            html += '</div>';
            detailsContainer.innerHTML = html;
        }

        // رویداد ثبت فرم
        document.getElementById('batchForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // یافتن آیتمی که هنوز کامل نشده
            let incompleteItemId = null;
            document.querySelectorAll('.batch-section').forEach(section => {
                const itemId = section.dataset.itemId;
                const requiredQty = parseFloat(section.dataset.requiredQty);
                const remainingElement = document.querySelector(`.remaining-qty-${itemId}`);
                const remaining = parseFloat(remainingElement.textContent.replace(/,/g, ''));

                if (remaining !== 0) {
                    incompleteItemId = itemId;
                }
            });

            if (incompleteItemId) {
                alert('لطفا تمامی آیتم‌ها را به طور کامل انتخاب کنید');
                document.querySelector(`.batch-section[data-item-id="${incompleteItemId}"]`).scrollIntoView({
                    behavior: 'smooth',
                    block: 'center'
                });
                return;
            }

            // تنظیم مقادیر فرم
            const itemId = Object.keys(selectedBatches)[0]; // اولین آیتم
            document.getElementById('selected_item_id').value = itemId;
            document.getElementById('selected_batches').value = JSON.stringify(selectedBatches);

            // نمایش تایید
            if (confirm('آیا از ثبت رزرو دسته‌های انتخاب شده اطمینان دارید؟')) {
                this.submit();
            }
        });

        // قابلیت undo برای آخرین تغییر
        let lastAction = null;

        function saveLastAction() {
            lastAction = JSON.parse(JSON.stringify(selectedBatches));
        }

        function undoLastAction() {
            if (lastAction) {
                // بازگرداندن مقادیر
                // (پیاده‌سازی کامل به داده‌های بیشتر نیاز دارد)
                alert('آخرین تغییر بازگردانی شد');
            }
        }
    </script>

    <style>
        .batch-section {
            transition: all 0.3s ease;
        }

        .batch-section:hover {
            box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
        }

        .batch-row:hover {
            background-color: #f9fafb;
        }

        input[type="number"]::-webkit-inner-spin-button,
        input[type="number"]::-webkit-outer-spin-button {
            opacity: 1;
            height: auto;
        }

        .status-badge {
            transition: all 0.3s ease;
        }
    </style>
@endsection

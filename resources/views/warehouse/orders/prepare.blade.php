@extends('layouts.sidebar')

@section('title', 'آماده‌سازی سفارش')
@section('page-title', 'آماده‌سازی سفارش')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">آماده‌سازی سفارش</h1>
                <p class="text-gray-600 mt-1">شماره سفارش: #{{ $order->order_number }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('warehouse.orders') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- Order Information -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <p class="text-sm text-gray-600">مشتری</p>
                    <p class="font-semibold text-gray-800">{{ $order->customer->name }}</p>
                    @if($order->customer->company_name)
                        <p class="text-sm text-gray-600">{{ $order->customer->company_name }}</p>
                    @endif
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">انبار</p>
                    <p class="font-semibold text-gray-800">{{ $order->warehouse->name }}</p>
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">مبلغ سفارش</p>
                    <p class="font-semibold text-green-600">{{ number_format($order->final_price) }} تومان</p>
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">تاریخ سفارش</p>
                    <p class="font-semibold text-gray-800">
                        {{ \Morilog\Jalali\Jalalian::fromCarbon($order->ordered_at)->format('Y/m/d H:i') }}
                    </p>
                </div>
            </div>

            @if($order->customer_notes)
                <div class="mt-4 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <p class="text-sm font-medium text-yellow-800">یادداشت مشتری:</p>
                    <p class="text-sm text-yellow-700 mt-1">{{ $order->customer_notes }}</p>
                </div>
            @endif
        </div>

        <!-- Order Items -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">لیست اقلام سفارش</h3>
                <p class="text-sm text-gray-600 mt-1">بررسی موجودی و آماده‌سازی محصولات</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی فعلی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تعداد سفارش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">قیمت واحد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">جمع</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $item)
                        @php
                            $availableStock = $item->available_stock ?? $item->product->getStockInWarehouse($order->warehouse_id);
                            $hasEnoughStock = $availableStock >= $item->quantity;
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                        <div class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium {{ $hasEnoughStock ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($availableStock) }} عدد
                                    </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($item->quantity) }} عدد
                                    </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $hasEnoughStock ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                        {{ $hasEnoughStock ? 'موجود' : 'ناکافی' }}
                                    </span>
                                @if(!$hasEnoughStock)
                                    <p class="text-xs text-red-600 mt-1">
                                        کمبود: {{ number_format($item->quantity - $availableStock) }} عدد
                                    </p>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">
                                        {{ number_format($item->unit_price) }} تومان
                                    </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($item->total_price) }} تومان
                                    </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Stock Status Summary -->
        @php
            $allItemsHaveStock = true;
            foreach($order->items as $item) {
                $availableStock = $item->available_stock ?? $item->product->getStockInWarehouse($order->warehouse_id);
                if($availableStock < $item->quantity) {
                    $allItemsHaveStock = false;
                    break;
                }
            }
        @endphp

        @if(!$allItemsHaveStock)
            <div class="bg-red-50 border border-red-200 rounded-xl p-6">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                    </svg>
                    <div>
                        <h4 class="text-lg font-semibold text-red-800">موجودی ناکافی</h4>
                        <p class="text-red-700 mt-1">
                            موجودی برخی از محصولات برای تکمیل این سفارش کافی نیست. لطفا قبل از شروع آماده‌سازی، موجودی انبار را تکمیل کنید.
                        </p>
                    </div>
                </div>
            </div>
        @else
            <div class="bg-green-50 border border-green-200 rounded-xl p-6">
                <div class="flex items-start gap-3">
                    <svg class="w-6 h-6 text-green-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <div>
                        <h4 class="text-lg font-semibold text-green-800">موجودی کافی</h4>
                        <p class="text-green-700 mt-1">
                            موجودی تمام محصولات برای تکمیل این سفارش کافی است. می‌توانید فرآیند آماده‌سازی را شروع کنید.
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Start Preparation Form -->
        <form action="{{ route('orders.prepare', $order->id) }}" method="POST" class="bg-white rounded-xl shadow-lg p-6">
            @csrf

            <div class="space-y-4">
                <h3 class="text-lg font-semibold text-gray-800">شروع فرآیند آماده‌سازی</h3>

                <div>
                    <label for="warehouse_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        یادداشت برای انبار (اختیاری)
                    </label>
                    <textarea name="warehouse_notes" id="warehouse_notes" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="یادداشت‌های مربوط به آماده‌سازی سفارش...">{{ old('warehouse_notes', $order->warehouse_notes) }}</textarea>
                    @error('warehouse_notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="flex gap-3 pt-4">
                    <a href="{{ route('warehouse.orders') }}"
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all text-center">
                        انصراف
                    </a>

                    <button type="submit"
                            class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2 disabled:opacity-50 disabled:cursor-not-allowed"
                        {{ !$allItemsHaveStock ? 'disabled' : '' }}>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        شروع آماده‌سازی
                    </button>
                </div>

                @if(!$allItemsHaveStock)
                    <p class="text-sm text-red-600 text-center">
                        به دلیل کمبود موجودی، امکان شروع آماده‌سازی وجود ندارد.
                    </p>
                @endif
            </div>
        </form>
    </div>
@endsection

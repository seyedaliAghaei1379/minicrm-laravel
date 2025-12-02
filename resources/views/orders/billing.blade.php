@extends('layouts.sidebar')

@section('title', 'صورت حساب')
@section('page-title', 'صورت حساب سفارش')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه‌های اکشن -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">صورت حساب سفارش</h2>
                <p class="text-gray-600 mt-1">صورت حساب مالی سفارش #{{ $order->order_number }}</p>
            </div>
            <div class="flex justify-end gap-2 flex-wrap">
                <button onclick="printInvoice()"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    چاپ صورت حساب
                </button>
                <a href="{{ route('orders.payments', $order) }}"
                   class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    مدیریت پرداخت‌ها
                </a>
                <a href="{{ route('orders.show', $order) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- اطلاعات کلی سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <div class="space-y-2">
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

                <div class="space-y-2">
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

                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">تاریخ سفارش</p>
                            <p class="text-lg font-semibold">{{ verta($order->ordered_at)->format('Y/m/d H:i') }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">وضعیت پرداخت</p>
                            <p class="text-lg font-semibold text-{{ $order->payment_status_color }}-600">
                                {{ $order->payment_status_label }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- خلاصه مالی -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- خلاصه سفارش -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                    </svg>
                    خلاصه سفارش
                </h3>

                <div class="space-y-3">
                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600">جمع آیتم‌ها</span>
                        <span class="font-medium">{{ number_format($order->subtotal) }} تومان</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600">تخفیف</span>
                        <span class="font-medium text-green-600">- {{ number_format($order->discount) }} تومان</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600">مالیات</span>
                        <span class="font-medium">{{ number_format($order->tax) }} تومان</span>
                    </div>

                    <div class="flex justify-between items-center py-2 border-b border-gray-100">
                        <span class="text-gray-600">هزینه ارسال</span>
                        <span class="font-medium">{{ number_format($order->shipping_cost) }} تومان</span>
                    </div>

                    <div class="flex justify-between items-center py-3 bg-blue-50 -mx-6 px-6">
                        <span class="text-lg font-semibold text-blue-800">مبلغ قابل پرداخت</span>
                        <span class="text-2xl font-bold text-blue-800">{{ number_format($order->final_price) }} تومان</span>
                    </div>
                </div>
            </div>

            <!-- اطلاعات مشتری -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                    اطلاعات مشتری
                </h3>

                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div>
                            <p class="font-medium">{{ $order->customer->name }}</p>
                            <p class="text-sm text-gray-500">{{ $order->customer->type }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div>
                            <p class="text-gray-700">{{ $order->customer->phone }}</p>
                            <p class="text-sm text-gray-500">{{ $order->customer->mobile }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                        </svg>
                        <div>
                            <p class="text-gray-700">{{ $order->customer->email }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div>
                            <p class="text-gray-700">{{ $order->customer->address }}</p>
                            <p class="text-sm text-gray-500">{{ $order->customer->city }} - کدپستی: {{ $order->customer->postal_code }}</p>
                        </div>
                    </div>

                    @if($order->customer->company_name)
                        <div class="flex items-start gap-3">
                            <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            <div>
                                <p class="font-medium">{{ $order->customer->company_name }}</p>
                                <p class="text-sm text-gray-500">کد اقتصادی: {{ $order->customer->economic_code }}</p>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- اطلاعات پرداخت -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    اطلاعات پرداخت
                </h3>

                <div class="space-y-4">
                    <div>
                        <p class="text-sm text-gray-500 mb-1">روش پرداخت</p>
                        <p class="font-medium">{{ $order->payment_method_label ?? 'تعیین نشده' }}</p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">تاریخ پرداخت</p>
                        <p class="font-medium">
                            @if($order->payment_status === \App\Enums\PaymentStatus::PAID)
                                {{ verta($order->updated_at)->format('Y/m/d H:i') }}
                            @else
                                در انتظار پرداخت
                            @endif
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-gray-500 mb-1">اعتبار مشتری</p>
                        <div class="flex items-center gap-2">
                            <span class="font-medium">{{ number_format($order->customer->credit_limit) }} تومان</span>
                            <span class="px-2 py-1 text-xs rounded-full {{ $order->customer->balance > $order->customer->credit_limit ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                            مانده: {{ number_format($order->customer->balance) }}
                        </span>
                        </div>
                    </div>

                    @if($order->payment_status === \App\Enums\PaymentStatus::INSTALLMENT)
                        <div class="bg-yellow-50 p-4 rounded-lg">
                            <div class="flex items-center gap-2 mb-2">
                                <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <p class="font-medium text-yellow-800">سفارش اقساطی</p>
                            </div>
                            <p class="text-sm text-yellow-700">
                                این سفارش به صورت اقساطی ثبت شده است. برای مشاهده جزئیات اقساط از بخش مدیریت پرداخت‌ها اقدام نمایید.
                            </p>
                        </div>
                    @endif

                    <div class="pt-4 border-t border-gray-200">
                        <a href="{{ route('orders.payments.create', $order) }}"
                           class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2.5 rounded-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            ثبت پرداخت جدید
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- جدول اقلام سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                اقلام سفارش
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            محصول
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            تعداد
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            قیمت واحد
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            تخفیف
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            مالیات
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            هزینه‌ها
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            مجموع
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            سود
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->items as $item)
                        <tr class="hover:bg-gray-50">
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    <div class="ml-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $item->product->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            SKU: {{ $item->product->sku }}
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ number_format($item->quantity) }}</div>
                                <div class="text-xs text-gray-500">{{ $item->product->unit }}</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ number_format($item->unit_price) }} تومان</div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    @if($item->discount_amount > 0)
                                        {{ number_format($item->discount_amount) }} تومان
                                    @else
                                        -
                                    @endif
                                </div>
                                @if($item->discount_percentage > 0)
                                    <div class="text-xs text-green-600">{{ $item->discount_percentage }}%</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    @if($item->tax_amount > 0)
                                        {{ number_format($item->tax_amount) }} تومان
                                    @else
                                        -
                                    @endif
                                </div>
                                @if($item->tax_rate > 0)
                                    <div class="text-xs text-gray-500">{{ $item->tax_rate }}%</div>
                                @endif
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-1">
                                    <div class="text-sm text-gray-900">
                                        هزینه: {{ number_format($item->cost_price ?? 0) }} تومان
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        کل هزینه: {{ number_format($item->total_cost ?? 0) }} تومان
                                    </div>
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($item->total_price) }} تومان
                                </div>
                            </td>
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="space-y-1">
                                    <div class="text-sm {{ $item->profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($item->profit ?? 0) }} تومان
                                    </div>
                                    @if($item->profit_margin)
                                        <div class="text-xs {{ $item->profit_margin >= 0 ? 'text-green-500' : 'text-red-500' }}">
                                            {{ number_format($item->profit_margin, 1) }}%
                                        </div>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot class="bg-gray-50">
                    <tr>
                        <td colspan="6" class="px-6 py-4 text-right text-sm font-medium text-gray-900">
                            جمع کل
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-lg font-bold text-gray-900">
                                {{ number_format($order->subtotal) }} تومان
                            </div>
                        </td>
                        <td class="px-6 py-4 whitespace-nowrap">
                            <div class="text-lg font-bold {{ $order->gross_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($order->gross_profit) }} تومان
                            </div>
                            <div class="text-sm {{ $order->profit_margin >= 0 ? 'text-green-500' : 'text-red-500' }}">
                                {{ number_format($order->profit_margin, 1) }}%
                            </div>
                        </td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- بخش هزینه‌ها و سود -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-6 mb-6">
            <!-- تجزیه و تحلیل سود -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                    </svg>
                    تجزیه و تحلیل سود
                </h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div class="bg-green-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-500">درآمد ناخالص</p>
                            <p class="text-2xl font-bold text-green-700">{{ number_format($order->final_price) }} تومان</p>
                        </div>
                        <div class="bg-blue-50 p-4 rounded-lg">
                            <p class="text-sm text-gray-500">هزینه تمام شده</p>
                            <p class="text-2xl font-bold text-blue-700">{{ number_format($order->total_cost) }} تومان</p>
                        </div>
                    </div>

                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">سود ناخالص</span>
                            <span class="text-lg font-bold {{ $order->gross_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($order->gross_profit) }} تومان
                        </span>
                        </div>

                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">حاشیه سود</span>
                            <span class="text-lg font-bold {{ $order->profit_margin >= 0 ? 'text-green-600' : 'text-red-600' }}">
                            {{ number_format($order->profit_margin, 1) }}%
                        </span>
                        </div>

                        <div class="pt-3 border-t border-gray-200">
                            <div class="flex items-center justify-between">
                                <span class="text-gray-600">هزینه عملیاتی</span>
                                <span class="font-medium">{{ number_format($order->shipping_cost + ($order->final_price * 0.05)) }} تومان</span>
                            </div>
                            <div class="flex items-center justify-between mt-2">
                                <span class="text-gray-600">سود خالص تخمینی</span>
                                <span class="font-bold text-green-700">
                                {{ number_format($order->gross_profit - ($order->shipping_cost + ($order->final_price * 0.05))) }} تومان
                            </span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- تاریخچه پرداخت -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    آخرین پرداخت‌ها
                </h3>

                <div class="space-y-4">
                    @if($order->payments->count() > 0)
                        @foreach($order->payments->take(3) as $payment)
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-start mb-2">
                                    <div>
                                        <p class="font-medium">{{ number_format($payment->amount) }} تومان</p>
                                        <p class="text-sm text-gray-500">{{ $payment->method_label }}</p>
                                    </div>
                                    <span class="px-2 py-1 text-xs rounded-full {{ $payment->status === 'confirmed' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800' }}">
                                {{ $payment->status_label }}
                            </span>
                                </div>
                                <div class="flex items-center justify-between text-sm text-gray-500">
                                    <span>{{ verta($payment->payment_date)->format('Y/m/d H:i') }}</span>
                                    <span>{{ $payment->creator->name ?? 'سیستم' }}</span>
                                </div>
                                @if($payment->description)
                                    <p class="text-sm text-gray-600 mt-2">{{ $payment->description }}</p>
                                @endif
                            </div>
                        @endforeach

                        @if($order->payments->count() > 3)
                            <div class="text-center">
                                <a href="{{ route('orders.payments', $order) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                    مشاهده همه {{ $order->payments->count() }} پرداخت
                                </a>
                            </div>
                        @endif
                    @else
                        <div class="text-center py-8 text-gray-400">
                            <svg class="w-12 h-12 mx-auto mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            <p>هنوز پرداختی ثبت نشده است</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- فاکتور قابل چاپ -->
        <div class="bg-white rounded-xl shadow-lg p-8" id="printable-invoice">
            <div class="flex flex-col items-center space-y-8">
                <!-- هدر فاکتور -->
                <div class="w-full text-center border-b-2 border-gray-300 pb-6">
                    <div class="flex justify-between items-center mb-6">
                        <div class="text-right">
                            <h1 class="text-3xl font-bold text-gray-800">فاکتور فروش</h1>
                            <p class="text-gray-600 mt-2">شماره فاکتور: {{ $order->order_number }}</p>
                        </div>
                        <div class="text-left">
                            <div class="text-4xl font-bold text-blue-600">INVOICE</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8 text-right">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">فروشنده</h3>
                            <p class="text-gray-600">شرکت شما</p>
                            <p class="text-gray-600">آدرس شرکت</p>
                            <p class="text-gray-600">شماره تماس: 021-12345678</p>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">مشتری</h3>
                            <p class="text-gray-600">{{ $order->customer->name }}</p>
                            <p class="text-gray-600">{{ $order->customer->address }}</p>
                            <p class="text-gray-600">تلفن: {{ $order->customer->phone }}</p>
                        </div>
                    </div>
                </div>

                <!-- اطلاعات فاکتور -->
                <div class="w-full">
                    <table class="w-full border-collapse">
                        <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-3 text-right">ردیف</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">شرح کالا/خدمت</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">تعداد</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">قیمت واحد</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">مبلغ کل</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order->items as $index => $item)
                            <tr>
                                <td class="border border-gray-300 px-4 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 px-4 py-3">{{ $item->product->name }}</td>
                                <td class="border border-gray-300 px-4 py-3 text-center">{{ number_format($item->quantity) }}</td>
                                <td class="border border-gray-300 px-4 py-3 text-left">{{ number_format($item->unit_price) }} تومان</td>
                                <td class="border border-gray-300 px-4 py-3 text-left">{{ number_format($item->total_price) }} تومان</td>
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="3" class="border border-gray-300 px-4 py-3 text-right font-semibold">جمع کل:</td>
                            <td colspan="2" class="border border-gray-300 px-4 py-3 text-left font-bold">
                                {{ number_format($order->final_price) }} تومان
                            </td>
                        </tr>
                        <tr>
                            <td colspan="5" class="border border-gray-300 px-4 py-3 text-center text-sm text-gray-600">
                                مبلغ به حروف: {{ $this->numberToWords($order->final_price) }} ریال
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>

                <!-- پایین صفحه فاکتور -->
                <div class="w-full pt-8 border-t border-gray-300">
                    <div class="grid grid-cols-3 gap-8">
                        <div class="text-center">
                            <p class="font-semibold mb-2">امضاء فروشنده</p>
                            <div class="h-20 border-t border-gray-400"></div>
                        </div>
                        <div class="text-center">
                            <p class="font-semibold mb-2">مهر شرکت</p>
                            <div class="h-20 border border-gray-400 rounded-lg"></div>
                        </div>
                        <div class="text-center">
                            <p class="font-semibold mb-2">امضاء مشتری</p>
                            <div class="h-20 border-t border-gray-400"></div>
                        </div>
                    </div>

                    <div class="mt-8 text-center text-sm text-gray-500">
                        <p>تاریخ صدور: {{ verta($order->ordered_at)->format('Y/m/d') }}</p>
                        <p class="mt-1">این فاکتور به منزله قبض رسید می‌باشد</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // چاپ فاکتور
        function printInvoice() {
            const printContents = document.getElementById('printable-invoice').innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = `
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <title>فاکتور سفارش {{ $order->order_number }}</title>
                <style>
                    @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap');
                    body {
                        font-family: 'Vazirmatn', sans-serif;
                        margin: 0;
                        padding: 20px;
                        background: white;
                        color: black;
                    }
                    .invoice-container {
                        max-width: 1000px;
                        margin: 0 auto;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    th, td {
                        border: 1px solid #333;
                        padding: 8px;
                    }
                    .print-only {
                        display: block;
                    }
                    @media print {
                        .no-print {
                            display: none !important;
                        }
                        body {
                            padding: 0;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="invoice-container">
                    ${printContents}
                </div>
            </body>
            </html>
        `;

            window.print();
            document.body.innerHTML = originalContents;
            window.location.reload();
        }

        // تابع تبدیل عدد به حروف
        function numberToWords(num) {
            // این تابع نیاز به پیاده‌سازی کامل دارد
            return "مبلغ به حروف";
        }
    </script>

    <style>
        #printable-invoice {
            display: none;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            #printable-invoice {
                display: block !important;
                box-shadow: none !important;
                padding: 0 !important;
            }
        }
    </style>
@endsection

@php
    // تابع کمکی برای تبدیل عدد به حروف فارسی
    class NumberToWords {
        private static $ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
        private static $tens = ['', 'ده', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
        private static $hundreds = ['', 'صد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];
        private static $thousands = ['', 'هزار', 'میلیون', 'میلیارد', 'تریلیون'];

        public static function convert($number) {
            if ($number == 0) return 'صفر';

            $result = '';
            $thousandIndex = 0;

            while ($number > 0) {
                $chunk = $number % 1000;
                if ($chunk > 0) {
                    $chunkWords = self::convertChunk($chunk);
                    if ($thousandIndex > 0) {
                        $chunkWords .= ' ' . self::$thousands[$thousandIndex];
                    }
                    $result = $chunkWords . ' و ' . $result;
                }
                $number = floor($number / 1000);
                $thousandIndex++;
            }

            return rtrim($result, ' و ');
        }

        private static function convertChunk($number) {
            $result = '';

            // صدگان
            $hundreds = floor($number / 100);
            if ($hundreds > 0) {
                $result .= self::$hundreds[$hundreds] . ' و ';
            }

            // دهگان و یکان
            $tensOnes = $number % 100;
            if ($tensOnes == 10) {
                $result .= 'ده';
            } elseif ($tensOnes == 11) {
                $result .= 'یازده';
            } elseif ($tensOnes == 12) {
                $result .= 'دوازده';
            } elseif ($tensOnes == 13) {
                $result .= 'سیزده';
            } elseif ($tensOnes == 14) {
                $result .= 'چهارده';
            } elseif ($tensOnes == 15) {
                $result .= 'پانزده';
            } elseif ($tensOnes == 16) {
                $result .= 'شانزده';
            } elseif ($tensOnes == 17) {
                $result .= 'هفده';
            } elseif ($tensOnes == 18) {
                $result .= 'هجده';
            } elseif ($tensOnes == 19) {
                $result .= 'نوزده';
            } else {
                $tens = floor($tensOnes / 10);
                $ones = $tensOnes % 10;

                if ($tens > 0) {
                    $result .= self::$tens[$tens];
                    if ($ones > 0) {
                        $result .= ' و ' . self::$ones[$ones];
                    }
                } elseif ($ones > 0) {
                    $result .= self::$ones[$ones];
                }
            }

            return rtrim($result, ' و ');
        }
    }
@endphp

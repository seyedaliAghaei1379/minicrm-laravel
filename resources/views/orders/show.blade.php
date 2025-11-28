@extends('layouts.sidebar')

@section('title', 'جزئیات سفارش: ' . $order->order_number)
@section('page-title', 'جزئیات سفارش: ' . $order->order_number)

@section('content')
    <div class="max-w-7xl mx-auto space-y-8 p-4 sm:p-6 lg:p-8">
        <!-- هدر و عملیات -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-6">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 flex items-center gap-2">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2" />
                    </svg>
                    سفارش #{{ $order->order_number }}
                </h1>
                <p class="text-gray-500 mt-1">ایجاد شده در @jalali($order->created_at) ساعت {{ $order->created_at->format('H:i') }}</p>
            </div>

            <div class="flex flex-wrap gap-3">
                <a href="{{ route('orders.print', $order->id) }}" target="_blank"
                   class="inline-flex items-center gap-2 bg-green-600 hover:bg-green-700 text-white font-medium px-5 py-2.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/></svg>
                    چاپ فاکتور
                </a>

                @if($order->status === 'pending')
                    <a href="{{ route('orders.edit', $order->id) }}"
                       class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-medium px-5 py-2.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/></svg>
                        ویرایش
                    </a>
                @endif

                <a href="{{ route('orders.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white font-medium px-5 py-2.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/></svg>
                    بازگشت
                </a>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
            <!-- ستون اصلی -->
            <div class="lg:col-span-2 space-y-6">
                <!-- وضعیت سفارش -->
                <div class="bg-gradient-to-r from-blue-500 to-blue-600 text-white p-6 rounded-2xl shadow-xl">
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                        <div>
                            <h2 class="text-2xl font-bold">سفارش #{{ $order->order_number }}</h2>
                            <p class="opacity-90 mt-1">@jalali($order->ordered_at)</p>
                        </div>
                        <div class="flex gap-3 flex-wrap">
                            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold">
                                {{ $order->status_label }}
                            </span>
                            <span class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold">
                                {{ $order->payment_status_label }}
                            </span>
                            @if($order->warehouse_status)
                                <span class="px-4 py-2 bg-white/20 backdrop-blur-sm rounded-full text-sm font-semibold">
                                {{ $order->warehouse_status_label }}
                            </span>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- اطلاعات مشتری -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                        اطلاعات مشتری
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div>
                            <p class="text-gray-600">نام مشتری</p>
                            <p class="font-bold text-gray-900 text-lg">{{ $order->customer->name }}</p>
                            @if($order->customer->company_name)
                                <p class="text-gray-500">{{ $order->customer->company_name }}</p>
                            @endif
                            <span class="inline-block mt-1 px-3 py-1 bg-gray-100 text-gray-600 rounded-full text-xs font-medium">
                                {{ $order->customer->type ?? 'مشتری' }}
                            </span>
                        </div>
                        <div class="space-y-2">
                            <p class="text-gray-600">تماس</p>
                            @if($order->customer->email)
                                <p class="flex items-center gap-2 text-gray-800">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>
                                    {{ $order->customer->email }}
                                </p>
                            @endif
                            @if($order->customer->phone)
                                <p class="flex items-center gap-2 text-gray-800">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    {{ $order->customer->phone }}
                                </p>
                            @endif
                            @if($order->customer->mobile)
                                <p class="flex items-center gap-2 text-gray-800">
                                    <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/></svg>
                                    {{ $order->customer->mobile }}
                                </p>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- اطلاعات انبار -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                    <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/></svg>
                        اطلاعات انبار
                    </h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                        <div>
                            <p class="text-gray-600">انبار</p>
                            <p class="font-bold text-gray-900">{{ $order->warehouse->name }}</p>
                        </div>
                        @if($order->assignedUser)
                            <div>
                                <p class="text-gray-600">مسئول سفارش</p>
                                <p class="font-bold text-gray-900">{{ $order->assignedUser->name }}</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- آیتم‌های سفارش -->
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            آیتم‌های سفارش
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">محصول</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">کد</th>
                                <th class="px-6 py-3 text-center font-semibold text-gray-700">تعداد</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">قیمت واحد</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">جمع</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">سود</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach($order->items as $item)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4">
                                        <div class="font-medium text-gray-900">{{ $item->product->name }}</div>
                                        @if($item->notes)
                                            <div class="text-xs text-gray-500 mt-1 italic">{{ $item->notes }}</div>
                                        @endif
                                    </td>
                                    <td class="px-6 py-4 font-mono text-gray-600">{{ $item->product->sku }}</td>
                                    <td class="px-6 py-4 text-center font-bold text-gray-800">{{ number_format($item->quantity) }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ number_format($item->unit_price) }}</td>
                                    <td class="px-6 py-4 font-bold text-emerald-600">{{ number_format($item->total_price) }}</td>
                                    <td class="px-6 py-4 font-bold {{ $item->profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($item->profit) }}
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot class="bg-gradient-to-r from-gray-50 to-gray-100 font-medium">
                            <tr>
                                <td colspan="2" class="px-6 py-3 text-left">جمع کل:</td>
                                <td class="px-6 py-3 text-center">{{ number_format($order->items->sum('quantity')) }}</td>
                                <td class="px-6 py-3"></td>
                                <td class="px-6 py-3 text-gray-800">{{ number_format($order->subtotal) }}</td>
                                <td class="px-6 py-3 {{ $order->gross_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($order->gross_profit) }}
                                </td>
                            </tr>
                            @if($order->discount > 0)
                                <tr class="text-red-600">
                                    <td colspan="4" class="px-6 py-3 text-left">تخفیف:</td>
                                    <td class="px-6 py-3 font-bold">-{{ number_format($order->discount) }}</td>
                                    <td></td>
                                </tr>
                            @endif
                            @if($order->tax > 0)
                                <tr>
                                    <td colspan="4" class="px-6 py-3 text-left text-gray-700">مالیات:</td>
                                    <td class="px-6 py-3 font-bold text-gray-800">+{{ number_format($order->tax) }}</td>
                                    <td></td>
                                </tr>
                            @endif
                            @if($order->shipping_cost > 0)
                                <tr>
                                    <td colspan="4" class="px-6 py-3 text-left text-gray-700">هزینه ارسال:</td>
                                    <td class="px-6 py-3 font-bold text-gray-800">+{{ number_format($order->shipping_cost) }}</td>
                                    <td></td>
                                </tr>
                            @endif
                            <tr class="border-t-2 border-gray-300 bg-white">
                                <td colspan="4" class="px-6 py-4 text-left text-lg font-bold text-gray-800">مبلغ نهایی:</td>
                                <td class="px-6 py-4 text-xl font-bold text-emerald-600">{{ number_format($order->final_price) }}</td>
                                <td class="px-6 py-4 text-lg font-bold {{ $order->gross_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($order->gross_profit) }}
                                </td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                </div>

                <!-- آدرس‌ها -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    @if($order->shipping_address)
                        <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow">
                            <h4 class="font-bold text-purple-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                                آدرس ارسال
                            </h4>
                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $order->shipping_address }}</p>
                        </div>
                    @endif

                    @if($order->billing_address)
                        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow">
                            <h4 class="font-bold text-indigo-800 mb-3 flex items-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                                آدرس صورتحساب
                            </h4>
                            <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $order->billing_address }}</p>
                        </div>
                    @endif
                </div>

                <!-- یادداشت‌ها -->
                @if($order->notes || $order->customer_notes)
                    <div class="bg-gradient-to-br from-amber-50 to-amber-100 p-6 rounded-2xl shadow-md">
                        <h3 class="text-lg font-bold text-amber-800 mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
                            یادداشت‌ها
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 text-sm">
                            @if($order->notes)
                                <div>
                                    <p class="font-medium text-gray-700 mb-2">یادداشت داخلی</p>
                                    <p class="text-gray-700 bg-white/60 p-3 rounded-lg whitespace-pre-line">{{ $order->notes }}</p>
                                </div>
                            @endif
                            @if($order->customer_notes)
                                <div>
                                    <p class="font-medium text-gray-700 mb-2">یادداشت برای مشتری</p>
                                    <p class="text-gray-700 bg-white/60 p-3 rounded-lg whitespace-pre-line">{{ $order->customer_notes }}</p>
                                </div>
                            @endif
                        </div>
                    </div>
                @endif
            </div>

            <!-- سایدبار -->
            <div class="space-y-6">
                <!-- عملیات سفارش -->
                <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                    <h3 class="font-bold text-gray-800 mb-5 flex items-center gap-2">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
                        عملیات سفارش
                    </h3>

                    <div class="space-y-3">
                        @if($order->status === 'pending')
                            <form action="{{ route('orders.confirm', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                    تایید سفارش و رزرو موجودی
                                </button>
                            </form>
                        @endif

                        @if(in_array($order->status, ['confirmed', 'processing', 'preparing']))
                            <form action="{{ route('orders.cancel', $order->id) }}" method="POST" onsubmit="return confirm('آیا از لغو این سفارش اطمینان دارید؟ موجودی رزرو شده آزاد خواهد شد.')">
                                @csrf
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                    لغو سفارش
                                </button>
                            </form>
                        @endif

                        @if($order->warehouse_status === 'ready_to_ship')
                            <form action="{{ route('orders.ship', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                    ثبت ارسال (FIFO)
                                </button>
                            </form>
                        @endif

                        @if($order->status === 'confirmed')
                            <form action="{{ route('orders.process', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                    پردازش سفارش
                                </button>
                            </form>
                        @endif

                        @if(in_array($order->status, ['processing', 'confirmed']))
                            <form action="{{ route('orders.deliver', $order->id) }}" method="POST">
                                @csrf
                                <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                    تحویل سفارش
                                </button>
                            </form>
                        @endif
                    </div>
                </div>

                <!-- اطلاعات پرداخت -->
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl shadow-md">
                    <h3 class="font-bold text-indigo-800 mb-4">اطلاعات پرداخت</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">روش پرداخت:</dt>
                            <dd class="font-medium text-gray-800">{{ $order->payment_method ?? 'تعیین نشده' }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">وضعیت:</dt>
                            <dd class="font-bold {{ $order->payment_status == 'paid' ? 'text-green-600' : 'text-orange-600' }}">
                                {{ $order->payment_status_label }}
                            </dd>
                        </div>
                    </dl>
                </div>

                <!-- اطلاعات زمانی -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl shadow-md">
                    <h3 class="font-bold text-purple-800 mb-4">تاریخچه زمانی</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">ایجاد:</dt>
                            <dd class="font-medium">@jalali($order->created_at)</dd>
                        </div>
                        @if($order->ordered_at)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">سفارش:</dt>
                                <dd class="font-medium">@jalali($order->ordered_at)</dd>
                            </div>
                        @endif
                        @if($order->prepared_at)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">آماده‌سازی:</dt>
                                <dd class="font-medium text-blue-600">@jalali($order->prepared_at)</dd>
                            </div>
                        @endif
                        @if($order->ready_at)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">آماده ارسال:</dt>
                                <dd class="font-medium text-orange-600">@jalali($order->ready_at)</dd>
                            </div>
                        @endif
                        @if($order->shipped_at)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">ارسال:</dt>
                                <dd class="font-medium text-orange-600">@jalali($order->shipped_at)</dd>
                            </div>
                        @endif
                        @if($order->delivered_at)
                            <div class="flex justify-between">
                                <dt class="text-gray-600">تحویل:</dt>
                                <dd class="font-medium text-green-600">@jalali($order->delivered_at)</dd>
                            </div>
                        @endif
                    </dl>
                </div>

                <!-- آمار مالی -->
                <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-6 rounded-2xl shadow-md">
                    <h3 class="font-bold text-emerald-800 mb-4">آمار مالی</h3>
                    <dl class="space-y-3 text-sm">
                        <div class="flex justify-between">
                            <dt class="text-gray-600">آیتم‌ها:</dt>
                            <dd class="font-bold">{{ $order->items->count() }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">تعداد کل:</dt>
                            <dd class="font-bold">{{ number_format($order->items->sum('quantity')) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">هزینه کل:</dt>
                            <dd class="font-bold text-red-600">{{ number_format($order->total_cost) }}</dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">سود ناخالص:</dt>
                            <dd class="font-bold {{ $order->gross_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($order->gross_profit) }}
                            </dd>
                        </div>
                        <div class="flex justify-between">
                            <dt class="text-gray-600">حاشیه سود:</dt>
                            <dd class="font-bold {{ $order->profit_margin >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($order->profit_margin, 2) }}%
                            </dd>
                        </div>
                        <div class="flex justify-between items-center pt-2 border-t border-emerald-200">
                            <dt class="text-lg font-bold text-gray-800">مبلغ نهایی:</dt>
                            <dd class="text-xl font-bold text-emerald-600">{{ number_format($order->final_price) }}</dd>
                        </div>
                    </dl>
                </div>

                <!-- عملیات نهایی -->
                @if($order->status === 'pending')
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <h3 class="font-bold text-gray-800 mb-4">عملیات مدیریت</h3>
                        <div class="space-y-3">
                            <a href="{{ route('orders.edit', $order->id) }}" class="w-full block text-center bg-amber-500 hover:bg-amber-600 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                ویرایش سفارش
                            </a>
                            <form action="{{ route('orders.destroy', $order->id) }}" method="POST" onsubmit="return confirm('آیا از حذف این سفارش اطمینان دارید؟')">
                                @csrf @method('DELETE')
                                <button type="submit" class="w-full bg-red-600 hover:bg-red-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                    حذف سفارش
                                </button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    @if(session('success'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'success',
                    title: 'موفق',
                    text: '{{ session('success') }}',
                    confirmButtonText: 'باشه'
                });
            });
        </script>
    @endif

    @if(session('error'))
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                Swal.fire({
                    icon: 'error',
                    title: 'خطا',
                    text: '{{ session('error') }}',
                    confirmButtonText: 'متوجه شدم'
                });
            });
        </script>
    @endif
@endsection

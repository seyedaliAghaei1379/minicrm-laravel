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
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    چاپ فاکتور
                </a>

                @if($order->status === 'pending')
                    <a href="{{ route('orders.edit', $order->id) }}"
                       class="inline-flex items-center gap-2 bg-amber-500 hover:bg-amber-600 text-white font-medium px-5 py-2.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                        </svg>
                        ویرایش
                    </a>
                @endif

                <a href="{{ route('orders.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-600 hover:bg-gray-700 text-white font-medium px-5 py-2.5 rounded-xl shadow-lg hover:shadow-xl transition-all duration-200">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- لینک‌های سریع -->
        <div class="flex flex-wrap gap-2 mt-4">
            <a href="{{ route('orders.payments', $order->id) }}"
               class="inline-flex items-center gap-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-800 px-3 py-1.5 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                </svg>
                مدیریت پرداخت‌ها
            </a>
            <a href="{{ route('orders.timeline', $order->id) }}"
               class="inline-flex items-center gap-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-800 px-3 py-1.5 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                تاریخچه فعالیت‌ها
            </a>
            <a href="{{ route('orders.audit-log', $order->id) }}"
               class="inline-flex items-center gap-1 text-sm bg-gray-100 hover:bg-gray-200 text-gray-800 px-3 py-1.5 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                </svg>
                لاگ تغییرات
            </a>
            <a href="{{ route('customers.show', $order->customer_id) }}"
               class="inline-flex items-center gap-1 text-sm bg-blue-100 hover:bg-blue-200 text-blue-800 px-3 py-1.5 rounded-lg transition-colors">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                </svg>
                پروفایل مشتری
            </a>
        </div>

        <!-- تب‌ها -->
        <div class="border-b border-gray-200 mb-6">
            <nav class="-mb-px flex space-x-8 rtl:space-x-reverse overflow-x-auto">
                <button data-tab-button="overview" data-tab="overview"
                        class="tab-button whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors border-blue-500 text-blue-600">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/>
                    </svg>
                    خلاصه
                </button>
                <button data-tab-button="items" data-tab="items"
                        class="tab-button whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    آیتم‌ها
                </button>
                <button data-tab-button="payments" data-tab="payments"
                        class="tab-button whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    پرداخت‌ها
                </button>
                <button data-tab-button="timeline" data-tab="timeline"
                        class="tab-button whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    تاریخچه
                </button>
                <button data-tab-button="documents" data-tab="documents"
                        class="tab-button whitespace-nowrap py-3 px-1 border-b-2 font-medium text-sm transition-colors border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300">
                    <svg class="w-5 h-5 inline ml-2" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    مستندات
                </button>
            </nav>
        </div>

        <!-- محتوای تب‌ها -->
        <!-- تب خلاصه -->
        <div data-tab-content="overview" class="tab-content active">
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

                    <!-- نمودار پیشرفت سفارش -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                        <h3 class="text-lg font-bold text-gray-800 mb-4">پیشرفت سفارش</h3>
                        <div class="relative pt-1">
                            <div class="flex mb-2 items-center justify-between">
                                <div class="flex items-center">
                                    <span class="text-xs font-semibold inline-block py-1 px-2 uppercase rounded-full
                                        {{ $order->status === 'delivered' ? 'bg-green-200 text-green-800' :
                                           ($order->status === 'shipped' ? 'bg-blue-200 text-blue-800' :
                                           ($order->status === 'confirmed' ? 'bg-yellow-200 text-yellow-800' : 'bg-gray-200 text-gray-800')) }}">
                                        {{ $order->status_label }}
                                    </span>
                                </div>
                                <div class="text-right">
                                    <span class="text-xs font-semibold inline-block">
                                        @php
                                            $statuses = ['pending', 'confirmed', 'processing', 'shipped', 'delivered'];
                                            $currentIndex = array_search($order->status, $statuses);
                                            $progress = $currentIndex !== false ? (($currentIndex + 1) / count($statuses)) * 100 : 0;
                                        @endphp
                                        {{ round($progress) }}%
                                    </span>
                                </div>
                            </div>
                            <div class="overflow-hidden h-2 mb-4 text-xs flex rounded bg-gray-200">
                                <div style="width: {{ $progress }}%"
                                     class="shadow-none flex flex-col text-center whitespace-nowrap text-white justify-center
                                     {{ $order->status === 'delivered' ? 'bg-green-500' :
                                        ($order->status === 'shipped' ? 'bg-blue-500' :
                                        ($order->status === 'confirmed' ? 'bg-yellow-500' : 'bg-gray-500')) }}">
                                </div>
                            </div>

                            <!-- مراحل -->
                            <div class="flex justify-between text-xs text-gray-600">
                                <div class="text-center {{ $order->status === 'pending' ? 'font-bold text-blue-600' : '' }}">
                                    <div class="w-3 h-3 mx-auto rounded-full mb-1
                                        {{ $order->status === 'pending' ? 'bg-blue-600' :
                                           (array_search('pending', $statuses) < $currentIndex ? 'bg-green-500' : 'bg-gray-300') }}">
                                    </div>
                                    در انتظار
                                </div>
                                <div class="text-center {{ $order->status === 'confirmed' ? 'font-bold text-blue-600' : '' }}">
                                    <div class="w-3 h-3 mx-auto rounded-full mb-1
                                        {{ $order->status === 'confirmed' ? 'bg-blue-600' :
                                           (array_search('confirmed', $statuses) < $currentIndex ? 'bg-green-500' : 'bg-gray-300') }}">
                                    </div>
                                    تایید
                                </div>
                                <div class="text-center {{ $order->status === 'processing' ? 'font-bold text-blue-600' : '' }}">
                                    <div class="w-3 h-3 mx-auto rounded-full mb-1
                                        {{ $order->status === 'processing' ? 'bg-blue-600' :
                                           (array_search('processing', $statuses) < $currentIndex ? 'bg-green-500' : 'bg-gray-300') }}">
                                    </div>
                                    پردازش
                                </div>
                                <div class="text-center {{ $order->status === 'shipped' ? 'font-bold text-blue-600' : '' }}">
                                    <div class="w-3 h-3 mx-auto rounded-full mb-1
                                        {{ $order->status === 'shipped' ? 'bg-blue-600' :
                                           (array_search('shipped', $statuses) < $currentIndex ? 'bg-green-500' : 'bg-gray-300') }}">
                                    </div>
                                    ارسال
                                </div>
                                <div class="text-center {{ $order->status === 'delivered' ? 'font-bold text-blue-600' : '' }}">
                                    <div class="w-3 h-3 mx-auto rounded-full mb-1
                                        {{ $order->status === 'delivered' ? 'bg-blue-600' :
                                           (array_search('delivered', $statuses) < $currentIndex ? 'bg-green-500' : 'bg-gray-300') }}">
                                    </div>
                                    تحویل
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات مشتری -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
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
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $order->customer->email }}
                                    </p>
                                @endif
                                @if($order->customer->phone)
                                    <p class="flex items-center gap-2 text-gray-800">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                        </svg>
                                        {{ $order->customer->phone }}
                                    </p>
                                @endif
                                @if($order->customer->mobile)
                                    <p class="flex items-center gap-2 text-gray-800">
                                        <svg class="w-4 h-4 text-gray-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                        </svg>
                                        {{ $order->customer->mobile }}
                                    </p>
                                @endif
                            </div>
                        </div>

                        <!-- مانده حساب مشتری -->
                        <div class="mt-6 p-4 bg-gradient-to-r from-{{ $order->customer->credit_status_color }}-50 to-{{ $order->customer->credit_status_color }}-100 rounded-xl">
                            <div class="flex justify-between items-center">
                                <div>
                                    <p class="text-sm text-gray-600">مانده حساب مشتری</p>
                                    <p class="text-2xl font-bold text-gray-900">
                                        {{ number_format($order->customer->balance) }} تومان
                                    </p>
                                </div>
                                <div class="text-right">
                                    <span class="inline-block px-3 py-1 rounded-full text-sm font-medium
                                        bg-{{ $order->customer->credit_status_color }}-200 text-{{ $order->customer->credit_status_color }}-800">
                                        {{ $order->customer->credit_status_text }}
                                    </span>
                                    @if($order->customer->credit_limit > 0)
                                        <p class="text-xs text-gray-600 mt-1">سقف اعتبار: {{ number_format($order->customer->credit_limit) }}</p>
                                    @endif
                                </div>
                            </div>
                            <a href="{{ route('ledger.customer', $order->customer_id) }}"
                               class="inline-flex items-center text-sm text-blue-600 hover:text-blue-800 mt-2 transition-colors">
                                <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                                مشاهده دفتر حساب مشتری
                            </a>
                        </div>
                    </div>

                    <!-- اطلاعات انبار -->
                    <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm hover:shadow-md transition-shadow">
                        <h3 class="text-lg font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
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

                    <!-- آدرس‌ها -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        @if($order->shipping_address)
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow">
                                <h4 class="font-bold text-purple-800 mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                    </svg>
                                    آدرس ارسال
                                </h4>
                                <p class="text-gray-700 leading-relaxed whitespace-pre-line">{{ $order->shipping_address }}</p>
                            </div>
                        @endif

                        @if($order->billing_address)
                            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl shadow-md hover:shadow-lg transition-shadow">
                                <h4 class="font-bold text-indigo-800 mb-3 flex items-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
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
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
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
                            <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                            </svg>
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

{{--                            @if($order->status === 'confirmed')--}}
{{--                                <form action="{{ route('orders.process', $order->id) }}" method="POST">--}}
{{--                                    @csrf--}}
{{--                                    <button type="submit" class="w-full bg-purple-600 hover:bg-purple-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">--}}
{{--                                        پردازش سفارش--}}
{{--                                    </button>--}}
{{--                                </form>--}}
{{--                            @endif--}}

                            @if(in_array($order->status, ['processing', 'confirmed']))
                                <form action="{{ route('orders.deliver', $order->id) }}" method="POST">
                                    @csrf
                                    <button type="submit" class="w-full bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2.5 rounded-xl shadow-md hover:shadow-lg transition-all">
                                        تحویل سفارش
                                    </button>
                                </form>
                            @endif
                        </div>

                        <!-- انتخاب بچ‌های FIFO -->
                        @if($order->status === 'confirmed' && $order->warehouse_status === 'preparing')
                            <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-xl">
                                <h4 class="font-bold text-yellow-800 mb-2">انتخاب بچ‌های FIFO</h4>
                                <p class="text-sm text-yellow-700 mb-3">برای هر آیتم می‌توانید بچ‌های مورد نظر را انتخاب کنید</p>
                                <a href="{{ route('orders.batch-selection', $order->id) }}"
                                   class="w-full block text-center bg-yellow-600 hover:bg-yellow-700 text-white font-medium py-2 rounded-lg transition-colors">
                                    مدیریت بچ‌ها
                                </a>
                            </div>
                        @endif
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
                            <div class="flex justify-between">
                                <dt class="text-gray-600">مبلغ پرداخت شده:</dt>
                                <dd class="font-medium">{{ number_format($order->payments->sum('amount')) }} تومان</dd>
                            </div>
                            @if($order->payment_status === 'partial' || $order->payment_status === 'pending')
                                <div class="flex justify-between">
                                    <dt class="text-gray-600">مانده پرداخت:</dt>
                                    <dd class="font-bold text-red-600">
                                        {{ number_format($order->final_price - $order->payments->sum('amount')) }} تومان
                                    </dd>
                                </div>
                            @endif
                        </dl>
                    </div>

                    <!-- جزئیات پرداخت‌ها و اقساط -->
                    @if($order->payments->count() > 0 || $order->installments->count() > 0)
                        <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                            <h3 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                جزئیات پرداخت‌ها
                            </h3>

                            @if($order->payments->count() > 0)
                                <div class="mb-4">
                                    <h4 class="font-medium text-gray-700 mb-2">پرداخت‌های ثبت شده:</h4>
                                    <div class="space-y-2 max-h-60 overflow-y-auto">
                                        @foreach($order->payments as $payment)
                                            <div class="flex justify-between items-center bg-gray-50 p-3 rounded-lg hover:bg-gray-100 transition-colors">
                                                <div>
                                                    <span class="font-medium">{{ number_format($payment->amount) }} تومان</span>
                                                    <span class="text-xs text-gray-500 block">{{ $payment->payment_method_label ?? '' }}</span>
                                                </div>
{{--                                                <div class="text-right">--}}
{{--                                                    <span class="text-sm text-gray-500">{{ $payment->payment_date->format('Y/m/d') }}</span>--}}
{{--                                                    @if($payment->description)--}}
{{--                                                        <span class="text-xs text-gray-500 block">{{ Str::limit($payment->description, 30) }}</span>--}}
{{--                                                    @endif--}}
{{--                                                </div>--}}
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            @if($order->installments->count() > 0)
                                <div>
                                    <h4 class="font-medium text-gray-700 mb-2">اقساط:</h4>
                                    <div class="space-y-2 max-h-60 overflow-y-auto">
                                        @foreach($order->installments as $installment)
                                            <div class="flex justify-between items-center p-3 rounded-lg
                                                {{ $installment->status === 'paid' ? 'bg-green-50 hover:bg-green-100' :
                                                   ($installment->status === 'overdue' ? 'bg-red-50 hover:bg-red-100' : 'bg-yellow-50 hover:bg-yellow-100') }}
                                                transition-colors">
                                                <div>
                                                    <span class="font-medium">قسط {{ $installment->installment_number }}</span>
                                                    <span class="text-sm block">{{ number_format($installment->amount) }} تومان</span>
                                                </div>
                                                <div class="text-right">
                                                    <span class="text-sm {{ $installment->status === 'paid' ? 'text-green-600' :
                                                                          ($installment->status === 'overdue' ? 'text-red-600' : 'text-yellow-600') }}">
                                                        {{ $installment->status === 'paid' ? 'پرداخت شده' :
                                                           ($installment->status === 'overdue' ? 'تاخیر' : 'در انتظار') }}
                                                    </span>
                                                    <span class="text-xs text-gray-500 block">{{ $installment->due_date->format('Y/m/d') }}</span>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @endif

                            <!-- دکمه پرداخت جدید -->
                            <button data-show-payment-modal class="w-full mt-4 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl transition-colors">
                                ثبت پرداخت جدید
                            </button>
                        </div>
                    @else
                        <!-- اگر پرداختی وجود ندارد -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 p-6 rounded-2xl shadow-md">
                            <h3 class="font-bold text-gray-800 mb-4">ثبت پرداخت</h3>
                            <p class="text-sm text-gray-600 mb-4">هنوز پرداختی برای این سفارش ثبت نشده است.</p>
                            <button data-show-payment-modal class="w-full bg-blue-600 hover:bg-blue-700 text-white font-medium py-2.5 rounded-xl transition-colors">
                                ثبت اولین پرداخت
                            </button>
                        </div>
                    @endif

                    <!-- اطلاعات زمانی -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl shadow-md">
                        <h3 class="font-bold text-purple-800 mb-4">تاریخچه زمانی</h3>
                        <dl class="space-y-3 text-sm">
                            <div class="flex justify-between">
                                <dt class="text-gray-600">ایجاد:</dt>
                                <dd class="font-medium">@jalali($order->created_at) {{ $order->created_at->format('H:i') }}</dd>
                            </div>
                            @if($order->ordered_at)
                                <div class="flex justify-between">
                                    <dt class="text-gray-600">سفارش:</dt>
                                    <dd class="font-medium">@jalali($order->ordered_at) {{ $order->ordered_at->format('H:i') }}</dd>
                                </div>
                            @endif
                            @if($order->prepared_at)
                                <div class="flex justify-between">
                                    <dt class="text-gray-600">آماده‌سازی:</dt>
                                    <dd class="font-medium text-blue-600">@jalali($order->prepared_at) {{ $order->prepared_at->format('H:i') }}</dd>
                                </div>
                            @endif
                            @if($order->ready_at)
                                <div class="flex justify-between">
                                    <dt class="text-gray-600">آماده ارسال:</dt>
                                    <dd class="font-medium text-orange-600">@jalali($order->ready_at) {{ $order->ready_at->format('H:i') }}</dd>
                                </div>
                            @endif
                            @if($order->shipped_at)
                                <div class="flex justify-between">
                                    <dt class="text-gray-600">ارسال:</dt>
                                    <dd class="font-medium text-orange-600">@jalali($order->shipped_at) {{ $order->shipped_at->format('H:i') }}</dd>
                                </div>
                            @endif
                            @if($order->delivered_at)
                                <div class="flex justify-between">
                                    <dt class="text-gray-600">تحویل:</dt>
                                    <dd class="font-medium text-green-600">@jalali($order->delivered_at) {{ $order->delivered_at->format('H:i') }}</dd>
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

        <!-- تب آیتم‌ها -->
        <div data-tab-content="items" class="tab-content">
            <!-- آیتم‌های سفارش -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-gray-200">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                        </svg>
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
                            <th class="px-6 py-3 text-right font-semibold text-gray-700">عملیات</th>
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
                                <td class="px-6 py-4">
                                    @if($item->batches && $item->batches->count() > 0)
                                        <button data-toggle-batch data-item-id="item-{{ $item->id }}"
                                                class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                            <svg class="w-4 h-4 inline ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                                            </svg>
                                            نمایش بچ‌ها
                                        </button>
                                    @else
                                        <span class="text-gray-400 text-sm">بدون بچ</span>
                                    @endif
                                </td>
                            </tr>

                            <!-- جزئیات بچ‌ها -->
                            @if($item->batches && $item->batches->count() > 0)
                                <tr data-batch-details="item-{{ $item->id }}" class="batch-details-row">
                                    <td colspan="7" class="px-6 py-4">
                                        <div class="mb-2 font-medium text-blue-700">بچ‌های استفاده شده:</div>
                                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                            @foreach($item->batches as $batch)
                                                <div class="bg-white p-3 rounded-lg border border-blue-200">
                                                    <div class="font-medium text-gray-900">بچ: {{ $batch->batch_number }}</div>
                                                    <div class="text-xs text-gray-600 mt-1">
                                                        <div>تاریخ دریافت: {{ $batch->received_date->format('Y/m/d') }}</div>
                                                        <div>تعداد استفاده شده: {{ $batch->pivot->quantity_used ?? $batch->pivot->quantity }}</div>
                                                        @if($batch->expiry_date)
                                                            <div>انقضا: {{ $batch->expiry_date->format('Y/m/d') }}</div>
                                                        @endif
                                                        <div>قیمت تمام شده: {{ number_format($batch->unit_cost) }}</div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </td>
                                </tr>
                            @endif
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
                            <td class="px-6 py-3"></td>
                        </tr>
                        @if($order->discount > 0)
                            <tr class="text-red-600">
                                <td colspan="4" class="px-6 py-3 text-left">تخفیف:</td>
                                <td class="px-6 py-3 font-bold">-{{ number_format($order->discount) }}</td>
                                <td colspan="2"></td>
                            </tr>
                        @endif
                        @if($order->tax > 0)
                            <tr>
                                <td colspan="4" class="px-6 py-3 text-left text-gray-700">مالیات:</td>
                                <td class="px-6 py-3 font-bold text-gray-800">+{{ number_format($order->tax) }}</td>
                                <td colspan="2"></td>
                            </tr>
                        @endif
                        @if($order->shipping_cost > 0)
                            <tr>
                                <td colspan="4" class="px-6 py-3 text-left text-gray-700">هزینه ارسال:</td>
                                <td class="px-6 py-3 font-bold text-gray-800">+{{ number_format($order->shipping_cost) }}</td>
                                <td colspan="2"></td>
                            </tr>
                        @endif
                        <tr class="border-t-2 border-gray-300 bg-white">
                            <td colspan="4" class="px-6 py-4 text-left text-lg font-bold text-gray-800">مبلغ نهایی:</td>
                            <td class="px-6 py-4 text-xl font-bold text-emerald-600">{{ number_format($order->final_price) }}</td>
                            <td class="px-6 py-4 text-lg font-bold {{ $order->gross_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($order->gross_profit) }}
                            </td>
                            <td class="px-6 py-4"></td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>

        <!-- تب پرداخت‌ها -->
        <div data-tab-content="payments" class="tab-content">
            <!-- کارت پرداخت‌ها -->
            <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                <div class="p-6 border-b border-gray-200 flex justify-between items-center">
                    <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        پرداخت‌ها
                    </h3>
                    <button data-show-payment-modal class="bg-green-600 hover:bg-green-700 text-white font-medium px-4 py-2 rounded-lg flex items-center gap-2 transition-colors">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        پرداخت جدید
                    </button>
                </div>

                @if($order->payments->count() > 0)
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">#</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">مبلغ</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">روش پرداخت</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">تاریخ</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">توضیحات</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">ثبت کننده</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach($order->payments as $payment)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-medium">{{ $loop->iteration }}</td>
                                    <td class="px-6 py-4 font-bold text-emerald-600">{{ number_format($payment->amount) }}</td>
                                    <td class="px-6 py-4">
                                        <span class="inline-block px-3 py-1 bg-blue-100 text-blue-800 rounded-full text-xs font-medium">
                                            {{ $payment->payment_method_label ?? $payment->payment_method }}
                                        </span>
                                    </td>
{{--                                    <td class="px-6 py-4 text-gray-700">{{ $payment->payment_date->format('Y/m/d H:i') }}</td>--}}
                                    <td class="px-6 py-4 text-gray-600">{{ $payment->description ?? '-' }}</td>
                                    <td class="px-6 py-4 text-gray-700">{{ $payment->createdBy->name ?? 'سیستم' }}</td>
                                </tr>
                            @endforeach
                            </tbody>
                            <tfoot class="bg-gray-50 font-medium">
                            <tr>
                                <td colspan="2" class="px-6 py-3 text-left">مجموع پرداخت‌ها:</td>
                                <td colspan="2"></td>
                                <td class="px-6 py-3 font-bold text-emerald-600">{{ number_format($order->payments->sum('amount')) }}</td>
                                <td class="px-6 py-3"></td>
                            </tr>
                            <tr class="bg-blue-50">
                                <td colspan="2" class="px-6 py-3 text-left">مانده پرداخت:</td>
                                <td colspan="2"></td>
                                <td class="px-6 py-3 font-bold {{ $order->final_price - $order->payments->sum('amount') > 0 ? 'text-red-600' : 'text-green-600' }}">
                                    {{ number_format($order->final_price - $order->payments->sum('amount')) }}
                                </td>
                                <td class="px-6 py-3"></td>
                            </tr>
                            </tfoot>
                        </table>
                    </div>
                @else
                    <div class="p-12 text-center">
                        <svg class="w-16 h-16 text-gray-300 mx-auto mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                        </svg>
                        <h4 class="text-lg font-medium text-gray-700 mb-2">هیچ پرداختی ثبت نشده است</h4>
                        <p class="text-gray-500 mb-6">اولین پرداخت این سفارش را ثبت کنید</p>
                        <button data-show-payment-modal class="bg-green-600 hover:bg-green-700 text-white font-medium px-6 py-3 rounded-lg inline-flex items-center gap-2 transition-colors">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            ثبت اولین پرداخت
                        </button>
                    </div>
                @endif
            </div>

            <!-- کارت اقساط -->
            @if($order->installments->count() > 0)
                <div class="bg-white border border-gray-200 rounded-2xl overflow-hidden shadow-sm">
                    <div class="p-6 border-b border-gray-200">
                        <h3 class="text-lg font-bold text-gray-800 flex items-center gap-2">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                            </svg>
                            اقساط
                        </h3>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-sm">
                            <thead class="bg-gray-50">
                            <tr>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">شماره قسط</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">مبلغ</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">پرداخت شده</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">مانده</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">سررسید</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">وضعیت</th>
                                <th class="px-6 py-3 text-right font-semibold text-gray-700">عملیات</th>
                            </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-200">
                            @foreach($order->installments as $installment)
                                <tr class="hover:bg-gray-50 transition-colors">
                                    <td class="px-6 py-4 font-medium">قسط {{ $installment->installment_number }}</td>
                                    <td class="px-6 py-4 font-bold">{{ number_format($installment->amount) }}</td>
                                    <td class="px-6 py-4 {{ $installment->paid_amount > 0 ? 'text-green-600' : 'text-gray-600' }}">
                                        {{ number_format($installment->paid_amount) }}
                                    </td>
                                    <td class="px-6 py-4 font-bold {{ $installment->remaining > 0 ? 'text-red-600' : 'text-green-600' }}">
                                        {{ number_format($installment->remaining) }}
                                    </td>
                                    <td class="px-6 py-4">
                                        <span class="{{ $installment->due_date->isPast() && $installment->status !== 'paid' ? 'text-red-600' : 'text-gray-600' }}">
                                            {{ verta($installment->due_date)->format('Y/m/d') }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @php
                                            $statusColors = [
                                                'paid' => 'green',
                                                'partial' => 'yellow',
                                                'unpaid' => 'gray',
                                                'overdue' => 'red'
                                            ];
                                        @endphp
{{--                                        {{  $installment->status  }}--}}
                                        <span class="inline-block px-3 py-1 bg-{{ $statusColors[$installment->status] ?? 'gray' }}-100 text-{{ $statusColors[$installment->status] ?? 'gray' }}-800 rounded-full text-xs font-medium">
                                            {{ $installment->status === 'paid' ? 'پرداخت شده' :
                                               ($installment->status === 'partial' ? 'پرداخت جزئی' :
                                               ($installment->status === 'overdue' ? 'تاخیر' : 'پرداخت نشده')) }}
                                        </span>
                                    </td>
                                    <td class="px-6 py-4">
                                        @if($installment->status !== 'paid')
                                            <button data-show-installment-modal
                                                    data-installment-id="{{ $installment->id }}"
                                                    data-remaining="{{ $installment->remaining }}"
                                                    class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                                                ثبت پرداخت
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
            @endif
        </div>

        <!-- تب تاریخچه -->
        <div data-tab-content="timeline" class="tab-content">
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    تاریخچه سفارش
                </h3>

                <div class="relative">
                    <!-- خط عمودی -->
                    <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 h-full w-0.5 bg-gray-200"></div>

                    <!-- رویدادها -->
                    <div class="space-y-8">
                        <!-- رویداد ایجاد -->
                        <div class="relative flex items-start">
                            <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 -translate-y-2">
                                <div class="w-4 h-4 bg-green-500 rounded-full border-2 border-white"></div>
                            </div>
                            <div class="ml-12 md:ml-0 md:w-1/2 md:mr-auto md:pr-8">
                                <div class="bg-green-50 p-4 rounded-lg">
                                    <div class="flex justify-between items-start">
                                        <div>
                                            <h4 class="font-bold text-gray-800">سفارش ایجاد شد</h4>
                                            <p class="text-sm text-gray-600 mt-1">سفارش شماره {{ $order->order_number }} توسط {{ $order->creator->name ?? 'سیستم' }} ثبت شد</p>
                                        </div>
                                        <span class="text-xs text-gray-500">{{ $order->created_at->format('Y/m/d H:i') }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($order->ordered_at && $order->ordered_at != $order->created_at)
                            <div class="relative flex items-start">
                                <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 -translate-y-2">
                                    <div class="w-4 h-4 bg-blue-500 rounded-full border-2 border-white"></div>
                                </div>
                                <div class="ml-12 md:ml-0 md:w-1/2 md:ml-auto md:pl-8">
                                    <div class="bg-blue-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-gray-800">تاریخ سفارش</h4>
                                                <p class="text-sm text-gray-600 mt-1">تاریخ سفارش مشخص شد</p>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $order->ordered_at->format('Y/m/d H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($order->prepared_at)
                            <div class="relative flex items-start">
                                <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 -translate-y-2">
                                    <div class="w-4 h-4 bg-yellow-500 rounded-full border-2 border-white"></div>
                                </div>
                                <div class="ml-12 md:ml-0 md:w-1/2 md:mr-auto md:pr-8">
                                    <div class="bg-yellow-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-gray-800">آماده‌سازی</h4>
                                                <p class="text-sm text-gray-600 mt-1">سفارش در انبار آماده شد</p>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $order->prepared_at->format('Y/m/d H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($order->ready_at)
                            <div class="relative flex items-start">
                                <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 -translate-y-2">
                                    <div class="w-4 h-4 bg-orange-500 rounded-full border-2 border-white"></div>
                                </div>
                                <div class="ml-12 md:ml-0 md:w-1/2 md:ml-auto md:pl-8">
                                    <div class="bg-orange-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-gray-800">آماده ارسال</h4>
                                                <p class="text-sm text-gray-600 mt-1">سفارش آماده ارسال شد</p>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $order->ready_at->format('Y/m/d H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($order->shipped_at)
                            <div class="relative flex items-start">
                                <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 -translate-y-2">
                                    <div class="w-4 h-4 bg-purple-500 rounded-full border-2 border-white"></div>
                                </div>
                                <div class="ml-12 md:ml-0 md:w-1/2 md:mr-auto md:pr-8">
                                    <div class="bg-purple-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-gray-800">ارسال شد</h4>
                                                <p class="text-sm text-gray-600 mt-1">سفارش به پست تحویل داده شد</p>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $order->shipped_at->format('Y/m/d H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif

                        @if($order->delivered_at)
                            <div class="relative flex items-start">
                                <div class="absolute left-4 md:left-1/2 transform md:-translate-x-1/2 -translate-y-2">
                                    <div class="w-4 h-4 bg-green-600 rounded-full border-2 border-white"></div>
                                </div>
                                <div class="ml-12 md:ml-0 md:w-1/2 md:ml-auto md:pl-8">
                                    <div class="bg-green-50 p-4 rounded-lg">
                                        <div class="flex justify-between items-start">
                                            <div>
                                                <h4 class="font-bold text-gray-800">تحویل داده شد</h4>
                                                <p class="text-sm text-gray-600 mt-1">سفارش به مشتری تحویل داده شد</p>
                                            </div>
                                            <span class="text-xs text-gray-500">{{ $order->delivered_at->format('Y/m/d H:i') }}</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- تب مستندات -->
        <div data-tab-content="documents" class="tab-content">
            <div class="bg-white border border-gray-200 rounded-2xl p-6 shadow-sm">
                <h3 class="text-lg font-bold text-gray-800 mb-6 flex items-center gap-2">
                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                    </svg>
                    مستندات سفارش
                </h3>

                <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                    <!-- فاکتور -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white rounded-lg">
                                <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium px-2 py-1 bg-blue-200 text-blue-800 rounded-full">PDF</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">فاکتور فروش</h4>
                        <p class="text-sm text-gray-600 mb-4">فاکتور رسمی سفارش با جزئیات کامل</p>
                        <div class="flex gap-2">
                            <a href="{{ route('orders.print', $order->id) }}" target="_blank" class="flex-1 bg-blue-600 hover:bg-blue-700 text-white text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                مشاهده
                            </a>
                            <a href="{{ route('orders.print', $order->id) }}?download=1" class="flex-1 bg-white border border-blue-600 text-blue-600 hover:bg-blue-50 text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                دانلود
                            </a>
                        </div>
                    </div>

                    <!-- بارنامه -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white rounded-lg">
                                <svg class="w-8 h-8 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17V7m0 10a2 2 0 01-2 2H5a2 2 0 01-2-2V7a2 2 0 012-2h2a2 2 0 012 2m0 10a2 2 0 002 2h2a2 2 0 002-2M9 7a2 2 0 012-2h2a2 2 0 012 2m0 10V7m0 10a2 2 0 002 2h2a2 2 0 002-2V7a2 2 0 00-2-2h-2a2 2 0 00-2 2"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium px-2 py-1 bg-green-200 text-green-800 rounded-full">PDF</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">بارنامه</h4>
                        <p class="text-sm text-gray-600 mb-4">بارنامه حمل و نقل سفارش</p>
                        <div class="flex gap-2">
                            <a href="{{ route('orders.packing-slip', $order->id) }}" target="_blank" class="flex-1 bg-green-600 hover:bg-green-700 text-white text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                مشاهده
                            </a>
                            <a href="{{ route('orders.packing-slip', $order->id) }}?download=1" class="flex-1 bg-white border border-green-600 text-green-600 hover:bg-green-50 text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                دانلود
                            </a>
                        </div>
                    </div>

                    <!-- لیبل ارسال -->
                    <div class="bg-gradient-to-br from-orange-50 to-orange-100 p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white rounded-lg">
                                <svg class="w-8 h-8 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium px-2 py-1 bg-orange-200 text-orange-800 rounded-full">PDF</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">لیبل ارسال</h4>
                        <p class="text-sm text-gray-600 mb-4">لیبل ارسال پستی سفارش</p>
                        <div class="flex gap-2">
                            <a href="{{ route('orders.shipping-label', $order->id) }}" target="_blank" class="flex-1 bg-orange-600 hover:bg-orange-700 text-white text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                مشاهده
                            </a>
                            <a href="{{ route('orders.shipping-label', $order->id) }}?download=1" class="flex-1 bg-white border border-orange-600 text-orange-600 hover:bg-orange-50 text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                دانلود
                            </a>
                        </div>
                    </div>

                    <!-- بارکد -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white rounded-lg">
                                <svg class="w-8 h-8 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium px-2 py-1 bg-purple-200 text-purple-800 rounded-full">PNG</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">بارکد سفارش</h4>
                        <p class="text-sm text-gray-600 mb-4">بارکد شناسایی سفارش برای پیگیری</p>
                        <div class="flex gap-2">
                            <a href="{{ route('orders.barcode', $order->id) }}" target="_blank" class="flex-1 bg-purple-600 hover:bg-purple-700 text-white text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                مشاهده
                            </a>
                            <a href="{{ route('orders.barcode', $order->id) }}?download=1" class="flex-1 bg-white border border-purple-600 text-purple-600 hover:bg-purple-50 text-center py-2 rounded-lg text-sm font-medium transition-colors">
                                دانلود
                            </a>
                        </div>
                    </div>

                    <!-- صورت‌حساب مشتری -->
                    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white rounded-lg">
                                <svg class="w-8 h-8 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium px-2 py-1 bg-indigo-200 text-indigo-800 rounded-full">PDF</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">صورت‌حساب مشتری</h4>
                        <p class="text-sm text-gray-600 mb-4">صورت‌حساب مالی برای مشتری</p>
                        <button class="w-full bg-indigo-600 hover:bg-indigo-700 text-white text-center py-2 rounded-lg text-sm font-medium transition-colors">
                            ارسال به مشتری
                        </button>
                    </div>

                    <!-- گزارش مالی -->
                    <div class="bg-gradient-to-br from-emerald-50 to-emerald-100 p-6 rounded-2xl">
                        <div class="flex items-center justify-between mb-4">
                            <div class="p-3 bg-white rounded-lg">
                                <svg class="w-8 h-8 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                            </div>
                            <span class="text-xs font-medium px-2 py-1 bg-emerald-200 text-emerald-800 rounded-full">Excel</span>
                        </div>
                        <h4 class="font-bold text-gray-800 mb-2">گزارش مالی</h4>
                        <p class="text-sm text-gray-600 mb-4">گزارش کامل سود و زیان سفارش</p>
                        <button class="w-full bg-emerald-600 hover:bg-emerald-700 text-white text-center py-2 rounded-lg text-sm font-medium transition-colors">
                            دانلود Excel
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- مودال ثبت پرداخت -->
    <div id="paymentModal" class="modal-backdrop">
        <div class="modal-container">
            <div class="modal-header">
                <h3 class="text-xl font-bold text-gray-900">ثبت پرداخت جدید</h3>
                <button type="button" data-close-modal data-modal-type="payment" class="modal-close">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

                <form action="{{ route('orders.add-payment', $order->id) }}" method="POST" id="paymentForm">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">مبلغ پرداخت (تومان)</label>
                            <input type="number" name="amount" required
                                   id="paymentAmount"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
    {{--                               min="1"--}}
    {{--                               max="{{ $order->final_price - $order->payments->sum('amount') }}"--}}
                            >
                            <div class="mt-1 text-sm text-gray-500">
                                مانده2 پرداخت: <span id="remainingAmountDisplay">{{ number_format($order->final_price - $order->payments->sum('amount')) }}</span> تومان
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">روش پرداخت</label>
                            <select name="method" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                                @foreach(\App\Enums\PaymentMethod::cases() as $method)
                                    <option value="{{ $method->value }}">{{ $method->label() }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ پرداخت</label>
                            <input type="datetime-local" name="payment_date" value="{{ date('Y-m-d\TH:i') }}"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">توضیحات</label>
                            <textarea name="description" rows="3"
                                      class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                      placeholder="توضیحات پرداخت..."></textarea>
                        </div>
                    </div>

                    <div class="flex gap-3 mt-6">
                        <button type="button" data-close-modal data-modal-type="payment"
                                class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2.5 rounded-lg transition-colors">
                            انصراف
                        </button>
                        <button type="submit"
                                class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 rounded-lg transition-colors">
                            ثبت پرداخت
                        </button>
                    </div>
                </form>
        </div>
    </div>

    <!-- مودال پرداخت قسط -->
    <div id="installmentPaymentModal" class="modal-backdrop">
        <div class="modal-container">
            <div class="modal-header">
                <h3 class="text-xl font-bold text-gray-900">پرداخت قسط</h3>
                <button type="button" data-close-modal data-modal-type="installment" class="modal-close">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <form id="installmentPaymentForm" method="POST">
                @csrf
                <input type="hidden" name="installment_id" id="installmentIdInput">
                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">مبلغ پرداخت (تومان)</label>
                        <input type="number" name="amount" required
                               id="installmentPaymentAmount"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
                               min="1">
                        <div class="mt-1 text-sm text-gray-500">
                            مانده قسط: <span id="installmentRemainingDisplay">0</span> تومان
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">روش پرداخت</label>
                        <select name="method" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            @foreach(\App\Enums\PaymentMethod::cases() as $method)
                                <option value="{{ $method->value }}">{{ $method->label() }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">تاریخ پرداخت</label>
                        <input type="datetime-local" name="payment_date" value="{{ date('Y-m-d\TH:i') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">توضیحات</label>
                        <textarea name="description" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                  placeholder="توضیحات پرداخت قسط..."></textarea>
                    </div>
                </div>

                <div class="flex gap-3 mt-6">
                    <button type="button" data-close-modal data-modal-type="installment"
                            class="flex-1 bg-gray-300 hover:bg-gray-400 text-gray-800 font-medium py-2.5 rounded-lg transition-colors">
                        انصراف
                    </button>
                    <button type="submit"
                            class="flex-1 bg-green-600 hover:bg-green-700 text-white font-medium py-2.5 rounded-lg transition-colors">
                        ثبت پرداخت
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- داده‌های پنهان برای JS -->
    @if(session('success'))
        <div id="successMessage" data-message="{{ session('success') }}" style="display: none;"></div>
    @endif

    @if(session('error'))
        <div id="errorMessage" data-message="{{ session('error') }}" style="display: none;"></div>
    @endif

    <div id="orderData"
         data-remaining="{{ $order->final_price - $order->payments->sum('amount') }}"
         style="display: none;">
    </div>

    <!-- استایل‌های مودال -->
    <style>
        .modal-backdrop {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background-color: rgba(0, 0, 0, 0.5);
            z-index: 9999;
            align-items: center;
            justify-content: center;
            padding: 1rem;
            opacity: 0;
            transition: opacity 0.3s ease;
        }

        .modal-backdrop.show {
            opacity: 1;
        }

        .modal-container {
            background: white;
            border-radius: 1rem;
            padding: 1.5rem;
            max-width: 28rem;
            width: 100%;
            max-height: 90vh;
            overflow-y: auto;
            transform: scale(0.9);
            transition: transform 0.3s ease;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        .modal-backdrop.show .modal-container {
            transform: scale(1);
        }

        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 1.5rem;
        }

        .modal-close {
            background: none;
            border: none;
            padding: 0.5rem;
            cursor: pointer;
            color: #6b7280;
            border-radius: 0.375rem;
            transition: all 0.2s;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .modal-close:hover {
            color: #374151;
            background-color: #f3f4f6;
        }

        .tab-content {
            display: none;
        }

        .tab-content.active {
            display: block;
        }

        .tab-button.active {
            border-color: #3b82f6 !important;
            color: #2563eb !important;
        }

        .batch-details-row {
            display: none;
            background-color: #eff6ff;
        }

        .batch-details-row.show {
            display: table-row;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        body.modal-open {
            overflow: hidden;
        }
    </style>

    <!-- JavaScript -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // تنظیمات اصلی
            const state = {
                activeTab: 'overview',
                openBatchDetails: [],
                showPaymentModal: false,
                showInstallmentPaymentModal: false,
                paymentAmount: 0,
                remainingAmount: parseFloat(document.getElementById('orderData')?.dataset.remaining || 0),
                selectedInstallmentId: null,
                selectedInstallmentRemaining: 0,
                installmentPaymentAmount: 0
            };

            // عناصر DOM مهم
            const elements = {
                // تب‌ها
                tabButtons: document.querySelectorAll('[data-tab-button]'),
                tabContents: document.querySelectorAll('[data-tab-content]'),

                // مودال‌ها
                paymentModal: document.getElementById('paymentModal'),
                installmentPaymentModal: document.getElementById('installmentPaymentModal'),

                // فرم‌ها
                paymentForm: document.getElementById('paymentForm'),
                installmentPaymentForm: document.getElementById('installmentPaymentForm'),

                // ورودی‌ها
                paymentAmountInput: document.getElementById('paymentAmount'),
                installmentPaymentAmountInput: document.getElementById('installmentPaymentAmount'),
                installmentIdInput: document.getElementById('installmentIdInput'),

                // نمایش مقادیر
                remainingAmountDisplay: document.getElementById('remainingAmountDisplay'),
                installmentRemainingDisplay: document.getElementById('installmentRemainingDisplay'),

                // دکمه‌های بازکننده مودال
                showPaymentBtns: document.querySelectorAll('[data-show-payment-modal]'),
                showInstallmentBtns: document.querySelectorAll('[data-show-installment-modal]'),

                // دکمه‌های بستن مودال
                closeModalBtns: document.querySelectorAll('[data-close-modal]'),

                // نمایش جزئیات بچ‌ها
                batchToggleBtns: document.querySelectorAll('[data-toggle-batch]')
            };

            // مقداردهی اولیه - مخفی کردن مودال‌ها
            function initializeModals() {
                if (elements.paymentModal) {
                    elements.paymentModal.style.display = 'none';
                }
                if (elements.installmentPaymentModal) {
                    elements.installmentPaymentModal.style.display = 'none';
                }
            }

            // مدیریت تب‌ها
            function initTabs() {
                if (!elements.tabButtons.length) return;

                // نمایش تب اول به صورت پیش‌فرض
                showTab('overview');

                // اضافه کردن event listener به دکمه‌های تب
                elements.tabButtons.forEach(button => {
                    button.addEventListener('click', function() {
                        const tabName = this.dataset.tab;
                        showTab(tabName);
                    });
                });
            }

            // نمایش تب خاص
            function showTab(tabName) {
                // حذف active از همه دکمه‌ها
                elements.tabButtons.forEach(btn => {
                    btn.classList.remove('active', 'border-blue-500', 'text-blue-600');
                    btn.classList.add('border-transparent', 'text-gray-500');
                });

                // اضافه کردن active به دکمه انتخاب شده
                const activeBtn = document.querySelector(`[data-tab-button="${tabName}"]`);
                if (activeBtn) {
                    activeBtn.classList.add('active', 'border-blue-500', 'text-blue-600');
                    activeBtn.classList.remove('border-transparent', 'text-gray-500');
                }

                // مخفی کردن همه محتواها
                elements.tabContents.forEach(content => {
                    content.classList.remove('active');
                    content.style.display = 'none';
                });

                // نمایش محتوای تب انتخاب شده
                const activeContent = document.querySelector(`[data-tab-content="${tabName}"]`);
                if (activeContent) {
                    activeContent.classList.add('active');
                    activeContent.style.display = 'block';
                    state.activeTab = tabName;
                }
            }

            // مدیریت مودال پرداخت
            function initPaymentModal() {
                elements.showPaymentBtns.forEach(btn => {
                    btn.addEventListener('click', function(e) {
                        e.preventDefault();
                        openPaymentModal();
                    });
                });

                // اگر فرم پرداخت وجود دارد، اضافه کردن event listener برای مقداردهی
                if (elements.paymentAmountInput) {
                    elements.paymentAmountInput.addEventListener('input', function() {
                        state.paymentAmount = parseFloat(this.value) || 0;
                        updateRemainingAmountDisplay();
                    });

                    // تنظیم حداکثر مقدار
                    elements.paymentAmountInput.max = state.remainingAmount;

                    // مقدار اولیه
                    state.paymentAmount = parseFloat(elements.paymentAmountInput.value) || 0;
                }
            }

            // باز کردن مودال پرداخت
            function openPaymentModal() {
                state.showPaymentModal = true;
                if (elements.paymentModal) {
                    elements.paymentModal.style.display = 'flex';
                    setTimeout(() => {
                        elements.paymentModal.classList.add('show');
                    }, 10);

                    // تنظیم فوکوس روی اولین فیلد
                    if (elements.paymentAmountInput) {
                        elements.paymentAmountInput.focus();
                        elements.paymentAmountInput.select();
                    }

                    // به‌روزرسانی نمایش
                    updateRemainingAmountDisplay();
                }

                // غیرفعال کردن اسکرول body
                document.body.classList.add('modal-open');
            }

            // بستن مودال پرداخت
            function closePaymentModal() {
                state.showPaymentModal = false;
                if (elements.paymentModal) {
                    elements.paymentModal.classList.remove('show');
                    setTimeout(() => {
                        elements.paymentModal.style.display = 'none';
                    }, 300);
                }

                // فعال کردن اسکرول body
                document.body.classList.remove('modal-open');
            }

            // مدیریت مودال پرداخت قسط
            function initInstallmentPaymentModal() {
                elements.showInstallmentBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const installmentId = this.dataset.installmentId;
                        const remaining = this.dataset.remaining;
                        openInstallmentPaymentModal(installmentId, remaining);
                    });
                });
            }

            // باز کردن مودال پرداخت قسط
            function openInstallmentPaymentModal(installmentId, remaining) {
                state.selectedInstallmentId = installmentId;
                state.selectedInstallmentRemaining = parseFloat(remaining);
                state.installmentPaymentAmount = state.selectedInstallmentRemaining;
                state.showInstallmentPaymentModal = true;

                if (elements.installmentPaymentModal) {
                    elements.installmentPaymentModal.style.display = 'flex';
                    setTimeout(() => {
                        elements.installmentPaymentModal.classList.add('show');
                    }, 10);

                    // تنظیم مقدار فیلدها
                    if (elements.installmentIdInput) {
                        elements.installmentIdInput.value = state.selectedInstallmentId;
                    }

                    if (elements.installmentPaymentAmountInput) {
                        elements.installmentPaymentAmountInput.value = state.installmentPaymentAmount;
                        elements.installmentPaymentAmountInput.max = state.selectedInstallmentRemaining;
                        elements.installmentPaymentAmountInput.focus();
                        elements.installmentPaymentAmountInput.select();
                    }

                    // به‌روزرسانی نمایش
                    updateInstallmentRemainingDisplay();
                }

                document.body.classList.add('modal-open');
            }

            // بستن مودال پرداخت قسط
            function closeInstallmentPaymentModal() {
                state.showInstallmentPaymentModal = false;
                if (elements.installmentPaymentModal) {
                    elements.installmentPaymentModal.classList.remove('show');
                    setTimeout(() => {
                        elements.installmentPaymentModal.style.display = 'none';
                    }, 300);
                }
                document.body.classList.remove('modal-open');
            }

            // مدیریت بستن کلیک روی backdrop
            function initBackdropClick() {
                [elements.paymentModal, elements.installmentPaymentModal].forEach(modal => {
                    if (modal) {
                        modal.addEventListener('click', function(e) {
                            if (e.target === this) {
                                if (modal === elements.paymentModal) {
                                    closePaymentModal();
                                } else {
                                    closeInstallmentPaymentModal();
                                }
                            }
                        });
                    }
                });
            }

            // مدیریت دکمه‌های بستن
            function initCloseButtons() {
                elements.closeModalBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const modalType = this.dataset.modalType;
                        if (modalType === 'payment') {
                            closePaymentModal();
                        } else if (modalType === 'installment') {
                            closeInstallmentPaymentModal();
                        }
                    });
                });
            }

            // به‌روزرسانی نمایش مانده پرداخت
            function updateRemainingAmountDisplay() {
                const newRemaining = state.remainingAmount - state.paymentAmount;
                if (elements.remainingAmountDisplay) {
                    elements.remainingAmountDisplay.textContent = formatNumber(Math.max(0, newRemaining));
                }
            }

            // به‌روزرسانی نمایش مانده قسط
            function updateInstallmentRemainingDisplay() {
                if (elements.installmentRemainingDisplay) {
                    elements.installmentRemainingDisplay.textContent = formatNumber(state.selectedInstallmentRemaining);
                }
            }

            // مدیریت نمایش جزئیات بچ‌ها
            function initBatchDetails() {
                elements.batchToggleBtns.forEach(btn => {
                    btn.addEventListener('click', function() {
                        const itemId = this.dataset.itemId;
                        toggleBatchDetails(itemId);
                    });
                });
            }

            // نمایش/مخفی کردن جزئیات بچ‌ها
            function toggleBatchDetails(itemId) {
                const index = state.openBatchDetails.indexOf(itemId);
                const detailsRow = document.querySelector(`[data-batch-details="${itemId}"]`);

                if (index === -1) {
                    // نمایش
                    state.openBatchDetails.push(itemId);
                    if (detailsRow) {
                        detailsRow.classList.add('show');
                    }
                } else {
                    // مخفی کردن
                    state.openBatchDetails.splice(index, 1);
                    if (detailsRow) {
                        detailsRow.classList.remove('show');
                    }
                }
            }

            // فرمت اعداد
            function formatNumber(num) {
                return new Intl.NumberFormat('fa-IR').format(num);
            }

            // اعتبارسنجی فرم‌ها
            function initFormValidation() {
                if (elements.paymentForm) {
                    elements.paymentForm.addEventListener('submit', function(e) {
                        const amountInput = this.querySelector('input[name="amount"]');
                        if (amountInput && parseFloat(amountInput.value) > state.remainingAmount) {
                            e.preventDefault();
                            showError('مبلغ پرداخت نمی‌تواند بیشتر از مانده پرداخت باشد.');
                        }
                    });
                }

                if (elements.installmentPaymentForm) {
                    elements.installmentPaymentForm.addEventListener('submit', function(e) {
                        const amountInput = this.querySelector('input[name="amount"]');
                        if (amountInput && parseFloat(amountInput.value) > state.selectedInstallmentRemaining) {
                            e.preventDefault();
                            showError('مبلغ پرداخت نمی‌تواند بیشتر از مانده قسط باشد.');
                        }

                        // تنظیم action فرم
                        if (state.selectedInstallmentId) {
                            this.action = `/installments/${state.selectedInstallmentId}/pay`;
                        }
                    });
                }
            }

            // نمایش خطا
            function showError(message) {
                // استفاده از alert ساده
                alert(message);
            }

            // مدیریت کلیک خارج از مودال با Esc
            function initEscapeKey() {
                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape') {
                        if (state.showPaymentModal) {
                            closePaymentModal();
                        }
                        if (state.showInstallmentPaymentModal) {
                            closeInstallmentPaymentModal();
                        }
                    }
                });
            }

            // نمایش نوتیفیکیشن‌ها
            function showNotifications() {
                // اگر پیام موفقیت وجود دارد
                const successMessage = document.getElementById('successMessage');
                if (successMessage) {
                    const message = successMessage.dataset.message;
                    showToast(message, 'success');
                }

                // اگر پیام خطا وجود دارد
                const errorMessage = document.getElementById('errorMessage');
                if (errorMessage) {
                    const message = errorMessage.dataset.message;
                    showToast(message, 'error');
                }
            }

            // نمایش toast
            function showToast(message, type = 'info') {
                // ایجاد toast element
                const toast = document.createElement('div');
                toast.className = `fixed top-4 right-4 z-50 px-6 py-3 rounded-lg shadow-lg text-white ${
                    type === 'success' ? 'bg-green-500' :
                        type === 'error' ? 'bg-red-500' : 'bg-blue-500'
                }`;
                toast.textContent = message;
                toast.style.transform = 'translateX(120%)';
                toast.style.transition = 'transform 0.3s ease-in-out';

                document.body.appendChild(toast);

                // نمایش toast
                setTimeout(() => {
                    toast.style.transform = 'translateX(0)';
                }, 10);

                // حذف بعد از 5 ثانیه
                setTimeout(() => {
                    toast.style.transform = 'translateX(120%)';
                    setTimeout(() => {
                        if (toast.parentNode) {
                            toast.parentNode.removeChild(toast);
                        }
                    }, 300);
                }, 5000);
            }

            // مقداردهی اولیه همه چیز
            function init() {
                initializeModals();
                initTabs();
                initPaymentModal();
                initInstallmentPaymentModal();
                initBackdropClick();
                initCloseButtons();
                initBatchDetails();
                initFormValidation();
                initEscapeKey();
                showNotifications();
            }

            // راه‌اندازی
            init();
        });
    </script>
@endsection

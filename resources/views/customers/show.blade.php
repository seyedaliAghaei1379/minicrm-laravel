@extends('layouts.sidebar')

@section('title', 'جزئیات مشتری: ' . $customer->name)
@section('page-title', 'جزئیات مشتری')

@section('content')
    <div class="space-y-6">
        <!-- هدر صفحه -->
        <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-4">
            <div>
                <h1 class="text-2xl md:text-3xl font-bold text-gray-900">
                    {{ $customer->name }}
                    @if($customer->company_name)
                        <span class="text-lg text-gray-600">({{ $customer->company_name }})</span>
                    @endif
                </h1>
                <p class="text-gray-600 mt-1">
                    مشاهده کامل اطلاعات و تاریخچه مشتری
                </p>
            </div>
            <div class="flex items-center gap-3">
                <a href="{{ route('customers.edit', $customer->id) }}"
                   class="inline-flex items-center gap-2 bg-yellow-500 hover:bg-yellow-600 text-white px-5 py-2.5 rounded-lg transition-all shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    ویرایش
                </a>
                <a href="{{ route('customers.index') }}"
                   class="inline-flex items-center gap-2 bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2.5 rounded-lg transition-all">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- کارت‌های وضعیت -->
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- وضعیت مشتری -->
            <div class="bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-blue-700 mb-1">وضعیت</p>
                        <div class="flex items-center gap-2">
                            <div class="w-2 h-2 rounded-full {{ $customer->status === 'active' ? 'bg-green-500' : 'bg-red-500' }}"></div>
                            <span class="font-bold text-gray-900">{{ $customer->status_text }}</span>
                        </div>
                    </div>
                    <div class="w-12 h-12 bg-white/50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- نوع مشتری -->
            <div class="bg-gradient-to-br from-purple-50 to-purple-100 border border-purple-200 rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-purple-700 mb-1">نوع مشتری</p>
                        <p class="font-bold text-gray-900">{{ $customer->type }}</p>
                    </div>
                    <div class="w-12 h-12 bg-white/50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- تعداد سفارشات -->
            <div class="bg-gradient-to-br from-green-50 to-green-100 border border-green-200 rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-green-700 mb-1">تعداد سفارشات</p>
                        <p class="font-bold text-gray-900">{{ $customer->orders_count ?? 0 }}</p>
                    </div>
                    <div class="w-12 h-12 bg-white/50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- مجموع خرید -->
            <div class="bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 rounded-xl p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-sm text-orange-700 mb-1">مجموع خرید</p>
                        <p class="font-bold text-gray-900">{{ number_format($customer->total_spent ?? 0) }} تومان</p>
                    </div>
                    <div class="w-12 h-12 bg-white/50 rounded-lg flex items-center justify-center">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- محتوای اصلی -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- ستون اصلی -->
            <div class="lg:col-span-2 space-y-6">
                <!-- اطلاعات تماس -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">اطلاعات تماس</h2>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- ایمیل -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">ایمیل</label>
                                <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-gray-900">{{ $customer->email ?? 'ثبت نشده' }}</span>
                                </div>
                            </div>

                            <!-- تلفن ثابت -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">تلفن ثابت</label>
                                <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                    </svg>
                                    <span class="text-gray-900">{{ $customer->phone ?? 'ثبت نشده' }}</span>
                                </div>
                            </div>

                            <!-- موبایل -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">موبایل</label>
                                <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                    </svg>
                                    <span class="text-gray-900">{{ $customer->mobile ?? 'ثبت نشده' }}</span>
                                </div>
                            </div>

                            <!-- کد ملی -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">کد ملی</label>
                                <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                    <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                    </svg>
                                    <span class="text-gray-900">{{ $customer->national_code ?? 'ثبت نشده' }}</span>
                                </div>
                            </div>

                            <!-- تاریخ تولد -->
                            @if($customer->birth_date)
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">تاریخ تولد</label>
                                    <div class="flex items-center gap-2 p-3 bg-gray-50 rounded-lg">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                        <span class="text-gray-900">@jalali($customer->birth_date)</span>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- آدرس -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">آدرس</h2>
                        </div>

                        <div class="space-y-6">
                            <!-- آدرس کامل -->
                            @if($customer->address)
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">آدرس کامل</label>
                                    <div class="p-4 bg-gray-50 rounded-lg border border-gray-200">
                                        <p class="text-gray-900 leading-relaxed">{{ $customer->address }}</p>
                                    </div>
                                </div>
                            @endif

                            <!-- شهر، کد پستی، کشور -->
                            <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">شهر</label>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-900">{{ $customer->city ?? 'ثبت نشده' }}</span>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">کد پستی</label>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-900">{{ $customer->postal_code ?? 'ثبت نشده' }}</span>
                                    </div>
                                </div>
                                <div class="space-y-2">
                                    <label class="block text-sm font-medium text-gray-700">کشور</label>
                                    <div class="p-3 bg-gray-50 rounded-lg">
                                        <span class="text-gray-900">{{ $customer->country ?? 'ایران' }}</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- اطلاعات مالی -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200">
                    <div class="p-6">
                        <div class="flex items-center gap-3 mb-6">
                            <div class="w-10 h-10 bg-indigo-100 rounded-lg flex items-center justify-center">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                            </div>
                            <h2 class="text-xl font-bold text-gray-900">اطلاعات مالی</h2>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                            <!-- سقف اعتبار -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">سقف اعتبار</label>
                                <div class="p-4 bg-gradient-to-br from-blue-50 to-blue-100 border border-blue-200 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-blue-700">{{ number_format($customer->credit_limit) }}</div>
                                    <p class="text-sm text-blue-600 mt-1">تومان</p>
                                </div>
                            </div>

                            <!-- مانده حساب -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">مانده حساب</label>
                                <div class="p-4 bg-gradient-to-br {{ $customer->balance >= 0 ? 'from-green-50 to-green-100 border-green-200' : 'from-red-50 to-red-100 border-red-200' }} border rounded-lg text-center">
                                    <div class="text-2xl font-bold {{ $customer->balance >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                        {{ number_format($customer->balance) }}
                                    </div>
                                    <p class="text-sm {{ $customer->balance >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">تومان</p>
                                </div>
                            </div>

                            <!-- امتیاز وفاداری -->
                            <div class="space-y-2">
                                <label class="block text-sm font-medium text-gray-700">امتیاز وفاداری</label>
                                <div class="p-4 bg-gradient-to-br from-orange-50 to-orange-100 border border-orange-200 rounded-lg text-center">
                                    <div class="text-2xl font-bold text-orange-700">{{ number_format($customer->points) }}</div>
                                    <p class="text-sm text-orange-600 mt-1">امتیاز</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- آخرین سفارشات -->
                @if($customer->orders && $customer->orders->count() > 0)
                    <div class="bg-white rounded-xl shadow-md border border-gray-200">
                        <div class="p-6">
                            <div class="flex items-center justify-between mb-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                    </div>
                                    <h2 class="text-xl font-bold text-gray-900">آخرین سفارشات</h2>
                                </div>
                                <a href="{{ route('orders.index', ['customer' => $customer->id]) }}"
                                   class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                                    مشاهده همه
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                    </svg>
                                </a>
                            </div>

                            <div class="overflow-x-auto rounded-lg border border-gray-200">
                                <table class="w-full min-w-max">
                                    <thead class="bg-gray-50">
                                    <tr>
                                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">شماره سفارش</th>
                                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">تاریخ</th>
                                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">مبلغ</th>
                                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">وضعیت</th>
                                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">عملیات</th>
                                    </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-200">
                                    @foreach($customer->orders->take(5) as $order)
                                        <tr class="hover:bg-gray-50 transition-colors">
                                            <td class="px-4 py-3">
                                                <span class="font-medium text-gray-900">#{{ $order->id }}</span>
                                            </td>
                                            <td class="px-4 py-3 text-sm text-gray-600">
                                                @jalali($order->created_at)
                                            </td>
                                            <td class="px-4 py-3 font-medium text-gray-900">
                                                {{ number_format($order->final_price ?? $order->total_price) }} تومان
                                            </td>
                                            <td class="px-4 py-3">
                                        <span class="inline-flex items-center gap-1 px-3 py-1 rounded-full text-xs font-medium
                                            {{ $order->status === 'completed' ? 'bg-green-100 text-green-800' : '' }}
                                            {{ $order->status === 'pending' ? 'bg-yellow-100 text-yellow-800' : '' }}
                                            {{ $order->status === 'cancelled' ? 'bg-red-100 text-red-800' : '' }}">
                                            {{ $order->status_text ?? $order->status }}
                                        </span>
                                            </td>
                                            <td class="px-4 py-3">
                                                <a href="{{ route('orders.show', $order->id) }}"
                                                   class="inline-flex items-center gap-1 text-blue-600 hover:text-blue-800 text-sm">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                                    </svg>
                                                    مشاهده
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                @endif
            </div>

            <!-- ستون کناری -->
            <div class="space-y-6">
                <!-- خلاصه مالی -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">خلاصه مالی</h3>
                        <div class="space-y-3">
                            <!-- اعتبار باقیمانده -->
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-600">اعتبار باقیمانده</span>
                                <span class="font-bold {{ $creditAvailable >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format($creditAvailable) }}
                            </span>
                            </div>

                            <!-- مجموع پرداختی -->
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-600">مجموع پرداختی</span>
                                <span class="font-bold text-blue-600">
                                {{ number_format($customer->total_paid ?? 0) }}
                            </span>
                            </div>

                            <!-- مانده بدهی -->
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-600">مانده بدهی</span>
                                <span class="font-bold {{ $customer->balance <= 0 ? 'text-green-600' : 'text-red-600' }}">
                                {{ number_format(abs($customer->balance)) }}
                            </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- اطلاعات شرکت (برای مشتری حقوقی) -->
                @if($customer->type === 'حقوقی')
                    <div class="bg-white rounded-xl shadow-md border border-gray-200">
                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">اطلاعات شرکت</h3>
                            </div>

                            <div class="space-y-3">
                                @if($customer->economic_code)
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">کد اقتصادی</label>
                                        <div class="p-3 bg-gray-50 rounded-lg">
                                            <span class="text-gray-900">{{ $customer->economic_code }}</span>
                                        </div>
                                    </div>
                                @endif

                                @if($customer->registration_number)
                                    <div class="space-y-2">
                                        <label class="block text-sm font-medium text-gray-700">شماره ثبت</label>
                                        <div class="p-3 bg-gray-50 rounded-lg">
                                            <span class="text-gray-900">{{ $customer->registration_number }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                @endif

                <!-- اطلاعات زمانی -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">اطلاعات زمانی</h3>
                        <div class="space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">تاریخ ایجاد</span>
                                <span class="text-sm font-medium text-gray-900">@jalali($customer->created_at)</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600">آخرین ویرایش</span>
                                <span class="text-sm font-medium text-gray-900">@jalali($customer->updated_at)</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- توضیحات -->
                @if($customer->notes)
                    <div class="bg-white rounded-xl shadow-md border border-gray-200">
                        <div class="p-6">
                            <div class="flex items-center gap-3 mb-4">
                                <div class="w-10 h-10 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                    </svg>
                                </div>
                                <h3 class="text-lg font-bold text-gray-900">توضیحات</h3>
                            </div>
                            <div class="p-3 bg-gray-50 rounded-lg">
                                <p class="text-gray-700 whitespace-pre-line">{{ $customer->notes }}</p>
                            </div>
                        </div>
                    </div>
                @endif

                <!-- لینک‌های سریع -->
                <div class="bg-white rounded-xl shadow-md border border-gray-200">
                    <div class="p-6">
                        <h3 class="text-lg font-bold text-gray-900 mb-4">لینک‌های سریع</h3>
                        <div class="space-y-2">
                            <a href="{{ route('orders.create', ['customer_id' => $customer->id]) }}"
                               class="flex items-center gap-3 p-3 bg-blue-50 hover:bg-blue-100 rounded-lg transition-colors">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">ایجاد سفارش جدید</span>
                            </a>
                            <a href="{{ route('ledger.customer', $customer->id) }}"
                               class="flex items-center gap-3 p-3 bg-green-50 hover:bg-green-100 rounded-lg transition-colors">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">دفتر حساب مشتری</span>
                            </a>
                            <a href="{{ route('payments.create', ['customer_id' => $customer->id]) }}"
                               class="flex items-center gap-3 p-3 bg-purple-50 hover:bg-purple-100 rounded-lg transition-colors">
                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"/>
                                </svg>
                                <span class="text-sm font-medium text-gray-900">ثبت پرداخت جدید</span>
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* استایل‌های سفارشی برای بهبود ظاهر */
        .hover-lift {
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }
        .hover-lift:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* انیمیشن برای کارت‌ها */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(10px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .animate-fade-in {
            animation: fadeIn 0.3s ease-out;
        }
    </style>
@endsection

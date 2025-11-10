@extends('layouts.sidebar')
@section('title', 'جزئیات مشتری: ' . $customer->name)
@section('page-title', 'جزئیات مشتری: ' . $customer->name)
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">جزئیات مشتری: {{ $customer->name }}</h2>
                <p class="text-gray-600 mt-1">مشاهده کامل اطلاعات مشتری</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('customers.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- محتوای اصلی -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- بخش اصلی اطلاعات -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- هدر مشتری -->
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6 pb-6 border-b border-gray-200">
                            <div class="md:col-span-2">
                                <div class="flex items-center gap-4">
                                    <div class="w-20 h-20 bg-blue-500 rounded-2xl flex items-center justify-center shadow-lg">
                                        <svg class="w-10 h-10 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <h1 class="text-3xl font-bold text-gray-900">{{ $customer->name }}</h1>
                                        @if($customer->company_name)
                                            <p class="text-lg text-gray-600 mt-1">{{ $customer->company_name }}</p>
                                        @endif
                                        <div class="flex flex-wrap gap-2 mt-3">
                                            <span class="bg-green-100 text-green-800 px-3 py-1.5 rounded-full text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                </svg>
                                                {{ $customer->status_text }}
                                            </span>
                                            <span class="bg-purple-100 text-purple-800 px-3 py-1.5 rounded-full text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                </svg>
                                                {{ $customer->type }}
                                            </span>
                                            <span class="bg-blue-100 text-blue-800 px-3 py-1.5 rounded-full text-sm font-medium flex items-center gap-1">
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                                </svg>
                                                {{ $customer->credit_status_text }}
                                            </span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="flex items-center justify-start md:justify-end">
                                <div class="text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ $customer->total_orders }}</div>
                                    <div class="text-sm text-gray-600">سفارش</div>
                                </div>
                            </div>
                        </div>

                        <!-- اطلاعات تماس -->
                        <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                            <h3 class="text-lg font-semibold text-blue-800 mb-5 pb-3 border-b border-blue-200 flex items-center gap-2">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                </svg>
                                اطلاعات تماس
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($customer->email)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">ایمیل</p>
                                            <p class="font-medium text-gray-900">{{ $customer->email }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($customer->phone)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">تلفن ثابت</p>
                                            <p class="font-medium text-gray-900">{{ $customer->phone }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($customer->mobile)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">موبایل</p>
                                            <p class="font-medium text-gray-900">{{ $customer->mobile }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($customer->national_code)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-orange-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">کد ملی</p>
                                            <p class="font-medium text-gray-900">{{ $customer->national_code }}</p>
                                        </div>
                                    </div>
                                @endif

                                @if($customer->birth_date)
                                    <div class="flex items-center gap-3">
                                        <div class="w-10 h-10 bg-red-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm text-gray-600">تاریخ تولد</p>
                                            <p class="font-medium text-gray-900">@jalali($customer->birth_date)</p>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- آدرس -->
                        <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                            <h3 class="text-lg font-semibold text-green-800 mb-5 pb-3 border-b border-green-200 flex items-center gap-2">
                                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                آدرس
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                @if($customer->address)
                                    <div class="md:col-span-2">
                                        <div class="flex items-start gap-3">
                                            <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center mt-1">
                                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600 mb-1">آدرس کامل</p>
                                                <p class="font-medium text-gray-900">{{ $customer->address }}</p>
                                            </div>
                                        </div>
                                    </div>
                                @endif

                                <div class="grid grid-cols-1 md:grid-cols-3 gap-4 md:col-span-2">
                                    @if($customer->city)
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-600">شهر</p>
                                                <p class="text-sm font-medium text-gray-900">{{ $customer->city }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if($customer->postal_code)
                                        <div class="flex items-center gap-3">
                                            <div class="w-8 h-8 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-xs text-gray-600">کد پستی</p>
                                                <p class="text-sm font-medium text-gray-900">{{ $customer->postal_code }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    <div class="flex items-center gap-3">
                                        <div class="w-8 h-8 bg-orange-100 rounded-lg flex items-center justify-center">
                                            <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3.055 11H5a2 2 0 012 2v1a2 2 0 002 2 2 2 0 012 2v2.945M8 3.935V5.5A2.5 2.5 0 0010.5 8h.5a2 2 0 012 2 2 2 0 104 0 2 2 0 012-2h1.064M15 20.488V18a2 2 0 012-2h3.064M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-xs text-gray-600">کشور</p>
                                            <p class="text-sm font-medium text-gray-900">{{ $customer->country ?? 'ایران' }}</p>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- اطلاعات مالی -->
                        <div class="bg-indigo-50 rounded-xl p-6 border border-indigo-200">
                            <h3 class="text-lg font-semibold text-indigo-800 mb-5 pb-3 border-b border-indigo-200 flex items-center gap-2">
                                <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                اطلاعات مالی
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                                <div class="bg-white p-4 rounded-lg border border-blue-200 text-center">
                                    <div class="text-2xl font-bold text-blue-600">{{ number_format($customer->credit_limit) }}</div>
                                    <div class="text-sm text-gray-600 mt-1">سقف اعتبار</div>
                                </div>

                                <div class="bg-white p-4 rounded-lg border {{ $customer->balance >= 0 ? 'border-green-200' : 'border-red-200' }} text-center">
                                    <div class="text-2xl font-bold {{ $customer->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($customer->balance) }}
                                    </div>
                                    <div class="text-sm text-gray-600 mt-1">مانده حساب</div>
                                </div>

                                <div class="bg-white p-4 rounded-lg border border-purple-200 text-center">
                                    <div class="text-2xl font-bold text-purple-600">{{ number_format($customer->points) }}</div>
                                    <div class="text-sm text-gray-600 mt-1">امتیاز وفاداری</div>
                                </div>
                            </div>
                        </div>

                        <!-- اطلاعات شرکت (فقط حقوقی) -->
                        @if($customer->type === 'حقوقی')
                            <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
                                <h3 class="text-lg font-semibold text-purple-800 mb-5 pb-3 border-b border-purple-200 flex items-center gap-2">
                                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                                    </svg>
                                    اطلاعات شرکت
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                    @if($customer->economic_code)
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-purple-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">کد اقتصادی</p>
                                                <p class="font-medium text-gray-900">{{ $customer->economic_code }}</p>
                                            </div>
                                        </div>
                                    @endif

                                    @if($customer->registration_number)
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                                </svg>
                                            </div>
                                            <div>
                                                <p class="text-sm text-gray-600">شماره ثبت</p>
                                                <p class="font-medium text-gray-900">{{ $customer->registration_number }}</p>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        @endif

                        <!-- اطلاعات زمانی -->
                        <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                            <h3 class="text-lg font-semibold text-gray-800 mb-5 pb-3 border-b border-gray-200 flex items-center gap-2">
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                اطلاعات زمانی
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-green-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">تاریخ ایجاد</p>
                                        <p class="font-medium text-gray-900">@jalaliDateTime($customer->created_at)</p>
                                    </div>
                                </div>
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm text-gray-600">آخرین ویرایش</p>
                                        <p class="font-medium text-gray-900">@jalaliDateTime($customer->updated_at)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- توضیحات -->
                        @if($customer->notes)
                            <div class="bg-yellow-50 rounded-xl p-6 border border-yellow-200">
                                <h3 class="text-lg font-semibold text-yellow-800 mb-4 pb-3 border-b border-yellow-200 flex items-center gap-2">
                                    <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 8h10M7 12h4m1 8l-4-4H5a2 2 0 01-2-2V6a2 2 0 012-2h14a2 2 0 012 2v8a2 2 0 01-2 2h-3l-4 4z"/>
                                    </svg>
                                    توضیحات
                                </h3>
                                <div class="bg-white p-4 rounded-lg border border-yellow-100">
                                    <p class="text-gray-700 whitespace-pre-line leading-relaxed">{{ $customer->notes }}</p>
                                </div>
                            </div>
                        @endif

                        <!-- آخرین سفارشات -->
                        @if($customer->orders->count() > 0)
                            <div class="bg-white rounded-xl p-6 border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-3 border-b border-gray-200 flex items-center gap-2">
                                    <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    آخرین سفارشات
                                </h3>
                                <div class="overflow-x-auto rounded-lg border border-gray-200">
                                    <table class="w-full table-auto">
                                        <thead class="bg-gray-100">
                                        <tr>
                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">شماره سفارش</th>
                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">تاریخ</th>
                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">مبلغ</th>
                                            <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700">وضعیت</th>
                                        </tr>
                                        </thead>
                                        <tbody class="divide-y divide-gray-200">
                                        @foreach($customer->orders->take(5) as $order)
                                            <tr class="hover:bg-gray-50 transition-all">
                                                <td class="px-4 py-3">
                                                    <a href="{{ route('orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-800 font-medium flex items-center gap-1">
                                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 6H6a2 2 0 00-2 2v10a2 2 0 002 2h10a2 2 0 002-2v-4M14 4h6m0 0v6m0-6L10 14"/>
                                                        </svg>
                                                        #{{ $order->id }}
                                                    </a>
                                                </td>
                                                <td class="px-4 py-3 text-sm text-gray-600">@jalali($order->created_at)</td>
                                                <td class="px-4 py-3 text-sm font-medium text-gray-800">{{ number_format($order->total_price) }}</td>
                                                <td class="px-4 py-3">
                                                    <span class="bg-green-100 text-green-800 text-xs px-3 py-1.5 rounded-full font-medium flex items-center gap-1 w-fit">
                                                        <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                                        </svg>
                                                        تکمیل شده
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                                @if($customer->orders->count() > 5)
                                    <div class="mt-4 text-center">
                                        <a href="{{ route('orders.index', ['customer' => $customer->id]) }}" class="text-blue-600 hover:text-blue-800 text-sm flex items-center justify-center gap-1">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 5l7 7m0 0l-7 7m7-7H3"/>
                                            </svg>
                                            نمایش همه سفارشات ({{ $customer->orders->count() }})
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>

                    <!-- سایدبار عملیات و آمار -->
                    <div class="space-y-6">
                        <!-- عملیات -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 p-5 rounded-xl shadow-md border border-blue-200">
                            <h3 class="font-semibold text-blue-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                </svg>
                                عملیات
                            </h3>
                            <div class="space-y-3">
                                <a href="{{ route('customers.edit', $customer->id) }}"
                                   class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                    </svg>
                                    ویرایش مشتری
                                </a>
                                <form action="{{ route('customers.destroy', $customer->id) }}" method="POST" class="inline-block w-full">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full bg-red-500 hover:bg-red-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                                            onclick="return confirm('آیا از حذف این مشتری اطمینان دارید؟')">
                                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                        </svg>
                                        حذف مشتری
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- آمار سفارشات -->
                        <div class="bg-gradient-to-br from-green-50 to-green-100 p-5 rounded-xl shadow-md border border-green-200">
                            <h3 class="font-semibold text-green-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                آمار سفارشات
                            </h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-green-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                        </svg>
                                        <span class="text-sm text-gray-600">تعداد سفارشات</span>
                                    </div>
                                    <span class="font-bold text-gray-800">{{ $customer->total_orders }}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-blue-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                        </svg>
                                        <span class="text-sm text-gray-600">مجموع خرید</span>
                                    </div>
                                    <span class="font-bold text-blue-600">{{ number_format($customer->total_spent) }}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-purple-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"/>
                                        </svg>
                                        <span class="text-sm text-gray-600">میانگین سفارش</span>
                                    </div>
                                    <span class="font-bold text-purple-600">{{ number_format($customer->average_order_value) }}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-orange-200">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-4 h-4 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11.049 2.927c.3-.921 1.603-.921 1.902 0l1.519 4.674a1 1 0 00.95.69h4.915c.969 0 1.371 1.24.588 1.81l-3.976 2.888a1 1 0 00-.363 1.118l1.518 4.674c.3.922-.755 1.688-1.538 1.118l-3.976-2.888a1 1 0 00-1.176 0l-3.976 2.888c-.783.57-1.838-.197-1.538-1.118l1.518-4.674a1 1 0 00-.363-1.118l-3.976-2.888c-.784-.57-.38-1.81.588-1.81h4.914a1 1 0 00.951-.69l1.519-4.674z"/>
                                        </svg>
                                        <span class="text-sm text-gray-600">امتیاز وفاداری</span>
                                    </div>
                                    <span class="font-bold text-orange-600">{{ number_format($customer->points) }}</span>
                                </div>
                            </div>
                        </div>

                        <!-- وضعیت مالی -->
                        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 p-5 rounded-xl shadow-md border border-indigo-200">
                            <h3 class="font-semibold text-indigo-800 mb-4 flex items-center gap-2">
                                <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                                </svg>
                                وضعیت مالی
                            </h3>
                            <div class="space-y-4">
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border border-indigo-200">
                                    <span class="text-sm text-gray-600">سقف اعتبار</span>
                                    <span class="font-bold text-gray-800">{{ number_format($customer->credit_limit) }}</span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border {{ $customer->balance >= 0 ? 'border-green-200' : 'border-red-200' }}">
                                    <span class="text-sm text-gray-600">مانده حساب</span>
                                    <span class="font-bold {{ $customer->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($customer->balance) }}
                                    </span>
                                </div>
                                <div class="flex items-center justify-between p-3 bg-white rounded-lg border {{ ($customer->credit_limit - $customer->balance) > 0 ? 'border-green-200' : 'border-red-200' }}">
                                    <span class="text-sm text-gray-600">اعتبار باقیمانده</span>
                                    <span class="font-bold {{ ($customer->credit_limit - $customer->balance) > 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($customer->credit_limit - $customer->balance) }}
                                    </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@extends('layouts.sidebar')

@section('title', 'ویرایش مشتری: ' . $customer->name)
@section('page-title', 'ویرایش مشتری: ' . $customer->name)

@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- هدر -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ویرایش مشتری: {{ $customer->name }}</h1>
                <p class="text-gray-600 mt-1">اطلاعات مشتری را ویرایش کنید</p>
            </div>

            <a href="{{ route('customers.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                بازگشت به لیست
            </a>
        </div>

        <!-- کارت اطلاعات مشتری -->
        <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl shadow-lg p-6">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 items-center">
                <div class="lg:col-span-2">
                    <div class="flex items-center gap-4">
                        <div class="w-16 h-16 bg-blue-500 rounded-xl flex items-center justify-center shadow-lg">
                            <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-blue-800">{{ $customer->name }}</h3>
                            @if($customer->company_name)
                                <p class="text-blue-700 mt-1">{{ $customer->company_name }}</p>
                            @endif
                            <div class="flex items-center gap-4 mt-2 text-sm text-blue-600">
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                                    </svg>
                                    {{ $customer->total_orders ?? 0 }} سفارش
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                    {{ number_format($customer->total_spent ?? 0) }} تومان
                                </span>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap gap-2 justify-start lg:justify-end">
                    <span class="bg-green-100 text-green-800 px-4 py-1.5 rounded-full text-sm font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ $customer->is_active ? 'فعال' : 'غیرفعال' }}
                    </span>
                    <span class="bg-purple-100 text-purple-800 px-4 py-1.5 rounded-full text-sm font-medium flex items-center gap-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                        </svg>
                        {{ $customer->type }}
                    </span>
                </div>
            </div>
        </div>

        <!-- فرم ویرایش مشتری -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form action="{{ route('customers.update', $customer->id) }}" method="POST" id="customer-form">
                @csrf
                @method('PUT')

                <div class="space-y-6">
                    <!-- اطلاعات اصلی -->
                    <div class="border-b border-gray-200 pb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-blue-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                            اطلاعات اصلی
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- نام مشتری -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    نام مشتری <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $customer->name) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                       placeholder="نام و نام خانوادگی"
                                       required>
                                @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- نوع مشتری -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    نوع مشتری <span class="text-red-500">*</span>
                                </label>
                                <select name="type"
                                        id="type"
                                        class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('type') border-red-500 @enderror"
                                        required>
                                    <option value="حقیقی" {{ old('type', $customer->type) == 'حقیقی' ? 'selected' : '' }}>حقیقی</option>
                                    <option value="حقوقی" {{ old('type', $customer->type) == 'حقوقی' ? 'selected' : '' }}>حقوقی</option>
                                </select>
                                @error('type')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات تماس -->
                    <div class="border-b border-gray-200 pb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            اطلاعات تماس
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <!-- ایمیل -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">ایمیل</label>
                                <input type="email"
                                       id="email"
                                       name="email"
                                       value="{{ old('email', $customer->email) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                                       placeholder="example@domain.com">
                                @error('email')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- تلفن ثابت -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">تلفن ثابت</label>
                                <input type="text"
                                       id="phone"
                                       name="phone"
                                       value="{{ old('phone', $customer->phone) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                                       placeholder="02112345678">
                                @error('phone')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- موبایل -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">موبایل</label>
                                <input type="text"
                                       id="mobile"
                                       name="mobile"
                                       value="{{ old('mobile', $customer->mobile) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('mobile') border-red-500 @enderror"
                                       placeholder="09123456789">
                                @error('mobile')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- کد ملی -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">کد ملی</label>
                                <input type="text"
                                       id="national_code"
                                       name="national_code"
                                       value="{{ old('national_code', $customer->national_code) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('national_code') border-red-500 @enderror"
                                       placeholder="0012345678">
                                @error('national_code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات شرکت (فقط برای حقوقی) -->
                    <div id="company-info-section" class="border-b border-gray-200 pb-6 {{ $customer->type === 'حقوقی' || old('type') === 'حقوقی' ? '' : 'hidden' }}">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-purple-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            اطلاعات شرکت
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- نام شرکت -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">نام شرکت</label>
                                <input type="text"
                                       id="company_name"
                                       name="company_name"
                                       value="{{ old('company_name', $customer->company_name) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('company_name') border-red-500 @enderror"
                                       placeholder="نام شرکت یا سازمان">
                                @error('company_name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- کد اقتصادی -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">کد اقتصادی</label>
                                <input type="text"
                                       id="economic_code"
                                       name="economic_code"
                                       value="{{ old('economic_code', $customer->economic_code) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('economic_code') border-red-500 @enderror"
                                       placeholder="12345678901">
                                @error('economic_code')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- شماره ثبت -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">شماره ثبت</label>
                                <input type="text"
                                       id="registration_number"
                                       name="registration_number"
                                       value="{{ old('registration_number', $customer->registration_number) }}"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('registration_number') border-red-500 @enderror"
                                       placeholder="12345">
                                @error('registration_number')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- آدرس -->
                    <div class="border-b border-gray-200 pb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-orange-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            آدرس
                        </h2>

                        <div class="space-y-4">
                            <!-- آدرس کامل -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">آدرس کامل</label>
                                <textarea name="address"
                                          id="address"
                                          rows="3"
                                          class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none @error('address') border-red-500 @enderror"
                                          placeholder="آدرس کامل پستی">{{ old('address', $customer->address) }}</textarea>
                                @error('address')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                <!-- شهر -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">شهر</label>
                                    <select name="city"
                                            id="city"
                                            class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('city') border-red-500 @enderror">
                                        <option value="">انتخاب شهر</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city }}" {{ old('city', $customer->city) == $city ? 'selected' : '' }}>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                    @error('city')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>

                                <!-- کد پستی -->
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 mb-2">کد پستی</label>
                                    <input type="text"
                                           id="postal_code"
                                           name="postal_code"
                                           value="{{ old('postal_code', $customer->postal_code) }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('postal_code') border-red-500 @enderror"
                                           placeholder="1234567890">
                                    @error('postal_code')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات مالی و شخصی -->
                    <div class="border-b border-gray-200 pb-6">
                        <h2 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                            <svg class="w-5 h-5 text-indigo-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            اطلاعات مالی و شخصی
                        </h2>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <!-- سقف اعتبار -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">سقف اعتبار (تومان)</label>
                                <div class="relative">
                                    <input type="text"
                                           id="credit_limit_input"
                                           name="credit_limit_input"
                                           value="{{ old('credit_limit', $customer->credit_limit) ? number_format(old('credit_limit', $customer->credit_limit)) : '0' }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-left @error('credit_limit') border-red-500 @enderror"
                                           placeholder="0"
                                           autocomplete="off">
                                </div>
                                <input type="hidden" id="credit_limit" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit) }}">
                                <div id="credit_limit_words" class="mt-1 text-xs text-gray-500 font-medium">
                                    {{ numberToWords(old('credit_limit', $customer->credit_limit)) }} تومان
                                </div>
                                @error('credit_limit')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- مانده حساب -->
                            <div class="hidden">
                                <label class="block text-sm font-medium text-gray-700 mb-2">مانده حساب (تومان)</label>
                                <div class="relative">
                                    <input type="text"
                                           id="balance_input"
                                           name="balance_input"
                                           value="{{ old('balance', $customer->balance) ? number_format(old('balance', $customer->balance)) : '0' }}"
                                           class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-left @error('balance') border-red-500 @enderror"
                                           placeholder="0"
                                           autocomplete="off">

                                </div>
                                <input type="hidden" id="balance" name="balance" value="{{ old('balance', $customer->balance) }}">
                                <div id="balance_words" class="mt-1 text-xs text-gray-500 font-medium">
                                    {{ numberToWords(old('balance', $customer->balance)) }} تومان
                                </div>
                                @error('balance')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- امتیاز وفاداری -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">امتیاز وفاداری</label>
                                <input type="number"
                                       id="points"
                                       name="points"
                                       value="{{ old('points', $customer->points) }}"
                                       min="0"
                                       class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('points') border-red-500 @enderror"
                                       placeholder="0">
                                @error('points')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- تاریخ تولد -->
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">تاریخ تولد (شمسی)</label>
                                <div class="relative">
                                    <input type="text"
                                           id="birth_date"
                                           name="birth_date"
                                           value="{{ old('birth_date', $customer->birth_date) }}"
                                           class="w-full px-4 py-3 pr-10 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent  @error('birth_date') border-red-500 @enderror"
                                           placeholder="1402/01/01"
                                           readonly>
                                    <div class="absolute left-3 top-1/2 -translate-y-1/2">
                                        <svg class="w-5 h-5 text-gray-400 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24" onclick="document.getElementById('birth_date').focus()">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('birth_date')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- توضیحات و وضعیت -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- توضیحات -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                            <textarea name="notes"
                                      id="notes"
                                      rows="4"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none @error('notes') border-red-500 @enderror"
                                      placeholder="توضیحات اضافی درباره مشتری">{{ old('notes', $customer->notes) }}</textarea>
                            @error('notes')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>

                        <!-- وضعیت فعال -->
                        <div class="flex items-start space-x-3 space-x-reverse">
                            <div class="flex items-center h-5 mt-1">
                                <input type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $customer->is_active) ? 'checked' : '' }}
                                       class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                            </div>
                            <div>
                                <label for="is_active" class="block text-sm font-medium text-gray-700 cursor-pointer">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                        </svg>
                                        <span>مشتری فعال است</span>
                                    </div>
                                    <p class="text-gray-500 text-xs mt-1">مشتریان فعال می‌توانند سفارش ثبت کنند</p>
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- دکمه‌های ارسال -->
                    <div class="flex gap-3 pt-6 border-t border-gray-200">
                        <button type="submit"
                                class="flex-1 bg-blue-500 hover:bg-blue-600 text-white px-6 py-3 rounded-lg transition-all font-medium shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                            </svg>
                            بروزرسانی مشتری
                        </button>

                        <a href="{{ route('customers.index') }}"
                           class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-all font-medium">
                            انصراف
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            // ==========================================
            // انتخابگر تاریخ شمسی — نسخه نهایی ۱۰۰٪ بدون باگ
            // ==========================================
            $(function () {

                const $birthInput = $('#birth_date');
                const initialVal = $birthInput.val(); // مثلا 1404/08/30

                // جلوگیری از initialize خودکار قبلی
                try { $birthInput.persianDatepicker('destroy'); } catch (e) {}

                // initialize بدون مقدار اولیه
                $birthInput.persianDatepicker({
                    format: 'YYYY/MM/DD',         // فقط تاریخ
                    initialValue: false,
                    initialValueType: 'persian',  // جلوگیری از نمایش ساعت
                    autoClose: true,
                    observer: true,
                    calendar: {
                        persian: {
                            locale: 'fa',
                            showHint: true
                        }
                    },
                    navigator: {
                        enabled: true,
                        scroll: { enabled: true }
                    },
                    toolbox: {
                        enabled: true,
                        todayButton: { enabled: true, text: { fa: 'امروز' } },
                        submitButton: { enabled: true, text: { fa: 'تایید' } }
                    },
                    timePicker: {
                        enabled: false          // ساعت کامل غیرفعال
                    }
                });

                // ست کردن دستی مقدار — جلوگیری از سال اشتباه
                if (initialVal && initialVal.length === 10) {
                    try {
                        const ts = new persianDate().parse(initialVal).valueOf();
                        $birthInput.persianDatepicker('setDate', ts);
                    } catch (e) {
                        console.warn('Date parse error:', e);
                    }
                }
            });

            document.addEventListener('DOMContentLoaded', function() {
                const typeSelect = document.getElementById('type');
                const companySection = document.getElementById('company-info-section');
                const creditLimitInput = document.getElementById('credit_limit_input');
                const creditLimitHidden = document.getElementById('credit_limit');
                const creditLimitWords = document.getElementById('credit_limit_words');
                const balanceInput = document.getElementById('balance_input');
                const balanceHidden = document.getElementById('balance');
                const balanceWords = document.getElementById('balance_words');
                const form = document.getElementById('customer-form');

                // ==========================================
                // نمایش/مخفی کردن بخش اطلاعات شرکت
                // ==========================================
                typeSelect.addEventListener('change', function() {
                    companySection.classList.toggle('hidden', this.value !== 'حقوقی');
                });




                // ==========================================
                // تابع فرمت مبلغ
                // ==========================================
                function formatAmount(input) {
                    let value = input.value.replace(/[^\d]/g, '');

                    if (value) {
                        const num = parseInt(value);
                        input.value = num.toLocaleString('en-US');
                        return num;
                    } else {
                        input.value = '';
                        return 0;
                    }
                }

                // ==========================================
                // تابع تبدیل عدد به حروف
                // ==========================================
                function numberToWords(num) {
                    if (num === 0) return 'صفر';

                    const units = ['', 'هزار', 'میلیون', 'میلیارد'];
                    const ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
                    const tens = ['', 'ده', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
                    const teens = ['ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
                    const hundreds = ['', 'صد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];

                    let result = '';
                    let unitIndex = 0;
                    let n = num;

                    while (n > 0) {
                        const chunk = n % 1000;
                        if (chunk !== 0) {
                            let chunkWords = '';
                            const hundred = Math.floor(chunk / 100);
                            const ten = Math.floor((chunk % 100) / 10);
                            const one = chunk % 10;

                            if (hundred > 0) {
                                chunkWords += hundreds[hundred];
                            }

                            if (ten > 0) {
                                if (chunkWords !== '') chunkWords += ' و ';
                                if (ten === 1 && one > 0) {
                                    chunkWords += teens[one];
                                } else {
                                    chunkWords += tens[ten];
                                    if (one > 0) {
                                        chunkWords += ' و ' + ones[one];
                                    }
                                }
                            } else if (one > 0) {
                                if (chunkWords !== '') chunkWords += ' و ';
                                chunkWords += ones[one];
                            }

                            if (units[unitIndex] !== '') {
                                chunkWords += ' ' + units[unitIndex];
                            }

                            if (result !== '') {
                                result = chunkWords + ' و ' + result;
                            } else {
                                result = chunkWords;
                            }
                        }

                        n = Math.floor(n / 1000);
                        unitIndex++;
                    }

                    return result.trim();
                }

                // ==========================================
                // مدیریت فیلد سقف اعتبار
                // ==========================================
                creditLimitInput.addEventListener('input', function() {
                    const num = formatAmount(this);
                    creditLimitHidden.value = num;
                    creditLimitWords.textContent = numberToWords(num) + ' تومان';
                });

                creditLimitInput.addEventListener('blur', function() {
                    if (!this.value) {
                        this.value = '0';
                        creditLimitHidden.value = 0;
                        creditLimitWords.textContent = 'صفر تومان';
                    }
                });

                // ==========================================
                // مدیریت فیلد مانده حساب
                // ==========================================
                balanceInput.addEventListener('input', function() {
                    const num = formatAmount(this);
                    balanceHidden.value = num;
                    balanceWords.textContent = numberToWords(num) + ' تومان';
                });

                balanceInput.addEventListener('blur', function() {
                    if (!this.value) {
                        this.value = '0';
                        balanceHidden.value = 0;
                        balanceWords.textContent = 'صفر تومان';
                    }
                });

                // ==========================================
                // اعتبارسنجی فرم
                // ==========================================
                form.addEventListener('submit', function(e) {
                    const name = document.getElementById('name').value.trim();

                    if (!name) {
                        e.preventDefault();
                        alert('لطفا نام مشتری را وارد کنید');
                        document.getElementById('name').focus();
                        return false;
                    }

                    // تبدیل مقادیر فرمت شده به اعداد خالص
                    const creditLimitValue = creditLimitInput.value.replace(/[^\d]/g, '');
                    const balanceValue = balanceInput.value.replace(/[^\d]/g, '');

                    creditLimitHidden.value = creditLimitValue || 0;
                    balanceHidden.value = balanceValue || 0;
                });

                // اعمال اولیه
                if (typeSelect.value === 'حقوقی') {
                    companySection.classList.remove('hidden');
                }

                // مقداردهی اولیه به فیلدهای عددی
                if (creditLimitInput.value === '0') {
                    creditLimitWords.textContent = 'صفر تومان';
                }
                if (balanceInput.value === '0') {
                    balanceWords.textContent = 'صفر تومان';
                }
            });
        </script>
    @endpush
@endsection

@php
    function numberToWords($num) {
        if (!$num && $num !== 0) return '';
        $n = floatval($num);
        if ($n === 0) return 'صفر';

        $units = ['', 'هزار', 'میلیون', 'میلیارد'];
        $ones = ['', 'یک', 'دو', 'سه', 'چهار', 'پنج', 'شش', 'هفت', 'هشت', 'نه'];
        $tens = ['', 'ده', 'بیست', 'سی', 'چهل', 'پنجاه', 'شصت', 'هفتاد', 'هشتاد', 'نود'];
        $teens = ['ده', 'یازده', 'دوازده', 'سیزده', 'چهارده', 'پانزده', 'شانزده', 'هفده', 'هجده', 'نوزده'];
        $hundreds = ['', 'صد', 'دویست', 'سیصد', 'چهارصد', 'پانصد', 'ششصد', 'هفتصد', 'هشتصد', 'نهصد'];

        $result = '';
        $unitIndex = 0;

        $intPart = floor($n);

        while ($intPart > 0) {
            $chunk = $intPart % 1000;
            if ($chunk !== 0) {
                $chunkWords = '';
                $hundred = floor($chunk / 100);
                $ten = floor(($chunk % 100) / 10);
                $one = $chunk % 10;

                if ($hundred > 0) {
                    $chunkWords .= $hundreds[$hundred];
                }

                if ($ten > 0) {
                    if ($chunkWords !== '') $chunkWords .= ' و ';
                    if ($ten === 1 && $one > 0) {
                        $chunkWords .= $teens[$one];
                    } else {
                        $chunkWords .= $tens[$ten];
                        if ($one > 0) {
                            $chunkWords .= ' و ' . $ones[$one];
                        }
                    }
                } else if ($one > 0) {
                    if ($chunkWords !== '') $chunkWords .= ' و ';
                    $chunkWords .= $ones[$one];
                }

                if ($units[$unitIndex] !== '') {
                    $chunkWords .= ' ' . $units[$unitIndex];
                }

                if ($result !== '') {
                    $result = $chunkWords . ' و ' . $result;
                } else {
                    $result = $chunkWords;
                }
            }

            $intPart = floor($intPart / 1000);
            $unitIndex++;
        }

        return trim($result) . ' تومان';
    }
@endphp

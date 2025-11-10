@extends('layouts.sidebar')
@section('title', 'ویرایش مشتری: ' . $customer->name)
@section('page-title', 'ویرایش مشتری: ' . $customer->name)
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ویرایش مشتری: {{ $customer->name }}</h2>
                <p class="text-gray-600 mt-1">اطلاعات مشتری را ویرایش کنید</p>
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
                                    {{ $customer->total_orders }} سفارش
                                </span>
                                <span class="flex items-center gap-1">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"/>
                                    </svg>
                                    {{ number_format($customer->total_spent) }} تومان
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
                        {{ $customer->status_text }}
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
            <form action="{{ route('customers.update', $customer->id) }}" method="POST" class="space-y-8">
                @csrf
                @method('PUT')

                <!-- اطلاعات اصلی -->
                <div class="grid grid-cols-1 gap-6">
                    <div class="bg-blue-50 rounded-xl p-6 border border-blue-200">
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4 items-center mb-5 pb-3 border-b border-blue-200">
                            <h3 class="text-lg font-semibold text-blue-800 flex items-center gap-2 md:col-span-2">
                                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                                </svg>
                                اطلاعات اصلی
                            </h3>
                            <div class="text-sm text-blue-600 text-left md:text-right">
                                <span class="text-red-500">*</span> فیلدهای اجباری
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="name" class="block text-sm font-medium text-gray-700">
                                    نام مشتری <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="name" name="name"
                                       value="{{ old('name', $customer->name) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('name') border-red-500 @enderror"
                                       placeholder="نام و نام خانوادگی"
                                       required>
                                @error('name')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="type" class="block text-sm font-medium text-gray-700">
                                    نوع مشتری <span class="text-red-500">*</span>
                                </label>
                                <select name="type" id="type"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('type') border-red-500 @enderror"
                                        required>
                                    <option value="حقیقی" {{ old('type', $customer->type) == 'حقیقی' ? 'selected' : '' }}>حقیقی</option>
                                    <option value="حقوقی" {{ old('type', $customer->type) == 'حقوقی' ? 'selected' : '' }}>حقوقی</option>
                                </select>
                                @error('type')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- اطلاعات تماس -->
                <div class="grid grid-cols-1 gap-6">
                    <div class="bg-green-50 rounded-xl p-6 border border-green-200">
                        <h3 class="text-lg font-semibold text-green-800 mb-5 pb-3 border-b border-green-200 flex items-center gap-2">
                            <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                            اطلاعات تماس
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="email" class="block text-sm font-medium text-gray-700">ایمیل</label>
                                <input type="email" id="email" name="email" value="{{ old('email', $customer->email) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('email') border-red-500 @enderror"
                                       placeholder="example@domain.com">
                                @error('email')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="phone" class="block text-sm font-medium text-gray-700">تلفن ثابت</label>
                                <input type="text" id="phone" name="phone" value="{{ old('phone', $customer->phone) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('phone') border-red-500 @enderror"
                                       placeholder="02112345678">
                                @error('phone')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="mobile" class="block text-sm font-medium text-gray-700">موبایل</label>
                                <input type="text" id="mobile" name="mobile" value="{{ old('mobile', $customer->mobile) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('mobile') border-red-500 @enderror"
                                       placeholder="09123456789">
                                @error('mobile')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="national_code" class="block text-sm font-medium text-gray-700">کد ملی</label>
                                <input type="text" id="national_code" name="national_code" value="{{ old('national_code', $customer->national_code) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('national_code') border-red-500 @enderror"
                                       placeholder="0012345678">
                                @error('national_code')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- اطلاعات شرکت (فقط برای حقوقی) -->
                <div id="company-info-section" class="grid grid-cols-1 gap-6 {{ $customer->type === 'حقوقی' || old('type') === 'حقوقی' ? '' : 'hidden' }}">
                    <div class="bg-purple-50 rounded-xl p-6 border border-purple-200">
                        <h3 class="text-lg font-semibold text-purple-800 mb-5 pb-3 border-b border-purple-200 flex items-center gap-2">
                            <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                            اطلاعات شرکت
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="company_name" class="block text-sm font-medium text-gray-700">نام شرکت</label>
                                <input type="text" id="company_name" name="company_name" value="{{ old('company_name', $customer->company_name) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('company_name') border-red-500 @enderror"
                                       placeholder="نام شرکت یا سازمان">
                                @error('company_name')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="economic_code" class="block text-sm font-medium text-gray-700">کد اقتصادی</label>
                                <input type="text" id="economic_code" name="economic_code" value="{{ old('economic_code', $customer->economic_code) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('economic_code') border-red-500 @enderror"
                                       placeholder="12345678901">
                                @error('economic_code')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="registration_number" class="block text-sm font-medium text-gray-700">شماره ثبت</label>
                                <input type="text" id="registration_number" name="registration_number" value="{{ old('registration_number', $customer->registration_number) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('registration_number') border-red-500 @enderror"
                                       placeholder="12345">
                                @error('registration_number')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- آدرس -->
                <div class="grid grid-cols-1 gap-6">
                    <div class="bg-orange-50 rounded-xl p-6 border border-orange-200">
                        <h3 class="text-lg font-semibold text-orange-800 mb-5 pb-3 border-b border-orange-200 flex items-center gap-2">
                            <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                            آدرس
                        </h3>

                        <div class="grid grid-cols-1 gap-6">
                            <div class="space-y-2">
                                <label for="address" class="block text-sm font-medium text-gray-700">آدرس کامل</label>
                                <textarea name="address" id="address" rows="3"
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('address') border-red-500 @enderror"
                                          placeholder="آدرس کامل پستی">{{ old('address', $customer->address) }}</textarea>
                                @error('address')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                                <div class="space-y-2">
                                    <label for="city" class="block text-sm font-medium text-gray-700">شهر</label>
                                    <select name="city" id="city"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('city') border-red-500 @enderror">
                                        <option value="">انتخاب شهر</option>
                                        @foreach($cities as $city)
                                            <option value="{{ $city }}" {{ old('city', $customer->city) == $city ? 'selected' : '' }}>{{ $city }}</option>
                                        @endforeach
                                    </select>
                                    @error('city')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="space-y-2">
                                    <label for="postal_code" class="block text-sm font-medium text-gray-700">کد پستی</label>
                                    <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $customer->postal_code) }}"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('postal_code') border-red-500 @enderror"
                                           placeholder="1234567890">
                                    @error('postal_code')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- اطلاعات مالی و تاریخ تولد -->
                <div class="grid grid-cols-1 gap-6">
                    <div class="bg-indigo-50 rounded-xl p-6 border border-indigo-200">
                        <h3 class="text-lg font-semibold text-indigo-800 mb-5 pb-3 border-b border-indigo-200 flex items-center gap-2">
                            <svg class="w-6 h-6 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                            اطلاعات مالی و شخصی
                        </h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="space-y-2">
                                <label for="credit_limit" class="block text-sm font-medium text-gray-700">سقف اعتبار (تومان)</label>
                                <input type="number" step="0.01" id="credit_limit" name="credit_limit" value="{{ old('credit_limit', $customer->credit_limit) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('credit_limit') border-red-500 @enderror"
                                       placeholder="0">
                                @error('credit_limit')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="balance" class="block text-sm font-medium text-gray-700">مانده حساب (تومان)</label>
                                <input type="number" step="0.01" id="balance" name="balance" value="{{ old('balance', $customer->balance) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('balance') border-red-500 @enderror"
                                       placeholder="0">
                                @error('balance')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="points" class="block text-sm font-medium text-gray-700">امتیاز وفاداری</label>
                                <input type="number" id="points" name="points" value="{{ old('points', $customer->points) }}" min="0"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('points') border-red-500 @enderror"
                                       placeholder="0">
                                @error('points')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="space-y-2">
                                <label for="birth_date" class="block text-sm font-medium text-gray-700">تاریخ تولد (شمسی)</label>
                                <div class="relative">
                                    <input type="text"
                                           id="birth_date"
                                           name="birth_date"
                                           value="{{ old('birth_date', $customer->birth_date) }}"
                                           class="w-full px-4 py-2.5 pr-10 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent persian-datepicker @error('birth_date') border-red-500 @enderror"
                                           placeholder="1402/01/01"
                                           readonly>
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                        <svg class="w-5 h-5 text-gray-400 cursor-pointer" fill="none" stroke="currentColor" viewBox="0 0 24 24" onclick="document.getElementById('birth_date').focus()">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                        </svg>
                                    </div>
                                </div>
                                @error('birth_date')
                                <p class="text-red-500 text-xs">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <!-- توضیحات و وضعیت -->
                <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                    <div class="bg-gray-50 rounded-xl p-6 border border-gray-200">
                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                        <textarea name="notes" id="notes" rows="4"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('notes') border-red-500 @enderror"
                                  placeholder="توضیحات اضافی درباره مشتری">{{ old('notes', $customer->notes) }}</textarea>
                        @error('notes')
                        <p class="text-red-500 text-xs">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="bg-white rounded-xl p-6 border border-gray-200 flex items-start">
                        <div class="flex items-center h-5">
                            <input type="checkbox"
                                   id="is_active"
                                   name="is_active"
                                   value="1"
                                   {{ old('is_active', $customer->is_active) ? 'checked' : '' }}
                                   class="w-4 h-4 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 focus:ring-2">
                        </div>
                        <label for="is_active" class="mr-3 text-sm font-medium text-gray-700 cursor-pointer">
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

                <!-- دکمه‌ها -->
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4 pt-6 border-t border-gray-200">
                    <div class="flex justify-start">
                        <a href="{{ route('customers.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-medium px-8 py-3 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                            </svg>
                            انصراف
                        </a>
                    </div>
                    <div class="flex justify-end">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-medium px-8 py-3 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                            </svg>
                            بروزرسانی مشتری
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- اسکریپت انتخابگر تاریخ شمسی -->
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // نمایش/مخفی کردن بخش اطلاعات شرکت
            const typeSelect = document.getElementById('type');
            const companySection = document.getElementById('company-info-section');

            function toggleCompanyInfo() {
                companySection.classList.toggle('hidden', typeSelect.value !== 'حقوقی');
            }

            typeSelect.addEventListener('change', toggleCompanyInfo);
            toggleCompanyInfo();

            // انتخابگر تاریخ شمسی
            $('#birth_date').persianDatepicker({
                format: 'YYYY/MM/DD',
                initialValue: false,
                autoClose: true,
                calendar: {
                    persian: {
                        locale: 'fa',
                        showHint: true
                    }
                },
                navigator: {
                    enabled: true,
                    scroll: {
                        enabled: true
                    }
                },
                toolbox: {
                    enabled: true,
                    calendarSwitch: {
                        enabled: false
                    },
                    todayButton: {
                        enabled: true,
                        text: {
                            fa: 'امروز'
                        }
                    },
                    submitButton: {
                        enabled: true,
                        text: {
                            fa: 'تایید'
                        }
                    }
                },
                timePicker: {
                    enabled: false
                },
                observer: true
            });
        });

        // اعتبارسنجی فرم
        document.querySelector('form').addEventListener('submit', function(e) {
            const name = document.getElementById('name').value.trim();
            if (!name) {
                e.preventDefault();
                alert('لطفا نام مشتری را وارد کنید');
                document.getElementById('name').focus();
                return false;
            }
        });
    </script>

    <style>
        .persian-datepicker-container {
            z-index: 10000 !important;
        }
        .datepicker-day.selected {
            background-color: #3b82f6 !important;
            color: white !important;
        }
    </style>
@endsection

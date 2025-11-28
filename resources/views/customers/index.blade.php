@extends('layouts.sidebar')

@section('title', 'مدیریت مشتریان')
@section('page-title', 'مدیریت مشتریان')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">مدیریت مشتریان</h1>
                <p class="text-gray-600 mt-1">مدیریت و مشاهده اطلاعات مشتریان سیستم</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <!-- Bulk Actions Dropdown -->
                <div class="relative" id="bulk-actions-container">
                    <button id="bulk-actions-btn"
                            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        عملیات گروهی
                    </button>
                </div>

                <button id="filter-toggle" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                    </svg>
                    فیلترها
                </button>

                <!-- Import/Export Buttons -->
                <div class="flex gap-2">
                    <button id="import-modal-btn" class="bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                        </svg>
                        وارد کردن
                    </button>
                    <a href="{{ route('customers.export') }}" class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                        </svg>
                        خروجی
                    </a>
                </div>

                <a href="{{ route('customers.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    مشتری جدید
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Existing stats cards... (همان کد قبلی) -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">کل مشتریان</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $totalCustomers }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>همه مشتریان سیستم</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">مشتریان فعال</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $activeCustomers }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-green-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>مشتریان فعال و قابل استفاده</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">مشتریان حقوقی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $legalCustomers }}</h3>
                    </div>
                    <div class="bg-purple-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-purple-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>شرکت‌ها و سازمان‌ها</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">مجموع مانده</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($totalBalance) }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>جمع کل مانده حساب‌ها</span>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Info Bar -->
        <div id="bulk-actions-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-blue-800 font-medium">
                        <span id="selected-count">0</span> مشتری انتخاب شده است
                    </span>
                </div>
                <button id="clear-selection" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    لغو انتخاب
                </button>
            </div>
        </div>

        <!-- Filters Section -->
        <div id="filters-section" class="bg-white rounded-xl shadow-lg p-5 hidden">
            <!-- Existing filters form... (همان کد قبلی) -->
            <form action="{{ route('customers.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="نام، ایمیل، تلفن یا شرکت..."
                               value="{{ request('search') }}">
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">نوع مشتری</label>
                        <select name="type"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه انواع</option>
                            <option value="حقیقی" {{ request('type') == 'حقیقی' ? 'selected' : '' }}>حقیقی</option>
                            <option value="حقوقی" {{ request('type') == 'حقوقی' ? 'selected' : '' }}>حقوقی</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت</label>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>فعال</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                            <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>معلق</option>
                            <option value="debtor" {{ request('status') == 'debtor' ? 'selected' : '' }}>بدهکار</option>
                            <option value="over_limit" {{ request('status') == 'over_limit' ? 'selected' : '' }}>بیش از سقف</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('customers.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- Customers Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">لیست مشتریان</h3>
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>انتخاب همه</span>
                    </label>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="customers-table">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="w-12 px-4 py-3 text-center">
                            <input type="checkbox" id="select-all-header" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مشتری</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تماس</th>
                        <th class="px-2 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">سفارشات</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مانده حساب</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($customers as $customer)
                        <tr class="hover:bg-gray-50 transition-colors" data-customer-id="{{ $customer->id }}">
                            <td class="w-12 px-4 py-4 text-center">
                                <input type="checkbox" class="customer-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $customer->id }}">
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $customer->id }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                        </svg>
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $customer->name }}</div>
                                        @if($customer->company_name)
                                            <div class="text-sm text-gray-500">{{ $customer->company_name }}</div>
                                        @endif
                                        <div class="text-xs text-gray-400">
                                            {{ $customer->type }}
                                            @if($customer->city)
                                                - {{ $customer->city }}
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm space-y-1">
                                    @if($customer->mobile)
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 18h.01M8 21h8a2 2 0 002-2V5a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $customer->mobile }}
                                        </div>
                                    @endif
                                    @if($customer->email)
                                        <div class="flex items-center gap-2 text-gray-600">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                                            </svg>
                                            {{ $customer->email }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class=" py-4 whitespace-nowrap">
                                <div class="text-right">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $customer->orders_count }} سفارش
                                </span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex flex-col gap-1">
                                <span class=" text-sm font-medium {{ $customer->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    <span dir="ltr">{{ number_format($customer->balance) }}</span>
                                    <span class="text-xs inline-block pr-1">
                                    تومان
                                    </span>
                                </span>
                                    @if($customer->credit_limit > 0)
                                        <span class="text-xs text-gray-500">
                                        سقف: {{ number_format($customer->credit_limit) }}
                                    </span>
                                    @endif
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium max-w-fit
                                        {{ $customer->credit_status == 'healthy' ? 'bg-green-100 text-green-800' :
                                           ($customer->credit_status == 'in_debt' ? 'bg-orange-100 text-orange-800' :
                                           'bg-red-100 text-red-800') }}">
                                        {{ $customer->credit_status == 'healthy' ? 'سالم' :
                                           ($customer->credit_status == 'in_debt' ? 'بدهکار' : 'بیش از سقف') }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium max-w-fit
                                        {{ $customer->status == 'active' ? 'bg-green-100 text-green-800' :
                                           ($customer->status == 'inactive' ? 'bg-gray-100 text-gray-800' :
                                           'bg-red-100 text-red-800') }}">
                                        {{ $customer->status == 'active' ? 'فعال' :
                                           ($customer->status == 'inactive' ? 'غیرفعال' : 'معلق') }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('customers.show', $customer->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('customers.edit', $customer->id) }}"
                                       class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors"
                                       title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    <form action="{{ route('customers.destroy', $customer->id) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors"
                                                onclick="return confirm('آیا از حذف این مشتری اطمینان دارید؟')"
                                                title="حذف">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ مشتری یافت نشد</p>
                                    <p class="text-sm mb-4">می‌توانید اولین مشتری را ایجاد کنید</p>
                                    <a href="{{ route('customers.create') }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        ایجاد مشتری جدید
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($customers->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    <!-- Existing pagination code... (همان کد قبلی) -->
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            نمایش
                            <span class="font-medium text-gray-800">{{ $customers->firstItem() }}</span>
                            تا
                            <span class="font-medium text-gray-800">{{ $customers->lastItem() }}</span>
                            از
                            <span class="font-medium text-gray-800">{{ $customers->total() }}</span>
                            نتیجه
                        </div>

                        <div class="flex items-center gap-1">
                            <a href="{{ $customers->previousPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ $customers->onFirstPage()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </a>

                            <div class="flex items-center gap-1 mx-2">
                                @php
                                    $current = $customers->currentPage();
                                    $last = $customers->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $customers->url(1) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        1
                                    </a>
                                    @if($start > 2)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                @endif

                                @for($i = $start; $i <= $end; $i++)
                                    <a href="{{ $customers->url($i) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200 min-w-[40px] text-center
                                  {{ $i == $current
                                     ? 'bg-blue-500 border-blue-500 text-white shadow-lg shadow-blue-500/25'
                                     : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500' }}">
                                        {{ $i }}
                                    </a>
                                @endfor

                                @if($end < $last)
                                    @if($end < $last - 1)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                    <a href="{{ $customers->url($last) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        {{ $last }}
                                    </a>
                                @endif
                            </div>

                            <a href="{{ $customers->nextPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ !$customers->hasMorePages()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                بعدی
                                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>

                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <span>نمایش در هر صفحه:</span>
                            <select class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Bulk Actions Modal -->
    <div id="bulk-actions-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">عملیات گروهی</h3>
                <p class="text-sm text-gray-600 mt-1" id="selected-customers-count">بر روی 0 مشتری انتخاب شده</p>
            </div>

            <div class="p-6 space-y-4">
                <div class="space-y-3">
                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="activate" class="text-green-600 focus:ring-green-500">
                        <div>
                            <span class="font-medium text-gray-800">فعال کردن</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت مشتریان به فعال</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="deactivate" class="text-orange-600 focus:ring-orange-500">
                        <div>
                            <span class="font-medium text-gray-800">غیرفعال کردن</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت مشتریان به غیرفعال</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="suspend" class="text-red-600 focus:ring-red-500">
                        <div>
                            <span class="font-medium text-gray-800">معلق کردن</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت مشتریان به معلق</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="add_credit" class="text-blue-600 focus:ring-blue-500">
                        <div>
                            <span class="font-medium text-gray-800">افزایش سقف اعتبار</span>
                            <p class="text-sm text-gray-600">افزایش سقف اعتبار برای مشتریان</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="export" class="text-purple-600 focus:ring-purple-500">
                        <div>
                            <span class="font-medium text-gray-800">خروجی گرفتن</span>
                            <p class="text-sm text-gray-600">دریافت خروجی از مشتریان انتخاب شده</p>
                        </div>
                    </label>
                </div>

                <!-- Additional Options (Conditional) -->
                <div id="credit-amount-section" class="hidden">
                    <label class="block text-sm font-medium text-gray-700 mb-2">مبلغ افزایش سقف اعتبار (تومان)</label>
                    <input type="number" id="credit-amount"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="مبلغ را وارد کنید" min="0">
                </div>
            </div>

            <div class="p-6 border-t border-gray-200 flex gap-3">
                <button type="button" id="cancel-bulk-action"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                    انصراف
                </button>
                <button type="button" id="confirm-bulk-action"
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    اجرای عملیات
                </button>
            </div>
        </div>
    </div>

    <!-- Import Modal -->
    <div id="import-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">وارد کردن مشتریان</h3>
                <p class="text-sm text-gray-600 mt-1">فایل Excel حاوی اطلاعات مشتریان را انتخاب کنید</p>
            </div>

            <div class="p-6">
                <form id="import-form" action="{{ route('customers.import') }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">انتخاب فایل</label>
                            <input type="file" name="file" accept=".xlsx,.xls"
                                   class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                   required>
                            <p class="text-xs text-gray-500 mt-1">فرمت‌های قابل قبول: .xlsx, .xls</p>
                        </div>

                        <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                            <div class="flex items-start gap-3">
                                <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-blue-800">نکات مهم</p>
                                    <ul class="text-xs text-blue-700 mt-1 list-disc list-inside space-y-1">
                                        <li>از فایل نمونه برای قالب‌بندی استفاده کنید</li>
                                        <li>ستون‌های اجباری: نام، نوع مشتری</li>
                                        <li>حداکثر حجم فایل: 5MB</li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>

            <div class="p-6 border-t border-gray-200 flex gap-3">
                <a href="{{ route('customers.sample') }}"
                   class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                    </svg>
                    دریافت نمونه
                </a>
                <button type="button" id="cancel-import"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                    انصراف
                </button>
                <button type="button" id="confirm-import"
                        class="flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all">
                    آپلود و وارد کردن
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Bulk Actions Functionality
            const bulkActionsBtn = document.getElementById('bulk-actions-btn');
            const bulkActionsModal = document.getElementById('bulk-actions-modal');
            const bulkActionsInfo = document.getElementById('bulk-actions-info');
            const selectedCountSpan = document.getElementById('selected-count');
            const selectedCustomersCount = document.getElementById('selected-customers-count');
            const clearSelectionBtn = document.getElementById('clear-selection');
            const selectAllHeader = document.getElementById('select-all-header');
            const selectAll = document.getElementById('select-all');
            const customerCheckboxes = document.querySelectorAll('.customer-checkbox');
            const cancelBulkAction = document.getElementById('cancel-bulk-action');
            const confirmBulkAction = document.getElementById('confirm-bulk-action');
            const bulkActionRadios = document.querySelectorAll('input[name="bulk-action"]');
            const creditAmountSection = document.getElementById('credit-amount-section');
            const creditAmountInput = document.getElementById('credit-amount');

            let selectedCustomers = new Set();

            // Toggle filters section
            const filterToggle = document.getElementById('filter-toggle');
            const filtersSection = document.getElementById('filters-section');
            if (filterToggle && filtersSection) {
                filterToggle.addEventListener('click', function() {
                    filtersSection.classList.toggle('hidden');
                });
            }

            // Import Modal
            const importModalBtn = document.getElementById('import-modal-btn');
            const importModal = document.getElementById('import-modal');
            const cancelImport = document.getElementById('cancel-import');
            const confirmImport = document.getElementById('confirm-import');

            if (importModalBtn && importModal) {
                importModalBtn.addEventListener('click', function() {
                    importModal.classList.remove('hidden');
                });

                cancelImport.addEventListener('click', function() {
                    importModal.classList.add('hidden');
                });

                confirmImport.addEventListener('click', function() {
                    document.getElementById('import-form').submit();
                });
            }

            // Checkbox functionality
            function updateSelection() {
                selectedCustomers.clear();
                customerCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        selectedCustomers.add(checkbox.value);
                    }
                });

                const selectedCount = selectedCustomers.size;
                selectedCountSpan.textContent = selectedCount;
                selectedCustomersCount.textContent = `بر روی ${selectedCount} مشتری انتخاب شده`;

                // Enable/disable bulk actions button
                bulkActionsBtn.disabled = selectedCount === 0;

                // Show/hide bulk actions info
                if (selectedCount > 0) {
                    bulkActionsInfo.classList.remove('hidden');
                } else {
                    bulkActionsInfo.classList.add('hidden');
                }

                // Update select all checkboxes
                const allChecked = selectedCount === customerCheckboxes.length;
                const someChecked = selectedCount > 0 && selectedCount < customerCheckboxes.length;

                selectAll.checked = allChecked;
                selectAllHeader.checked = allChecked;

                if (someChecked) {
                    selectAll.indeterminate = true;
                    selectAllHeader.indeterminate = true;
                } else {
                    selectAll.indeterminate = false;
                    selectAllHeader.indeterminate = false;
                }
            }

            // Select all functionality
            selectAllHeader.addEventListener('change', function() {
                const isChecked = this.checked;
                customerCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            selectAll.addEventListener('change', function() {
                const isChecked = this.checked;
                customerCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            // Individual checkbox functionality
            customerCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelection);
            });

            // Clear selection
            clearSelectionBtn.addEventListener('click', function() {
                customerCheckboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });
                updateSelection();
            });

            // Bulk actions modal
            bulkActionsBtn.addEventListener('click', function() {
                if (!this.disabled) {
                    bulkActionsModal.classList.remove('hidden');
                }
            });

            cancelBulkAction.addEventListener('click', function() {
                bulkActionsModal.classList.add('hidden');
                // Reset form
                bulkActionRadios.forEach(radio => radio.checked = false);
                creditAmountSection.classList.add('hidden');
                creditAmountInput.value = '';
                confirmBulkAction.disabled = true;
            });

            // Bulk action selection
            bulkActionRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    confirmBulkAction.disabled = false;

                    // Show/hide additional options
                    if (this.value === 'add_credit') {
                        creditAmountSection.classList.remove('hidden');
                    } else {
                        creditAmountSection.classList.add('hidden');
                    }
                });
            });

            // Confirm bulk action
            confirmBulkAction.addEventListener('click', function() {
                const selectedAction = document.querySelector('input[name="bulk-action"]:checked');
                if (!selectedAction) return;

                const customerIds = Array.from(selectedCustomers);

                switch(selectedAction.value) {
                    case 'activate':
                        bulkUpdateStatus(customerIds, 'active');
                        break;
                    case 'deactivate':
                        bulkUpdateStatus(customerIds, 'inactive');
                        break;
                    case 'suspend':
                        bulkUpdateStatus(customerIds, 'suspended');
                        break;
                    case 'add_credit':
                        const amount = creditAmountInput.value;
                        if (!amount || amount <= 0) {
                            alert('لطفا مبلغ معتبر وارد کنید');
                            return;
                        }
                        bulkAddCredit(customerIds, amount);
                        break;
                    case 'export':
                        bulkExport(customerIds);
                        break;
                }

                bulkActionsModal.classList.add('hidden');
            });

            // در بخش bulk operations، این آدرس‌ها رو تصحیح کن:
            function bulkUpdateStatus(customerIds, status) {
                if (confirm(`آیا از تغییر وضعیت ${customerIds.length} مشتری اطمینان دارید؟`)) {
                    // آدرس درست
                    fetch("{{ route('customers.bulk-update') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            customer_ids: customerIds,
                            status: status
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showToast(data.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                showToast(data.message, 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('خطا در انجام عملیات', 'error');
                        });
                }
            }

            function bulkAddCredit(customerIds, amount) {
                if (confirm(`آیا از افزایش ${amount} تومان به سقف اعتبار ${customerIds.length} مشتری اطمینان دارید؟`)) {
                    // آدرس درست
                    fetch("{{ route('customers.bulk-add-credit') }}", {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': '{{ csrf_token() }}'
                        },
                        body: JSON.stringify({
                            customer_ids: customerIds,
                            amount: amount
                        })
                    })
                        .then(response => response.json())
                        .then(data => {
                            if (data.success) {
                                showToast(data.message, 'success');
                                setTimeout(() => location.reload(), 1500);
                            } else {
                                showToast(data.message, 'error');
                            }
                        })
                        .catch(error => {
                            console.error('Error:', error);
                            showToast('خطا در انجام عملیات', 'error');
                        });
                }
            }

            function bulkExport(customerIds) {
                // آدرس درست
                const url = new URL("{{ route('customers.bulk-export') }}");
                url.searchParams.set('customer_ids', customerIds.join(','));
                window.location.href = url.toString();
            }

            function showToast(message, type = 'info') {
                // Simple toast implementation
                const toast = document.createElement('div');
                toast.className = `fixed top-4 left-4 z-50 px-4 py-2 rounded-lg shadow-lg text-white ${
                    type === 'success' ? 'bg-green-500' :
                        type === 'error' ? 'bg-red-500' :
                            'bg-blue-500'
                }`;
                toast.textContent = message;
                document.body.appendChild(toast);

                setTimeout(() => {
                    toast.remove();
                }, 3000);
            }

            // Initialize selection
            updateSelection();
        });
    </script>
@endsection

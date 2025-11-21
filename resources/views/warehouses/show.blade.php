@extends('layouts.sidebar')

@section('title', $warehouse->name)
@section('page-title', $warehouse->name)

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                <div class="bg-blue-100 p-4 rounded-xl">
                    <svg class="w-8 h-8 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $warehouse->name }}</h1>
                    <div class="flex items-center gap-3 mt-1">
                        <span class="text-gray-600">{{ $warehouse->code }}</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                            {{ $warehouse->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                            {{ $warehouse->status == 'active' ? 'فعال' : 'غیرفعال' }}
                        </span>
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('warehouses.inventory', $warehouse) }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    موجودی انبار
                </a>
                <a href="{{ route('warehouses.edit', $warehouse) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    ویرایش
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">کل محصولات</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $stats['total_products'] }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>تعداد کل محصولات موجود</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">کل واحدها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_units']) }}</h3>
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
                    <span>تعداد کل واحدهای موجود</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">ارزش کل موجودی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_value']) }}</h3>
                    </div>
                    <div class="bg-purple-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-purple-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>ارزش ریالی کل موجودی</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">موجودی کم</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $stats['low_stock_count'] }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 15.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>محصولات با موجودی کم</span>
                </div>
            </div>
        </div>

        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Warehouse Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات پایه</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">نام انبار</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $warehouse->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">کد انبار</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $warehouse->code }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">وضعیت</label>
                            <p class="mt-1">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $warehouse->status == 'active' ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                    {{ $warehouse->status == 'active' ? 'فعال' : 'غیرفعال' }}
                                </span>
                            </p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">مدیر انبار</label>
                            <p class="mt-1 text-sm text-gray-900">
                                {{ $warehouse->manager ? $warehouse->manager->name : 'تعیین نشده' }}
                            </p>
                        </div>
                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600">آدرس</label>
                            <p class="mt-1 text-sm text-gray-900">{{ $warehouse->address ?? 'ثبت نشده' }}</p>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">عملیات سریع</h3>
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4">
                        <a href="{{ route('warehouses.receive-form', $warehouse) }}"
                           class="bg-green-50 hover:bg-green-100 border border-green-200 rounded-lg p-4 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="bg-green-100 p-2 rounded-lg group-hover:bg-green-200 transition-colors">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M9 19l3 3m0 0l3-3m-3 3V10"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-green-800">دریافت کالا</h4>
                                    <p class="text-xs text-green-600">ثبت ورود به انبار</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('warehouses.issue-form', $warehouse) }}"
                           class="bg-red-50 hover:bg-red-100 border border-red-200 rounded-lg p-4 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="bg-red-100 p-2 rounded-lg group-hover:bg-red-200 transition-colors">
                                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-red-800">صدور کالا</h4>
                                    <p class="text-xs text-red-600">ثبت خروج از انبار</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('warehouses.transfer-form', $warehouse) }}"
                           class="bg-blue-50 hover:bg-blue-100 border border-blue-200 rounded-lg p-4 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="bg-blue-100 p-2 rounded-lg group-hover:bg-blue-200 transition-colors">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-blue-800">انتقال کالا</h4>
                                    <p class="text-xs text-blue-600">انتقال بین انبارها</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('warehouses.adjust-form', $warehouse) }}"
                           class="bg-yellow-50 hover:bg-yellow-100 border border-yellow-200 rounded-lg p-4 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="bg-yellow-100 p-2 rounded-lg group-hover:bg-yellow-200 transition-colors">
                                    <svg class="w-5 h-5 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-yellow-800">تعدیل موجودی</h4>
                                    <p class="text-xs text-yellow-600">اصلاح موجودی</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('warehouses.transactions', $warehouse) }}"
                           class="bg-purple-50 hover:bg-purple-100 border border-purple-200 rounded-lg p-4 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="bg-purple-100 p-2 rounded-lg group-hover:bg-purple-200 transition-colors">
                                    <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-purple-800">تاریخچه تراکنش‌ها</h4>
                                    <p class="text-xs text-purple-600">مشاهده تمام تراکنش‌ها</p>
                                </div>
                            </div>
                        </a>

                        <a href="{{ route('warehouses.batches', $warehouse) }}"
                           class="bg-indigo-50 hover:bg-indigo-100 border border-indigo-200 rounded-lg p-4 transition-all group">
                            <div class="flex items-center gap-3">
                                <div class="bg-indigo-100 p-2 rounded-lg group-hover:bg-indigo-200 transition-colors">
                                    <svg class="w-5 h-5 text-indigo-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div>
                                    <h4 class="font-medium text-indigo-800">بچ‌های موجود</h4>
                                    <p class="text-xs text-indigo-600">مدیریت بچ‌ها (FIFO)</p>
                                </div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Recent Inventory -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">موجودی اخیر</h3>
                    <div class="space-y-3">
                        @forelse($warehouse->currentInventory->take(5) as $inventory)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div class="bg-blue-100 p-2 rounded-lg">
                                        <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <h4 class="text-sm font-medium text-gray-800">{{ $inventory->product->name }}</h4>
                                        <p class="text-xs text-gray-500">{{ $inventory->physical_quantity }} واحد</p>
                                    </div>
                                </div>
                                <span class="text-sm font-medium text-gray-700">
                                    {{ number_format($inventory->total_value) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-sm text-gray-500 text-center py-4">هیچ موجودی ثبت نشده است</p>
                        @endforelse
                    </div>
                    <a href="{{ route('warehouses.inventory', $warehouse) }}"
                       class="block text-center text-sm text-blue-600 hover:text-blue-800 mt-4 pt-3 border-t border-gray-200">
                        مشاهده همه موجودی‌ها
                    </a>
                </div>

                <!-- Warehouse Status -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">وضعیت انبار</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">وضعیت فعلی:</span>
                            <form action="{{ route('warehouses.toggle-status', $warehouse) }}" method="POST" class="inline">
                                @csrf
                                <button type="submit"
                                        class="text-sm {{ $warehouse->status == 'active' ? 'text-orange-600 hover:text-orange-800' : 'text-green-600 hover:text-green-800' }} transition-colors">
                                    {{ $warehouse->status == 'active' ? 'غیرفعال کردن' : 'فعال کردن' }}
                                </button>
                            </form>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">تاریخ ایجاد:</span>
                            <span class="text-sm text-gray-800">{{ $warehouse->created_at->format('Y/m/d') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">آخرین بروزرسانی:</span>
                            <span class="text-sm text-gray-800">{{ $warehouse->updated_at->format('Y/m/d') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

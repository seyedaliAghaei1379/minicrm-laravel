@extends('layouts.sidebar')
@section('title', 'جزئیات موجودی: ' . $inventory->product->name)
@section('page-title', 'جزئیات موجودی: ' . $inventory->product->name)
@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                جزئیات موجودی: {{ $inventory->product->name }}
            </h2>
            <a href="{{ route('inventories.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- کارت اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- بخش اصلی -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- اطلاعات محصول -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-6 rounded-xl shadow-md">
                            <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-5 pb-3 border-b border-blue-200 dark:border-blue-700 flex items-center gap-2">
                                اطلاعات محصول
                            </h3>
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
                                <div>
                                    <label class="font-medium text-gray-700 dark:text-gray-300">نام محصول:</label>
                                    <p class="font-bold text-gray-900 dark:text-white mt-1 text-lg">{{ $inventory->product->name }}</p>
                                </div>
                                <div>
                                    <label class="font-medium text-gray-700 dark:text-gray-300">SKU:</label>
                                    <p class="font-mono text-gray-900 dark:text-white mt-1">{{ $inventory->product->sku }}</p>
                                </div>
                                <div>
                                    <label class="font-medium text-gray-700 dark:text-gray-300">قیمت فروش:</label>
                                    <p class="text-green-600 font-bold mt-1">{{ number_format($inventory->product->price) }} تومان</p>
                                </div>
                                <div>
                                    <label class="font-medium text-gray-700 dark:text-gray-300">تامین‌کننده:</label>
                                    <p class="text-gray-900 dark:text-white mt-1">{{ $inventory->product->supplier->name ?? 'ندارد' }}</p>
                                </div>
                            </div>
                        </div>

                        <!-- شبکه اطلاعات -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- اطلاعات موجودی -->
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-300 mb-5 pb-3 border-b border-purple-200 dark:border-purple-700 flex items-center gap-2">
                                    اطلاعات موجودی
                                </h3>
                                <div class="space-y-4 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">موجودی فعلی:</label>
                                        <p class="text-2xl font-bold text-purple-700 dark:text-purple-300 mt-1">
                                            {{ number_format($inventory->quantity) }}
                                            <span class="text-sm font-normal text-gray-600 dark:text-gray-400">عدد</span>
                                        </p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">حداقل موجودی:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ number_format($inventory->min_stock) }} عدد</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">حداکثر موجودی:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ number_format($inventory->max_stock) }} عدد</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">وضعیت:</label>
                                        <p class="mt-1">
                                        <span class="bg-{{ $inventory->stock_status_color }}-100 text-{{ $inventory->stock_status_color }}-800 px-3 py-1 rounded-full text-sm shadow-sm dark:bg-{{ $inventory->stock_status_color }}-900 dark:text-{{ $inventory->stock_status_color }}-300">
                                            {{ $inventory->stock_status_text }}
                                        </span>
                                        </p>
                                    </div>
                                </div>
                            </div>

                            <!-- اطلاعات انبار -->
                            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-300 mb-5 pb-3 border-b border-indigo-200 dark:border-indigo-700 flex items-center gap-2">
                                    اطلاعات انبار
                                </h3>
                                <div class="space-y-4 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">مکان:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ $inventory->location }}</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">شماره بچ:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ $inventory->batch_number ?? 'ندارد' }}</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">قیمت تمام شده:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">
                                            {{ $inventory->cost_price ? number_format($inventory->cost_price) . ' تومان' : 'ثبت نشده' }}
                                        </p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">تاریخ انقضا:</label>
                                        <p class="mt-1">
                                            @if($inventory->expiry_date)
                                                <span class="font-medium {{ $inventory->is_expired ? 'text-red-600' : ($inventory->is_near_expiry ? 'text-orange-600' : 'text-gray-700 dark:text-gray-300') }}">
                                                @jalali($inventory->expiry_date)
                                            </span>
                                                @if($inventory->is_expired)
                                                    <span class="bg-red-100 text-red-800 text-xs px-2.5 py-1 rounded-full shadow-sm dark:bg-red-900 dark:text-red-300 ml-2">
                                                    منقضی شده
                                                </span>
                                                @elseif($inventory->is_near_expiry)
                                                    <span class="bg-orange-100 text-orange-800 text-xs px-2.5 py-1 rounded-full shadow-sm dark:bg-orange-900 dark:text-orange-300 ml-2">
                                                    نزدیک انقضا
                                                </span>
                                                @endif
                                            @else
                                                <span class="text-gray-500">ندارد</span>
                                            @endif
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- توضیحات -->
                        @if($inventory->notes)
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center gap-2">
                                    توضیحات
                                </h3>
                                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line leading-relaxed">{{ $inventory->notes }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- سایدبار -->
                    <div class="space-y-6">
                        <!-- خلاصه وضعیت -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-5 rounded-xl shadow-md">
                            <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-4 flex items-center gap-2">
                                خلاصه وضعیت
                            </h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">موجودی قابل فروش:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300">{{ number_format($inventory->quantity) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">حداکثر ظرفیت:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300">{{ number_format($inventory->max_stock) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">موجودی امن:</span>
                                    <span class="font-bold text-green-600">{{ number_format($inventory->min_stock) }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">درصد پر بودن:</span>
                                    <span class="font-bold text-purple-600">
                                    {{ number_format(($inventory->quantity / $inventory->max_stock) * 100, 1) }}%
                                </span>
                                </div>
                            </div>
                        </div>

                        <!-- اطلاعات زمانی -->
                        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 p-5 rounded-xl shadow-md">
                            <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-300 mb-4 flex items-center gap-2">
                                اطلاعات زمانی
                            </h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">تاریخ ایجاد:</span>
                                    <span class="font-medium text-indigo-700 dark:text-indigo-300">@jalaliDateTime($inventory->created_at)</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">آخرین ویرایش:</span>
                                    <span class="font-medium text-indigo-700 dark:text-indigo-300">@jalaliDateTime($inventory->updated_at)</span>
                                </div>
                                @if($inventory->expiry_date)
                                    <div class="flex justify-between">
                                        <span class="text-gray-700 dark:text-gray-300">مانده تا انقضا:</span>
                                        @php
                                            $days = \Carbon\Carbon::now()->diffInDays($inventory->expiry_date, false);
                                        @endphp
                                        <span class="font-bold {{ $days < 0 ? 'text-red-600' : ($days <= 7 ? 'text-orange-600' : 'text-green-600') }}">
                                        @if($days < 0)
                                                {{ abs($days) }} روز گذشته
                                            @else
                                                {{ $days }} روز
                                            @endif
                                    </span>
                                    </div>
                                @endif
                            </div>
                        </div>

                        <!-- عملیات -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-5 rounded-xl shadow-md">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center gap-2">
                                عملیات
                            </h3>
                            <div class="space-y-3">
                                <a href="{{ route('inventories.edit', $inventory->id) }}"
                                   class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-lg block text-center transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    ویرایش موجودی
                                </a>
                                <form action="{{ route('inventories.destroy', $inventory->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                                            onclick="return confirm('آیا از حذف این رکورد انبار اطمینان دارید؟')">
                                        حذف از انبار
                                    </button>
                                </form>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

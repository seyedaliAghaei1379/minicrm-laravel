@extends('layouts.sidebar')

@section('title', 'بچ‌های منقضی شونده')
@section('page-title', 'بچ‌های منقضی شونده')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">بچ‌های منقضی شونده</h1>
                <p class="text-gray-600 mt-1">انبار: {{ $warehouse->name }} - هشدارهای تاریخ انقضا</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('warehouses.show', $warehouse) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به انبار
                </a>
            </div>
        </div>

        <!-- Days Filter -->
        <div class="bg-white rounded-xl shadow-lg p-5">
            <form action="{{ route('warehouses.expiring-batches', $warehouse) }}" method="GET" class="flex items-end gap-4">
                <div class="flex-1">
                    <label class="block text-sm font-medium text-gray-700 mb-1">فیلتر بر اساس روزهای باقی‌مانده</label>
                    <select name="days"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                            onchange="this.form.submit()">
                        <option value="7" {{ $days == 7 ? 'selected' : '' }}>7 روز آینده</option>
                        <option value="15" {{ $days == 15 ? 'selected' : '' }}>15 روز آینده</option>
                        <option value="30" {{ $days == 30 ? 'selected' : '' }}>30 روز آینده</option>
                        <option value="60" {{ $days == 60 ? 'selected' : '' }}>60 روز آینده</option>
                        <option value="90" {{ $days == 90 ? 'selected' : '' }}>90 روز آینده</option>
                        <option value="0" {{ $days == 0 ? 'selected' : '' }}>منقضی شده</option>
                    </select>
                </div>
                <div>
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال فیلتر
                    </button>
                </div>
            </form>
        </div>

        <!-- Warning Banner -->
        @if($batches->count() > 0)
            <div class="bg-orange-50 border border-orange-200 rounded-xl p-4">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-orange-600 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div>
                        <p class="text-sm font-medium text-orange-800">
                            {{ $days == 0 ? 'توجه: ' . $batches->count() . ' بچ منقضی شده است' :
                               'هشدار: ' . $batches->count() . ' بچ در ' . $days . ' روز آینده منقضی می‌شود' }}
                        </p>
                        <p class="text-sm text-orange-700 mt-1">
                            ارزش کل این بچ‌ها: {{ number_format($batches->sum(function($batch) { return $batch->remaining_quantity * $batch->unit_cost; })) }} تومان
                        </p>
                    </div>
                </div>
            </div>
        @endif

        <!-- Expiring Batches Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">
                    لیست بچ‌های
                    @if($days == 0)
                        منقضی شده
                    @else
                        منقضی شونده در {{ $days }} روز آینده
                    @endif
                </h3>
                <span class="text-sm text-gray-500">
                {{ $batches->count() }} بچ یافت شد
            </span>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره بچ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ دریافت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ انقضا</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">روزهای باقی‌مانده</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">قیمت واحد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ارزش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($batches as $batch)
                        @php
                            $daysRemaining = $batch->expiry_date ? now()->diffInDays($batch->expiry_date, false) : null;
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors
                        {{ $daysRemaining <= 0 ? 'bg-red-50' :
                           ($daysRemaining <= 7 ? 'bg-orange-50' : 'bg-yellow-50') }}">
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $batch->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $batch->product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-mono text-gray-900">
                                {{ $batch->batch_number }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ jdate($batch->received_date)->format('Y/m/d') }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium
                            {{ $daysRemaining <= 0 ? 'text-red-600' :
                               ($daysRemaining <= 7 ? 'text-orange-600' : 'text-yellow-600') }}">
                                {{ jdate($batch->expiry_date)->format('Y/m/d') }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($daysRemaining <= 0)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                    منقضی شده
                                </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $daysRemaining <= 7 ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-yellow-800' }}">
                                    {{ $daysRemaining }} روز
                                </span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($batch->remaining_quantity) }} {{ $batch->product->unit }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($batch->unit_cost) }} تومان
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                {{ number_format($batch->remaining_quantity * $batch->unit_cost) }} تومان
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2">
                                    <a href="{{ route('warehouses.issue-form', $warehouse) }}?product_id={{ $batch->product_id }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="صدور فوری">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"></path>
                                        </svg>
                                    </a>
                                    <button type="button"
                                            class="text-orange-600 hover:text-orange-900 bg-orange-50 hover:bg-orange-100 p-2 rounded-lg transition-colors"
                                            title="تمدید انقضا">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-green-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ بچ منقضی شونده‌ای یافت نشد</p>
                                    <p class="text-sm">همه بچ‌ها در بازه زمانی انتخاب شده وضعیت مناسبی دارند</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Action Buttons -->
        @if($batches->count() > 0)
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">اقدامات سریع</h3>
                <div class="flex flex-wrap gap-3">
                    <button type="button"
                            class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 10h18M7 15h1m4 0h1m-7 4h12a3 3 0 003-3V8a3 3 0 00-3-3H6a3 3 0 00-3 3v8a3 3 0 003 3z"></path>
                        </svg>
                        گزارش بچ‌های منقضی
                    </button>
                    <button type="button"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        حذف بچ‌های منقضی شده
                    </button>
                    <a href="{{ route('warehouses.batches', $warehouse) }}"
                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                        </svg>
                        مشاهده همه بچ‌ها
                    </a>
                </div>
            </div>
        @endif
    </div>
@endsection

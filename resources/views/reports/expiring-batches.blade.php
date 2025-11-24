@extends('layouts.sidebar')

@section('title', 'گزارش بچ‌های منقضی شده')
@section('page-title', 'گزارش بچ‌های منقضی شده')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-zinc-100 to-gray-200 space-y-6 p-4 md:p-6">

        <!-- Header Stats -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- منقضی شده -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-red-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-600 text-xs font-medium mb-1">منقضی شده</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['expired']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">بچ</p>
                    </div>
                    <div class="bg-red-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- در حال انقضا -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-orange-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">در حال انقضا</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['expiring_soon']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">بچ</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- منقضی این ماه -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-yellow-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-600 text-xs font-medium mb-1">منقضی این ماه</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['expiring_this_month']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">بچ</p>
                    </div>
                    <div class="bg-yellow-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-yellow-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- ارزش در خطر -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-purple-200">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">ارزش در خطر</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($stats['total_value_at_risk']) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Filters -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <form method="GET" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <!-- انبار -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">انبار</label>
                    <select name="warehouse_id" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="">همه انبارها</option>
                        @foreach($warehouses as $warehouse)
                            <option value="{{ $warehouse->id }}" {{ request('warehouse_id') == $warehouse->id ? 'selected' : '' }}>
                                {{ $warehouse->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <!-- روزهای پیش رو -->
                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">نمایش بچ‌های منقضی در</label>
                    <select name="days_ahead" class="w-full border border-gray-300 rounded-lg px-3 py-2 text-sm focus:ring-2 focus:ring-blue-500 focus:border-blue-500">
                        <option value="7" {{ request('days_ahead', 30) == 7 ? 'selected' : '' }}>7 روز آینده</option>
                        <option value="15" {{ request('days_ahead', 30) == 15 ? 'selected' : '' }}>15 روز آینده</option>
                        <option value="30" {{ request('days_ahead', 30) == 30 ? 'selected' : '' }}>30 روز آینده</option>
                        <option value="60" {{ request('days_ahead', 30) == 60 ? 'selected' : '' }}>60 روز آینده</option>
                        <option value="90" {{ request('days_ahead', 30) == 90 ? 'selected' : '' }}>90 روز آینده</option>
                    </select>
                </div>

                <!-- Actions -->
                <div class="flex items-end gap-2">
                    <button type="submit" class="flex-1 bg-blue-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-blue-700 transition-colors">
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('reports.expiring-batches') }}" class="bg-gray-200 text-gray-700 px-4 py-2 rounded-lg text-sm font-medium hover:bg-gray-300 transition-colors">
                        ریست
                    </a>
                </div>
            </form>
        </div>

        <!-- Batches Table -->
        <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
            <div class="p-5 border-b border-zinc-200">
                <div class="flex items-center justify-between">
                    <h3 class="text-base font-semibold text-gray-800">لیست بچ‌های منقضی شده</h3>
                    <div class="text-sm text-gray-500">
                        {{ $batches->total() }} مورد یافت شد
                    </div>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead class="bg-gray-50 border-b border-gray-200">
                    <tr>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">انبار</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره بچ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ انقضا</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">هزینه واحد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ارزش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <!-- محصول -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-3">
                                    <div class="flex-shrink-0 w-10 h-10 bg-blue-50 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8 8-4-4-6 6"></path>
                                        </svg>
                                    </div>
                                    <div class="text-right">
                                        <div class="text-sm font-medium text-gray-900">{{ $batch->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $batch->product->sku }}</div>
                                    </div>
                                </div>
                            </td>

                            <!-- انبار -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $batch->warehouse->name }}</div>
                                <div class="text-xs text-gray-500">{{ $batch->warehouse->code }}</div>
                            </td>

                            <!-- شماره بچ -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-mono text-gray-900">{{ $batch->batch_number }}</div>
                            </td>

                            <!-- تاریخ انقضا -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">
                                    {{ verta($batch->expiry_date)->format('Y/m/d') }}
                                </div>
                                <div class="text-xs {{ $batch->is_expired ? 'text-red-600' : 'text-orange-600' }} font-medium">
                                    @if($batch->is_expired)
                                        {{ verta($batch->expiry_date)->formatDifference() }}
                                    @else
                                        {{ $batch->days_until_expiry }} روز دیگر
                                    @endif
                                </div>
                            </td>

                            <!-- موجودی -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ number_format($batch->remaining_quantity) }}</div>
                                <div class="text-xs text-gray-500">{{ $batch->product->unit }}</div>
                            </td>

                            <!-- هزینه واحد -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ number_format($batch->unit_cost) }}</div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- ارزش -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($batch->remaining_quantity * $batch->unit_cost) }}
                                </div>
                                <div class="text-xs text-gray-500">تومان</div>
                            </td>

                            <!-- وضعیت -->
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($batch->is_expired)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-red-100 text-red-800">
                                        منقضی شده
                                    </span>
                                @elseif($batch->is_expiring_soon)
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-orange-100 text-orange-800">
                                        در حال انقضا
                                    </span>
                                @else
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-yellow-100 text-yellow-800">
                                        نزدیک انقضا
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-8 text-center text-gray-500">
                                <div class="flex flex-col items-center justify-center gap-2">
                                    <svg class="w-12 h-12 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-sm">هیچ بچ منقضی شده‌ای یافت نشد</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($batches->hasPages())
                <div class="px-4 py-3 bg-gray-50 border-t border-gray-200">
                    {{ $batches->links() }}
                </div>
            @endif
        </div>

        <!-- Export Section -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <div class="flex items-center justify-between">
                <div>
                    <h3 class="text-base font-semibold text-gray-800">خروجی گزارش</h3>
                    <p class="text-sm text-gray-600 mt-1">گزارش بچ‌های منقضی شده را دریافت کنید</p>
                </div>
                <div class="flex gap-3">
                    <a href="{{ route('reports.expiring-batches') }}?{{ http_build_query(request()->all()) }}&export=excel"
                       class="bg-green-600 text-white px-4 py-2 rounded-lg text-sm font-medium hover:bg-green-700 transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        </svg>
                        خروجی Excel
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script>
        // Auto-refresh every 5 minutes for real-time updates
        setInterval(() => {
            window.location.reload();
        }, 300000);

        // Add confirmation for critical batches
        document.addEventListener('DOMContentLoaded', function() {
            const expiredBatches = document.querySelectorAll('tr:has(.bg-red-100)');
            expiredBatches.forEach(row => {
                row.classList.add('bg-red-50');
            });
        });
    </script>
@endpush

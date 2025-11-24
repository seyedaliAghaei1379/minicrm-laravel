@extends('layouts.sidebar')

@section('title', 'بچ‌های کم موجود')
@section('page-title', 'بچ‌های کم موجود')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">بچ‌های کم موجود</h1>
                <p class="text-gray-600 mt-1">مدیریت و پیگیری بچ‌هایی که موجودی آنها کم است</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('inventories-batches.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت
                </a>

                <a href="{{ route('inventories-batches.expiring') }}"
                   class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    در حال انقضا
                </a>

                <a href="{{ route('inventories-batches.expired') }}"
                   class="bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                    </svg>
                    منقضی شده
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <div class="bg-gradient-to-br from-red-500 to-red-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm">بچ‌های کم موجود</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $stats['total_low_stock'] }}</h3>
                    </div>
                    <div class="bg-red-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-red-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>موجودی کمتر از {{ $threshold }}</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">کل موجودی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_quantity']) }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>مجموع موجودی بچ‌های کم موجود</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">آستانه هشدار</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $threshold }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>مقدار آستانه هشدار</span>
                </div>
            </div>
        </div>

        <!-- Threshold Control -->
        <div class="bg-white rounded-xl shadow-lg p-5">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800">تنظیم آستانه هشدار</h3>
                    <p class="text-gray-600 mt-1">مقدار آستانه برای نمایش بچ‌های کم موجود را تنظیم کنید</p>
                </div>

                <form action="{{ route('inventories-batches.low-stock') }}" method="GET" class="flex items-center gap-3">
                    <div class="flex items-center gap-2">
                        <label class="text-sm font-medium text-gray-700">آستانه:</label>
                        <input type="number" name="threshold" value="{{ $threshold }}"
                               min="1" max="1000"
                               class="w-20 px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                    </div>
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-4 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال
                    </button>
                </form>
            </div>
        </div>

        <!-- Low Stock Batches Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">لیست بچ‌های کم موجود</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره بچ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">انبار</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">درصد مصرف</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ انقضا</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">{{ $batch->batch_number }}</div>
                                <div class="text-xs text-gray-500">{{ $batch->received_date->format('Y/m/d') }}</div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="mr-3">
                                        <div class="text-sm font-medium text-gray-900">{{ $batch->product->name }}</div>
                                        <div class="text-xs text-gray-500">{{ $batch->product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-900">{{ $batch->warehouse->name }}</div>
                                @if($batch->supplier)
                                    <div class="text-xs text-gray-500">{{ $batch->supplier->name }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="text-sm font-medium
                                        {{ $batch->remaining_quantity == 0 ? 'text-red-600' :
                                           ($batch->remaining_quantity <= 5 ? 'text-orange-600' : 'text-gray-900') }}">
                                        {{ number_format($batch->remaining_quantity) }} {{ $batch->product->unit }}
                                    </div>
                                    <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                        {{ $batch->remaining_quantity == 0 ? 'bg-red-100 text-red-800' :
                                           ($batch->remaining_quantity <= 5 ? 'bg-orange-100 text-orange-800' : 'bg-yellow-100 text-yellow-800') }}">
                                        {{ $batch->remaining_quantity == 0 ? 'تمام شده' : 'کم موجود' }}
                                    </span>
                                </div>
                                <div class="text-xs text-gray-500">
                                    از {{ number_format($batch->initial_quantity) }}
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <div class="w-20 bg-gray-200 rounded-full h-2">
                                        <div class="bg-blue-600 h-2 rounded-full"
                                             style="width: {{ $batch->usage_percentage }}%"></div>
                                    </div>
                                    <span class="text-sm text-gray-600">{{ $batch->usage_percentage }}%</span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                @if($batch->expiry_date)
                                    <div class="text-sm {{ $batch->is_expired ? 'text-red-600' : ($batch->is_expiring_soon ? 'text-orange-600' : 'text-gray-900') }}">
                                        {{ $batch->expiry_date->format('Y/m/d') }}
                                    </div>
                                    <div class="text-xs text-gray-500">
                                        {{ $batch->days_until_expiry }} روز
                                    </div>
                                @else
                                    <span class="text-sm text-gray-400">بدون انقضا</span>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('inventories-batches.show', $batch->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                    <a href="{{ route('inventories-batches.edit', $batch->id) }}"
                                       class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors"
                                       title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>
                                    @if($batch->remaining_quantity > 0)
                                        <button onclick="showAdjustModal({{ $batch->id }}, '{{ $batch->batch_number }}', {{ $batch->remaining_quantity }})"
                                                class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 p-2 rounded-lg transition-colors"
                                                title="تنظیم موجودی">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                            </svg>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ بچ کم موجودی یافت نشد</p>
                                    <p class="text-sm">همه بچ‌ها موجودی کافی دارند</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($batches->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            نمایش
                            <span class="font-medium text-gray-800">{{ $batches->firstItem() }}</span>
                            تا
                            <span class="font-medium text-gray-800">{{ $batches->lastItem() }}</span>
                            از
                            <span class="font-medium text-gray-800">{{ $batches->total() }}</span>
                            نتیجه
                        </div>

                        <div class="flex items-center gap-1">
                            <a href="{{ $batches->previousPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ $batches->onFirstPage()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </a>

                            <div class="flex items-center gap-1 mx-2">
                                @php
                                    $current = $batches->currentPage();
                                    $last = $batches->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $batches->url(1) }}"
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
                                    <a href="{{ $batches->url($i) }}"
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
                                    <a href="{{ $batches->url($last) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        {{ $last }}
                                    </a>
                                @endif
                            </div>

                            <a href="{{ $batches->nextPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ !$batches->hasMorePages()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                بعدی
                                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Adjustment Modal -->
    <div id="adjustment-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">تنظیم موجودی بچ</h3>
                <p class="text-sm text-gray-600 mt-1" id="modal-batch-info"></p>
            </div>

            <form id="adjustment-form" method="POST" class="p-6 space-y-4">
                @csrf
                <input type="hidden" name="batch_id" id="batch_id">

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">نوع تنظیم</label>
                    <select name="adjustment_type" id="adjustment_type"
                            class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        <option value="increase">افزایش موجودی</option>
                        <option value="decrease">کاهش موجودی</option>
                        <option value="set">تنظیم مقدار مشخص</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">مقدار</label>
                    <input type="number" name="quantity" id="quantity" step="0.001" min="0"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="مقدار را وارد کنید" required>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700 mb-2">دلیل</label>
                    <textarea name="reason" rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="دلیل تنظیم موجودی را وارد کنید" required></textarea>
                </div>
            </form>

            <div class="p-6 border-t border-gray-200 flex gap-3">
                <button type="button" id="cancel-adjustment"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                    انصراف
                </button>
                <button type="button" id="confirm-adjustment"
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all">
                    ثبت تنظیم
                </button>
            </div>
        </div>
    </div>

    <script>
        function showAdjustModal(batchId, batchNumber, currentQuantity) {
            document.getElementById('batch_id').value = batchId;
            document.getElementById('modal-batch-info').textContent =
                `شماره بچ: ${batchNumber} - موجودی فعلی: ${currentQuantity}`;
            document.getElementById('adjustment-modal').classList.remove('hidden');
        }

        document.addEventListener('DOMContentLoaded', function() {
            const adjustmentModal = document.getElementById('adjustment-modal');
            const cancelAdjustment = document.getElementById('cancel-adjustment');
            const confirmAdjustment = document.getElementById('confirm-adjustment');
            const adjustmentForm = document.getElementById('adjustment-form');

            cancelAdjustment.addEventListener('click', function() {
                adjustmentModal.classList.add('hidden');
            });

            confirmAdjustment.addEventListener('click', function() {
                const batchId = document.getElementById('batch_id').value;
                const formData = new FormData(adjustmentForm);

                fetch(`/inventories-batches/${batchId}/adjust`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'X-Requested-With': 'XMLHttpRequest'
                    },
                    body: formData
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            adjustmentModal.classList.add('hidden');
                            location.reload();
                        } else {
                            alert('خطا در تنظیم موجودی: ' + data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('خطا در ارتباط با سرور');
                    });
            });
        });
    </script>
@endsection

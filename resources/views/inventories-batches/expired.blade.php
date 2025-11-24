@extends('layouts.sidebar')

@section('title', 'بچ‌های منقضی شده')
@section('page-title', 'بچ‌های منقضی شده')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">بچ‌های منقضی شده</h1>
                <p class="text-gray-600 mt-1">مدیریت بچ‌هایی که تاریخ انقضای آنها گذشته است</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('inventories-batches.expiring') }}"
                   class="bg-orange-500 hover:bg-orange-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    در حال انقضا
                </a>

                <a href="{{ route('inventories-batches.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 10h16M4 14h16M4 18h16"></path>
                    </svg>
                    همه بچ‌ها
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-red-500 to-red-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-red-100 text-sm">تعداد بچ‌های منقضی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $stats['total_expired'] }}</h3>
                    </div>
                    <div class="bg-red-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.35 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-red-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>بچ‌های دارای موجودی منقضی شده</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">موجودی کل</p>
                        <h3 class="text-2xl font-bold mt-1">{{ number_format($stats['total_quantity']) }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>مجموع موجودی منقضی شده</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">ارزش کل</p>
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
                    <span>ارزش ریالی موجودی منقضی</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-gray-500 to-gray-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-100 text-sm">میانگین ارزش</p>
                        <h3 class="text-2xl font-bold mt-1">
                            @if($stats['total_expired'] > 0)
                                {{ number_format($stats['total_value'] / $stats['total_expired']) }}
                            @else
                                0
                            @endif
                        </h3>
                    </div>
                    <div class="bg-gray-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-gray-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>میانگین ارزش هر بچ</span>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Info Bar -->
        <div id="bulk-actions-info" class="bg-red-50 border border-red-200 rounded-lg p-4 hidden">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-red-800 font-medium">
                        <span id="selected-count">0</span> بچ انتخاب شده است
                    </span>
                </div>
                <button id="clear-selection" class="text-red-600 hover:text-red-800 text-sm font-medium">
                    لغو انتخاب
                </button>
            </div>
        </div>

        <!-- Expired Batches Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">لیست بچ‌های منقضی شده</h3>
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        <span>انتخاب همه</span>
                    </label>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="expired-batches-table">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="w-12 px-4 py-3 text-center">
                            <input type="checkbox" id="select-all-header" class="rounded border-gray-300 text-red-600 focus:ring-red-500">
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره بچ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">انبار</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ انقضا</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">قیمت واحد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ارزش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($batches as $batch)
                        <tr class="hover:bg-red-50 transition-colors" data-batch-id="{{ $batch->id }}">
                            <td class="w-12 px-4 py-4 text-center">
                                <input type="checkbox" class="batch-checkbox rounded border-gray-300 text-red-600 focus:ring-red-500" value="{{ $batch->id }}">
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                <div class="flex items-center gap-2">
                                    <span class="bg-red-100 text-red-800 px-2 py-1 rounded text-xs">منقضی</span>
                                    {{ $batch->batch_number }}
                                </div>
                            </td>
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
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $batch->warehouse->name }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-red-600 font-medium">
                                    {{ $batch->expiry_date->format('Y/m/d') }}
                                </div>
                                <div class="text-xs text-gray-500">
                                    {{ $batch->expiry_date->diffForHumans() }}
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-gray-900">
                                    {{ number_format($batch->remaining_quantity) }}
                                </div>
                                <div class="text-xs text-gray-500">{{ $batch->product->unit }}</div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ number_format($batch->unit_cost) }} تومان
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm font-medium text-red-600">
                                    {{ number_format($batch->remaining_quantity * $batch->unit_cost) }} تومان
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <button type="button"
                                            onclick="markAsWaste({{ $batch->id }})"
                                            class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 px-3 py-1.5 rounded-lg transition-colors text-xs font-medium"
                                            title="ثبت به عنوان ضایعات">
                                        ثبت ضایعات
                                    </button>
                                    <a href="{{ route('inventories-batches.show', $batch->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده جزئیات">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ بچ منقضی شده‌ای یافت نشد</p>
                                    <p class="text-sm">همه بچ‌ها دارای تاریخ انقضای معتبر هستند</p>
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
                    {{ $batches->links() }}
                </div>
            @endif
        </div>
    </div>

    <!-- Bulk Actions Modal -->
    <div id="bulk-actions-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">عملیات گروهی روی بچ‌های منقضی</h3>
                <p class="text-sm text-gray-600 mt-1" id="selected-batches-count">بر روی 0 بچ انتخاب شده</p>
            </div>

            <div class="p-6 space-y-4">
                <div class="space-y-3">
                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="mark_waste" class="text-red-600 focus:ring-red-500">
                        <div>
                            <span class="font-medium text-gray-800">ثبت به عنوان ضایعات</span>
                            <p class="text-sm text-gray-600">ثبت تمام بچ‌های انتخاب شده به عنوان ضایعات</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="p-6 border-t border-gray-200 flex gap-3">
                <button type="button" id="cancel-bulk-action"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                    انصراف
                </button>
                <button type="button" id="confirm-bulk-action"
                        class="flex-1 bg-red-500 hover:bg-red-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    اجرای عملیات
                </button>
            </div>
        </div>
    </div>

    <script>
        function markAsWaste(batchId) {
            if (confirm('آیا از ثبت این بچ به عنوان ضایعات اطمینان دارید؟ این عمل غیرقابل برگشت است.')) {
                fetch(`/inventories-batches/${batchId}/mark-as-waste`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        reason: 'انقضای تاریخ مصرف'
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
                        showToast('خطا در ثبت ضایعات', 'error');
                    });
            }
        }

        function showToast(message, type = 'info') {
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

        // Bulk Actions Functionality
        document.addEventListener('DOMContentLoaded', function() {
            const bulkActionsBtn = document.getElementById('bulk-actions-btn');
            const bulkActionsModal = document.getElementById('bulk-actions-modal');
            const bulkActionsInfo = document.getElementById('bulk-actions-info');
            const selectedCountSpan = document.getElementById('selected-count');
            const selectedBatchesCount = document.getElementById('selected-batches-count');
            const clearSelectionBtn = document.getElementById('clear-selection');
            const selectAllHeader = document.getElementById('select-all-header');
            const selectAll = document.getElementById('select-all');
            const batchCheckboxes = document.querySelectorAll('.batch-checkbox');
            const cancelBulkAction = document.getElementById('cancel-bulk-action');
            const confirmBulkAction = document.getElementById('confirm-bulk-action');
            const bulkActionRadios = document.querySelectorAll('input[name="bulk-action"]');

            let selectedBatches = new Set();

            function updateSelection() {
                selectedBatches.clear();
                batchCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        selectedBatches.add(checkbox.value);
                    }
                });

                const selectedCount = selectedBatches.size;
                selectedCountSpan.textContent = selectedCount;
                selectedBatchesCount.textContent = `بر روی ${selectedCount} بچ انتخاب شده`;

                if (selectedCount > 0) {
                    bulkActionsInfo.classList.remove('hidden');
                } else {
                    bulkActionsInfo.classList.add('hidden');
                }

                const allChecked = selectedCount === batchCheckboxes.length;
                const someChecked = selectedCount > 0 && selectedCount < batchCheckboxes.length;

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

            selectAllHeader.addEventListener('change', function() {
                const isChecked = this.checked;
                batchCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            selectAll.addEventListener('change', function() {
                const isChecked = this.checked;
                batchCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            batchCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelection);
            });

            clearSelectionBtn.addEventListener('click', function() {
                batchCheckboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });
                updateSelection();
            });

            bulkActionRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    confirmBulkAction.disabled = false;
                });
            });

            confirmBulkAction.addEventListener('click', function() {
                const selectedAction = document.querySelector('input[name="bulk-action"]:checked');
                if (!selectedAction) return;

                const batchIds = Array.from(selectedBatches);

                switch(selectedAction.value) {
                    case 'mark_waste':
                        bulkMarkAsWaste(batchIds);
                        break;
                }

                bulkActionsModal.classList.add('hidden');
            });

            function bulkMarkAsWaste(batchIds) {
                if (confirm(`آیا از ثبت ${batchIds.length} بچ به عنوان ضایعات اطمینان دارید؟`)) {
                    // Implement bulk mark as waste
                    showToast('عملیات ثبت ضایعات گروهی در حال انجام است...', 'info');
                }
            }

            // Initialize selection
            updateSelection();
        });
    </script>
@endsection

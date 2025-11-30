@extends('layouts.sidebar')

@section('title', 'ویرایش قسط')
@section('page-title', 'ویرایش قسط')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ویرایش قسط</h1>
                <p class="text-gray-600 mt-1">ویرایش اطلاعات قسط شماره {{ $installment->id }}</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('installments.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>

                <a href="{{ route('installments.show', $installment->id) }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    مشاهده جزئیات
                </a>
            </div>
        </div>

        <!-- Form Section -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form action="{{ route('installments.update', $installment->id) }}" method="POST" id="installment-edit-form">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Info (Readonly) -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">مشتری</label>
                        <div class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
                            {{ $installment->customer->name }}
                            @if($installment->customer->company_name)
                                - {{ $installment->customer->company_name }}
                            @endif
                        </div>
                        <input type="hidden" name="customer_id" value="{{ $installment->customer_id }}">
                    </div>

                    <!-- Order Info (Readonly) -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">سفارش مرتبط</label>
                        <div class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
                            سفارش شماره {{ $installment->order->order_number }}
                        </div>
                        <input type="hidden" name="order_id" value="{{ $installment->order_id }}">
                    </div>

                    <!-- Installment Details -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            مبلغ قسط (تومان)
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="amount" required min="1" step="1000"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-left"
                               value="{{ old('amount', $installment->amount) }}"
                               id="amount-input">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            تاریخ سررسید
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="due_date" required
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               value="{{ old('due_date', $installment->due_date->format('Y-m-d')) }}"
                               id="due-date-input">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            وضعیت قسط
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="status" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="unpaid" {{ old('status', $installment->status) == 'unpaid' ? 'selected' : '' }}>پرداخت نشده</option>
                            <option value="partial" {{ old('status', $installment->status) == 'partial' ? 'selected' : '' }}>نیمه پرداخت شده</option>
                            <option value="paid" {{ old('status', $installment->status) == 'paid' ? 'selected' : '' }}>پرداخت شده</option>
                            <option value="overdue" {{ old('status', $installment->status) == 'overdue' ? 'selected' : '' }}>معوقه</option>
                        </select>
                    </div>

                    <!-- Paid Amount -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">مبلغ پرداخت شده (تومان)</label>
                        <input type="number" name="paid_amount" min="0" step="1000"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-left"
                               value="{{ old('paid_amount', $installment->paid_amount) }}"
                               id="paid-amount-input">
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                        <textarea name="description" rows="4"
                                  class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                                  placeholder="توضیحات مربوط به قسط">{{ old('description', $installment->description) }}</textarea>
                    </div>
                </div>

                <!-- Installment Summary -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h4 class="text-sm font-medium text-blue-800 mb-3">خلاصه قسط</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div class="text-center">
                            <p class="text-blue-600 font-medium" id="installment-amount">
                                {{ number_format($installment->amount) }} تومان
                            </p>
                            <p class="text-blue-500 text-xs">مبلغ قسط</p>
                        </div>
                        <div class="text-center">
                            <p class="text-green-600 font-medium" id="paid-amount">
                                {{ number_format($installment->paid_amount) }} تومان
                            </p>
                            <p class="text-green-500 text-xs">پرداخت شده</p>
                        </div>
                        <div class="text-center">
                            <p class="text-orange-600 font-medium" id="remaining-amount">
                                {{ number_format($installment->amount - $installment->paid_amount) }} تومان
                            </p>
                            <p class="text-orange-500 text-xs">مانده</p>
                        </div>
                    </div>
                </div>

                <!-- Warning Message -->
                <div class="mt-6 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                        <div class="text-sm text-yellow-700">
                            <p class="font-medium">توجه:</p>
                            <ul class="mt-1 list-disc list-inside space-y-1">
                                <li>تغییر مبلغ قسط بر روی مانده حساب مشتری تاثیر مستقیم خواهد داشت</li>
                                <li>در صورت افزایش مبلغ پرداخت شده، وضعیت قسط به‌طور خودکار به‌روزرسانی می‌شود</li>
                                <li>تغییرات در سوابق مالی مشتری ثبت خواهد شد</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200">
                    <button type="submit"
                            class="bg-green-500 hover:bg-green-600 text-white px-8 py-3 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        بروزرسانی قسط
                    </button>

                    <a href="{{ route('installments.show', $installment->id) }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-3 rounded-lg transition-all flex items-center gap-2 font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </a>
                </div>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const amountInput = document.getElementById('amount-input');
            const paidAmountInput = document.getElementById('paid-amount-input');
            const installmentAmount = document.getElementById('installment-amount');
            const paidAmount = document.getElementById('paid-amount');
            const remainingAmount = document.getElementById('remaining-amount');

            // Format amount inputs
            [amountInput, paidAmountInput].forEach(input => {
                input.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/,/g, '');
                    if (value) {
                        e.target.value = parseInt(value).toLocaleString('fa-IR');
                    }
                    updateSummary();
                });
            });

            // Update installment summary
            function updateSummary() {
                const amount = parseFloat(amountInput.value.replace(/,/g, '')) || 0;
                const paid = parseFloat(paidAmountInput.value.replace(/,/g, '')) || 0;
                const remaining = amount - paid;

                installmentAmount.textContent = amount.toLocaleString('fa-IR') + ' تومان';
                paidAmount.textContent = paid.toLocaleString('fa-IR') + ' تومان';
                remainingAmount.textContent = remaining.toLocaleString('fa-IR') + ' تومان';

                // Update colors based on payment status
                if (remaining <= 0) {
                    remainingAmount.className = 'text-green-600 font-medium';
                } else if (paid > 0) {
                    remainingAmount.className = 'text-orange-600 font-medium';
                } else {
                    remainingAmount.className = 'text-red-600 font-medium';
                }
            }

            // Form validation
            document.getElementById('installment-edit-form').addEventListener('submit', function(e) {
                const amount = parseFloat(amountInput.value.replace(/,/g, ''));
                const paid = parseFloat(paidAmountInput.value.replace(/,/g, ''));

                if (amount <= 0) {
                    e.preventDefault();
                    alert('لطفا مبلغ قسط معتبر وارد کنید');
                    amountInput.focus();
                    return;
                }

                if (paid > amount) {
                    e.preventDefault();
                    alert('مبلغ پرداخت شده نمی‌تواند بیشتر از مبلغ قسط باشد');
                    paidAmountInput.focus();
                    return;
                }
            });

            // Initial summary update
            updateSummary();
        });
    </script>

    <style>
        input[type="number"] {
            -moz-appearance: textfield;
        }
        input[type="number"]::-webkit-outer-spin-button,
        input[type="number"]::-webkit-inner-spin-button {
            -webkit-appearance: none;
            margin: 0;
        }
    </style>
@endsection

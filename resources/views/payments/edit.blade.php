@extends('layouts.sidebar')

@section('title', 'ویرایش پرداخت')
@section('page-title', 'ویرایش پرداخت')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ویرایش پرداخت</h1>
                <p class="text-gray-600 mt-1">ویرایش اطلاعات پرداخت شماره {{ $payment->id }}</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('payments.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>

                <a href="{{ route('payments.show', $payment->id) }}"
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
            <form action="{{ route('payments.update', $payment->id) }}" method="POST" id="payment-edit-form">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Selection (Disabled) -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">مشتری</label>
                        <div class="w-full px-3 py-2.5 border border-gray-300 rounded-lg bg-gray-50 text-gray-600">
                            {{ $payment->customer->name }}
                            @if($payment->customer->company_name)
                                - {{ $payment->customer->company_name }}
                            @endif
                        </div>
                        <input type="hidden" name="customer_id" value="{{ $payment->customer_id }}">
                        <div class="mt-2 text-sm text-gray-500">
                            مانده حساب فعلی:
                            <span class="{{ $payment->customer->balance >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                {{ number_format($payment->customer->balance) }} تومان
                            </span>
                        </div>
                    </div>

                    <!-- Amount -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            مبلغ پرداخت (تومان)
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="number" name="amount" required min="1" step="1000"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-left"
                               value="{{ old('amount', $payment->amount) }}"
                               id="amount-input">
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            روش پرداخت
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="method" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            @foreach(\App\Enums\PaymentMethod::toArray() as $method)
                                <option value="{{ $method['value'] }}"
                                    {{ old('method', $payment->method) == $method['value'] ? 'selected' : '' }}>
                                    {{ $method['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Order Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">سفارش مرتبط</label>
                        <select name="order_id"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">بدون سفارش خاص</option>
                            @foreach($payment->customer->orders as $order)
                                <option value="{{ $order->id }}"
                                    {{ old('order_id', $payment->order_id) == $order->id ? 'selected' : '' }}>
                                    سفارش {{ $order->order_number }} - {{ number_format($order->total_price) }} تومان
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Installment Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">قسط مرتبط</label>
                        <select name="installment_id"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">بدون قسط خاص</option>
                            @foreach($payment->customer->installments as $installment)
                                <option value="{{ $installment->id }}"
                                    {{ old('installment_id', $payment->installment_id) == $installment->id ? 'selected' : '' }}>
                                    قسط {{ $installment->id }} - {{ number_format($installment->amount) }} تومان
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Payment Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            تاریخ پرداخت
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="payment_date" required
                               value="{{ old('payment_date', $payment->created_at->format('Y-m-d\TH:i')) }}"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            وضعیت پرداخت
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="status" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="pending" {{ old('status', $payment->status) == 'pending' ? 'selected' : '' }}>در انتظار</option>
                            <option value="confirmed" {{ old('status', $payment->status) == 'confirmed' ? 'selected' : '' }}>تایید شده</option>
                            <option value="failed" {{ old('status', $payment->status) == 'failed' ? 'selected' : '' }}>ناموفق</option>
                            <option value="refunded" {{ old('status', $payment->status) == 'refunded' ? 'selected' : '' }}>مرجوع شده</option>
                        </select>
                    </div>

                    <!-- Reference Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شماره مرجع / پیگیری</label>
                        <input type="text" name="reference_number"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="شماره پیگیری بانک یا شماره چک"
                               value="{{ old('reference_number', $payment->reference_number) }}">
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                        <textarea name="description" rows="4"
                                  class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                                  placeholder="توضیحات مربوط به پرداخت">{{ old('description', $payment->description) }}</textarea>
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
                                <li>تغییر مبلغ پرداخت بر روی مانده حساب مشتری تاثیر مستقیم خواهد داشت</li>
                                <li>در صورت تغییر وضعیت به "مرجوع شده"، مبلغ از مانده حساب کسر می‌شود</li>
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
                        بروزرسانی پرداخت
                    </button>

                    <a href="{{ route('payments.show', $payment->id) }}"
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
            const form = document.getElementById('payment-edit-form');

            // Format amount input
            amountInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/,/g, '');
                if (value) {
                    e.target.value = parseInt(value).toLocaleString('fa-IR');
                }
            });

            // Form submission validation
            form.addEventListener('submit', function(e) {
                const amount = parseFloat(amountInput.value.replace(/,/g, ''));
                if (amount <= 0) {
                    e.preventDefault();
                    alert('لطفا مبلغ معتبر وارد کنید');
                    amountInput.focus();
                }
            });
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

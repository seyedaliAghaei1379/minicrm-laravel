@extends('layouts.sidebar')

@section('title', 'ثبت پرداخت جدید')
@section('page-title', 'ثبت پرداخت جدید')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ثبت پرداخت جدید</h1>
                <p class="text-gray-600 mt-1">ثبت پرداخت جدید برای مشتری</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('payments.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- Form Section -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form action="{{ route('payments.store') }}" method="POST" id="payment-form">
                @csrf

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Customer Selection -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            مشتری
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="customer_id" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                id="customer-select">
                            <option value="">انتخاب مشتری</option>
                            @if(request()->has('customer_id') && $customer = \App\Models\Customer::find(request('customer_id')))
                                <option value="{{ $customer->id }}" selected>
                                    {{ $customer->name }}
                                    @if($customer->company_name)
                                        - {{ $customer->company_name }}
                                    @endif
                                    (موجودی: {{ number_format($customer->balance) }} تومان)
                                </option>
                            @endif
                        </select>
                        <div class="mt-2 text-sm text-gray-500" id="customer-balance">
                            @if(request()->has('customer_id') && $customer = \App\Models\Customer::find(request('customer_id')))
                                مانده حساب فعلی:
                                <span class="{{ $customer->balance >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                    {{ number_format($customer->balance) }} تومان
                                </span>
                            @endif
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
                               placeholder="0"
                               id="amount-input">
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            روش پرداخت
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="method" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                id="method-select">
                            @foreach(\App\Enums\PaymentMethod::toArray() as $method)
                                <option value="{{ $method['value'] }}"
                                    {{ old('method') == $method['value'] ? 'selected' : '' }}>
                                    {{ $method['label'] }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Order Selection (Optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">سفارش مرتبط (اختیاری)</label>
                        <select name="order_id"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                id="order-select">
                            <option value="">بدون سفارش خاص</option>
                        </select>
                    </div>

                    <!-- Installment Selection (Optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">قسط مرتبط (اختیاری)</label>
                        <select name="installment_id"
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                id="installment-select">
                            <option value="">بدون قسط خاص</option>
                        </select>
                    </div>

                    <!-- Payment Date -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            تاریخ پرداخت
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="datetime-local" name="payment_date" required
                               value="{{ old('payment_date', now()->format('Y-m-d\TH:i')) }}"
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
                            <option value="pending" {{ old('status') == 'pending' ? 'selected' : '' }}>در انتظار</option>
                            <option value="confirmed" {{ old('status') == 'confirmed' ? 'selected' : 'selected' }}>تایید شده</option>
                            <option value="failed" {{ old('status') == 'failed' ? 'selected' : '' }}>ناموفق</option>
                            <option value="refunded" {{ old('status') == 'refunded' ? 'selected' : '' }}>مرجوع شده</option>
                        </select>
                    </div>

                    <!-- Reference Number -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">شماره مرجع / پیگیری</label>
                        <input type="text" name="reference_number"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="شماره پیگیری بانک یا شماره چک"
                               value="{{ old('reference_number') }}">
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                        <textarea name="description" rows="4"
                                  class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                                  placeholder="توضیحات مربوط به پرداخت (اختیاری)">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Additional Info -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-blue-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                        <div class="text-sm text-blue-700">
                            <p class="font-medium">نکات مهم:</p>
                            <ul class="mt-1 list-disc list-inside space-y-1">
                                <li>پس از ثبت پرداخت، مانده حساب مشتری به‌طور خودکار به‌روزرسانی می‌شود</li>
                                <li>در صورت انتخاب سفارش یا قسط، پرداخت به‌صورت خودکار به آن مرتبط می‌شود</li>
                                <li>شماره مرجع برای پیگیری پرداخت‌های بانکی ضروری است</li>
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
                        ثبت پرداخت
                    </button>

                    <a href="{{ route('payments.index') }}"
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
            const customerSelect = document.getElementById('customer-select');
            const customerBalance = document.getElementById('customer-balance');
            const amountInput = document.getElementById('amount-input');
            const orderSelect = document.getElementById('order-select');
            const installmentSelect = document.getElementById('installment-select');

            // Format amount input
            amountInput.addEventListener('input', function(e) {
                let value = e.target.value.replace(/,/g, '');
                if (value) {
                    e.target.value = parseInt(value).toLocaleString('fa-IR');
                }
            });

            // Load customer orders and installments
            customerSelect.addEventListener('change', function() {
                const customerId = this.value;

                if (customerId) {
                    // Load customer balance
                    fetch(`/api/customers/${customerId}/balance`)
                        .then(response => response.json())
                        .then(data => {
                            customerBalance.innerHTML = `مانده حساب فعلی:
                                <span class="${data.balance >= 0 ? 'text-green-600' : 'text-red-600'} font-medium">
                                    ${data.balance.toLocaleString('fa-IR')} تومان
                                </span>`;
                        });

                    // Load customer orders
                    fetch(`/api/customers/${customerId}/orders`)
                        .then(response => response.json())
                        .then(orders => {
                            orderSelect.innerHTML = '<option value="">بدون سفارش خاص</option>';
                            orders.forEach(order => {
                                const option = document.createElement('option');
                                option.value = order.id;
                                option.textContent = `سفارش ${order.order_number} - ${order.total_price.toLocaleString('fa-IR')} تومان`;
                                orderSelect.appendChild(option);
                            });
                        });

                    // Load customer installments
                    fetch(`/api/customers/${customerId}/installments`)
                        .then(response => response.json())
                        .then(installments => {
                            installmentSelect.innerHTML = '<option value="">بدون قسط خاص</option>';
                            installments.forEach(installment => {
                                const option = document.createElement('option');
                                option.value = installment.id;
                                option.textContent = `قسط ${installment.id} - ${installment.amount.toLocaleString('fa-IR')} تومان`;
                                installmentSelect.appendChild(option);
                            });
                        });
                } else {
                    customerBalance.innerHTML = '';
                    orderSelect.innerHTML = '<option value="">بدون سفارش خاص</option>';
                    installmentSelect.innerHTML = '<option value="">بدون قسط خاص</option>';
                }
            });

            // Form submission validation
            document.getElementById('payment-form').addEventListener('submit', function(e) {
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

@extends('layouts.sidebar')

@section('title', 'ایجاد قسط جدید')
@section('page-title', 'ایجاد قسط جدید')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ایجاد قسط جدید</h1>
                <p class="text-gray-600 mt-1">تعریف اقساط جدید برای مشتری</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('installments.index') }}"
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
            <form action="{{ route('installments.store') }}" method="POST" id="installment-form">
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
                            @foreach($customers as $customer)
                                <option value="{{ $customer->id }}"
                                    {{ $selectedCustomer && $selectedCustomer->id == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                    @if($customer->company_name)
                                        - {{ $customer->company_name }}
                                    @endif
                                    (موجودی: {{ number_format($customer->balance) }} تومان)
                                </option>
                            @endforeach
                        </select>
                        <div class="mt-2 text-sm text-gray-500" id="customer-balance">
                            @if($selectedCustomer)
                                مانده حساب فعلی:
                                <span class="{{ $selectedCustomer->balance >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                    {{ number_format($selectedCustomer->balance) }} تومان
                                </span>
                            @endif
                        </div>
                    </div>

                    <!-- Order Selection -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            سفارش مرتبط
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="order_id" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                id="order-select">
                            <option value="">انتخاب سفارش</option>
                            @foreach($orders as $order)
                                <option value="{{ $order->id }}">
                                    سفارش {{ $order->order_number }} - {{ number_format($order->final_price) }} تومان
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Installment Details -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            مبلغ قسط (تومان)
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               name="amount"
                               required
                               id="amount-input"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            تاریخ سررسید
                            <span class="text-red-500">*</span>
                        </label>
                        <input type="date" name="due_date" required
                               min="{{ date('Y-m-d') }}"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               id="due-date-input"
                               value="{{ old('due_date') }}">
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            وضعیت قسط
                            <span class="text-red-500">*</span>
                        </label>
                        <select name="status" required
                                class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="unpaid" {{ old('status') == 'unpaid' ? 'selected' : 'selected' }}>پرداخت نشده</option>
                            <option value="partial" {{ old('status') == 'partial' ? 'selected' : '' }}>نیمه پرداخت شده</option>
                            <option value="paid" {{ old('status') == 'paid' ? 'selected' : '' }}>پرداخت شده</option>
                            <option value="overdue" {{ old('status') == 'overdue' ? 'selected' : '' }}>معوقه</option>
                        </select>
                    </div>

                    <!-- Paid Amount -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">مبلغ پرداخت شده (تومان)</label>
                        <input type="number" name="paid_amount" min="0" step="1000"
                               class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all text-left"
                               placeholder="0"
                               value="{{ old('paid_amount', 0) }}"
                               id="paid-amount-input">
                    </div>

                    <!-- Description -->
                    <div class="md:col-span-2">
                        <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات</label>
                        <textarea name="description" rows="4"
                                  class="w-full px-3 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all resize-none"
                                  placeholder="توضیحات مربوط به قسط (اختیاری)">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Installment Summary -->
                <div class="mt-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <h4 class="text-sm font-medium text-blue-800 mb-3">خلاصه قسط</h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 text-sm">
                        <div class="text-center">
                            <p class="text-blue-600 font-medium" id="installment-amount">0 تومان</p>
                            <p class="text-blue-500 text-xs">مبلغ قسط</p>
                        </div>
                        <div class="text-center">
                            <p class="text-green-600 font-medium" id="paid-amount">0 تومان</p>
                            <p class="text-green-500 text-xs">پرداخت شده</p>
                        </div>
                        <div class="text-center">
                            <p class="text-orange-600 font-medium" id="remaining-amount">0 تومان</p>
                            <p class="text-orange-500 text-xs">مانده</p>
                        </div>
                    </div>
                </div>

                <!-- Submit Buttons -->
                <div class="flex gap-3 mt-6 pt-6 border-t border-gray-200">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-8 py-3 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl font-medium">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                        </svg>
                        ایجاد قسط
                    </button>

                    <a href="{{ route('installments.index') }}"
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
            const orderSelect = document.getElementById('order-select');
            const amountInput = document.getElementById('amount-input');
            const paidAmountInput = document.getElementById('paid-amount-input');
            const dueDateInput = document.getElementById('due-date-input');
            const installmentAmount = document.getElementById('installment-amount');
            const paidAmount = document.getElementById('paid-amount');
            const remainingAmount = document.getElementById('remaining-amount');

            // Set minimum due date to today
            dueDateInput.min = new Date().toISOString().split('T')[0];

            // Format amount inputs
            [amountInput, paidAmountInput].forEach(input => {
                input.addEventListener('input', function(e) {
                    // فقط مقدار خام را بگیر
                    updateSummary();
                });
            });

            // Load customer orders when customer changes
            customerSelect.addEventListener('change', function() {
                const customerId = this.value;

                if (customerId) {
                    // در اینجا می‌توانید از AJAX برای دریافت سفارشات مشتری استفاده کنید
                    // فعلاً تمام سفارشات نمایش داده می‌شوند
                    fetch(`/api/customers/${customerId}/orders`)
                        .then(response => response.json())
                        .then(orders => {
                            orderSelect.innerHTML = '<option value="">انتخاب سفارش</option>';
                            orders.forEach(order => {
                                const option = document.createElement('option');
                                option.value = order.id;
                                option.textContent = `سفارش ${order.order_number} - ${order.total_price.toLocaleString('fa-IR')} تومان`;
                                orderSelect.appendChild(option);
                            });
                        })
                        .catch(error => {
                            console.error('Error loading orders:', error);
                        });
                } else {
                    orderSelect.innerHTML = '<option value="">انتخاب سفارش</option>';
                }
            });

            // Update installment summary
            function updateSummary() {
                const amount = parseFloat(amountInput.value) || 0;
                const paid   = parseFloat(paidAmountInput.value) || 0;
                const remaining = amount - paid;

                installmentAmount.textContent = amount.toLocaleString('fa-IR') + ' تومان';
                paidAmount.textContent        = paid.toLocaleString('fa-IR') + ' تومان';
                remainingAmount.textContent   = remaining.toLocaleString('fa-IR') + ' تومان';

                if (remaining <= 0) {
                    remainingAmount.className = 'text-green-600 font-medium';
                } else if (paid > 0) {
                    remainingAmount.className = 'text-orange-600 font-medium';
                } else {
                    remainingAmount.className = 'text-red-600 font-medium';
                }
            }


            // Form validation
            document.getElementById('installment-form').addEventListener('submit', function(e) {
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

                if (!dueDateInput.value) {
                    e.preventDefault();
                    alert('لطفا تاریخ سررسید را انتخاب کنید');
                    dueDateInput.focus();
                    return;
                }
            });

            // Initial summary update
            updateSummary();
        });
    </script>
@endsection

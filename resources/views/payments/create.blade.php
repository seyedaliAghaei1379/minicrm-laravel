@extends('layouts.sidebar')

@section('title', 'ثبت پرداخت جدید')
@section('page-title', 'ثبت پرداخت جدید')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- Header -->
        <div class="flex items-center justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ثبت پرداخت جدید</h1>
                <p class="text-gray-600 mt-1">دریافت وجه از مشتری</p>
            </div>

            <a href="{{ route('payments.index') }}"
               class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                </svg>
                بازگشت
            </a>
        </div>

        <!-- Form Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <form action="{{ route('payments.store') }}" method="POST" id="payment-form">
                @csrf

                <div class="space-y-6">
                    <!-- Customer Selection -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            مشتری <span class="text-red-500">*</span>
                        </label>
                        <select name="customer_id" required
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                id="customer-select">
                            <option value="">انتخاب مشتری</option>
                            @foreach(\App\Models\Customer::orderBy('name')->get() as $customer)
                                <option value="{{ $customer->id }}"
                                        data-balance="{{ $customer->balance }}"
                                    {{ old('customer_id') == $customer->id ? 'selected' : '' }}>
                                    {{ $customer->name }}
                                    @if($customer->company_name)
                                        ({{ $customer->company_name }})
                                    @endif
                                </option>
                            @endforeach
                        </select>

                        <!-- Customer Balance -->
                        <div id="customer-info" class="mt-2 hidden">
                            <div class="bg-blue-50 border border-blue-200 rounded-lg p-3">
                                <div class="flex items-center justify-between">
                                    <span class="text-sm text-gray-600">موجودی حساب:</span>
                                    <span id="balance-display" class="text-lg font-bold"></span>
                                </div>
                            </div>
                        </div>

                        @error('customer_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Amount -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            مبلغ پرداخت (تومان) <span class="text-red-500">*</span>
                        </label>
                        <div class="relative">
                            <input type="text"
                                   name="amount"
                                   required
                                   value="{{ old('amount') }}"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent text-left text-lg font-medium"
                                   placeholder="مثال: 1,000,000"
                                   id="amount-input"
                                   autocomplete="off">
                            <div class="absolute left-3 top-1/2 -translate-y-1/2 text-gray-500 text-sm">
                                تومان
                            </div>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">مبلغ به صورت خودکار فرمت می‌شود</p>
                        @error('amount')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Payment Method -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            روش پرداخت <span class="text-red-500">*</span>
                        </label>
                        <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                            @foreach(\App\Enums\PaymentMethod::cases() as $method)
                                <label class="relative flex items-center justify-center p-4 border-2 rounded-lg cursor-pointer hover:border-blue-500 transition-all"
                                       :class="selectedMethod === '{{ $method->value }}' ? 'border-blue-500 bg-blue-50' : 'border-gray-200'">
                                    <input type="radio"
                                           name="method"
                                           value="{{ $method->value }}"
                                           class="sr-only"
                                           {{ old('method', 'cash') == $method->value ? 'checked' : '' }}
                                           @change="selectedMethod = '{{ $method->value }}'">
                                    <div class="text-center">
                                        <div class="text-2xl mb-1">
                                            @switch($method->value)
                                                @case('cash') 💵 @break
                                                @case('card') 💳 @break
                                                @case('transfer') 🏦 @break
                                                @case('check') 📝 @break
                                                @case('online') 🌐 @break
                                                @default 📋
                                            @endswitch
                                        </div>
                                        <span class="text-sm font-medium">{{ $method->label() }}</span>
                                    </div>
                                </label>
                            @endforeach
                        </div>
                        @error('method')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Order Selection (Optional) -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            سفارش مرتبط (اختیاری)
                        </label>
                        <select name="order_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                id="order-select">
                            <option value="">انتخاب سفارش (در صورت نیاز)</option>
                        </select>
                    </div>

                    <!-- Description -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">
                            توضیحات (اختیاری)
                        </label>
                        <textarea name="description"
                                  rows="3"
                                  class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent resize-none"
                                  placeholder="توضیحات تکمیلی درباره پرداخت...">{{ old('description') }}</textarea>
                    </div>
                </div>

                <!-- Submit -->
                <div class="flex gap-3 mt-8 pt-6 border-t border-gray-200">
                    <button type="submit"
                            class="flex-1 bg-green-500 hover:bg-green-600 text-white px-6 py-3 rounded-lg transition-all font-medium shadow-lg hover:shadow-xl flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        ثبت پرداخت
                    </button>

                    <a href="{{ route('payments.index') }}"
                       class="px-6 py-3 bg-gray-200 hover:bg-gray-300 text-gray-700 rounded-lg transition-all font-medium">
                        انصراف
                    </a>
                </div>
            </form>
        </div>
    </div>

    @push('scripts')
        <script>
            document.addEventListener('DOMContentLoaded', function() {
                const customerSelect = document.getElementById('customer-select');
                const customerInfo = document.getElementById('customer-info');
                const balanceDisplay = document.getElementById('balance-display');
                const amountInput = document.getElementById('amount-input');
                const orderSelect = document.getElementById('order-select');
                const form = document.getElementById('payment-form');

                let selectedMethod = '{{ old('method', 'cash') }}';

                // ==========================================
                // فرمت مبلغ به صورت زنده
                // ==========================================
                amountInput.addEventListener('input', function(e) {
                    let value = e.target.value.replace(/[^\d]/g, '');

                    if (value) {
                        e.target.value = parseInt(value).toLocaleString('en-US');
                    } else {
                        e.target.value = '';
                    }
                });

                // ==========================================
                // انتخاب مشتری
                // ==========================================
                customerSelect.addEventListener('change', function() {
                    const selectedOption = this.options[this.selectedIndex];
                    const balance = parseFloat(selectedOption.dataset.balance || 0);

                    if (this.value) {
                        customerInfo.classList.remove('hidden');

                        const balanceClass = balance >= 0 ? 'text-green-600' : 'text-red-600';
                        balanceDisplay.className = `text-lg font-bold ${balanceClass}`;
                        balanceDisplay.textContent = balance.toLocaleString('en-US') + ' تومان';

                        // بارگذاری سفارشات مشتری
                        loadCustomerOrders(this.value);
                    } else {
                        customerInfo.classList.add('hidden');
                        orderSelect.innerHTML = '<option value="">انتخاب سفارش (در صورت نیاز)</option>';
                    }
                });

                // ==========================================
                // بارگذاری سفارشات مشتری
                // ==========================================
                async function loadCustomerOrders(customerId) {
                    try {
                        const response = await fetch(`/api/customers/${customerId}/orders`);
                        const orders = await response.json();

                        orderSelect.innerHTML = '<option value="">انتخاب سفارش (در صورت نیاز)</option>';

                        orders.forEach(order => {
                            const option = document.createElement('option');
                            option.value = order.id;
                            option.textContent = `${order.order_number} - ${parseFloat(order.final_price).toLocaleString('en-US')} تومان`;
                            orderSelect.appendChild(option);
                        });
                    } catch (error) {
                        console.error('خطا در بارگذاری سفارشات:', error);
                    }
                }

                // ==========================================
                // اعتبارسنجی فرم
                // ==========================================
                form.addEventListener('submit', function(e) {
                    const amount = amountInput.value.replace(/[^\d]/g, '');

                    if (!amount || parseFloat(amount) <= 0) {
                        e.preventDefault();
                        alert('لطفا مبلغ معتبر وارد کنید');
                        amountInput.focus();
                        return false;
                    }

                    if (!customerSelect.value) {
                        e.preventDefault();
                        alert('لطفا مشتری را انتخاب کنید');
                        customerSelect.focus();
                        return false;
                    }

                    // تبدیل مبلغ به عدد خالص قبل از ارسال
                    amountInput.value = amount;
                });

                // اگر مشتری از قبل انتخاب شده (مثلاً از لینک سفارش)
                if (customerSelect.value) {
                    customerSelect.dispatchEvent(new Event('change'));
                }
            });
        </script>
    @endpush

    <style>
        input[type="text"]::placeholder {
            text-align: right;
        }

        #amount-input:focus {
            padding-left: 70px;
        }
    </style>
@endsection

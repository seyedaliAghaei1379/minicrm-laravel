@extends('layouts.sidebar')
@section('title', 'ویرایش سفارش: ' . $order->order_number)
@section('page-title', 'ویرایش سفارش: ' . $order->order_number)
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">ویرایش سفارش {{ $order->order_number }}</h2>
                <p class="text-gray-600 mt-1">اطلاعات سفارش را ویرایش کنید</p>
            </div>
            <div class="flex justify-end">
                <a href="{{ route('orders.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- فرم اصلی -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6">
                <form action="{{ route('orders.update', $order->id) }}" method="POST" id="orderForm">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                        <!-- بخش اصلی -->
                        <div class="lg:col-span-2 space-y-6">
                            <!-- اطلاعات سفارش -->
                            <div class="bg-blue-50 rounded-xl p-5 border border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 mb-3">
                                    اطلاعات سفارش
                                </h3>
                                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-600">شماره سفارش:</span>
                                        <span class="font-mono font-bold text-blue-700">
                                            {{ $order->order_number }}
                                        </span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <span class="text-gray-600">تاریخ:</span>
                                        <span class="font-medium text-gray-800">
                                            {{ \App\Helpers\DateHelper::toJalali($order->created_at, 'Y/m/d H:i') }}
                                        </span>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت انتخاب مشتری -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                    انتخاب مشتری
                                </h3>
                                <div class="space-y-2">
                                    <label for="customer_id" class="block text-sm font-medium text-gray-700">
                                        مشتری <span class="text-red-500">*</span>
                                    </label>
                                    <div class="relative">
                                        <input type="text"
                                               id="customerSearch"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               placeholder="جستجو نام مشتری، شرکت یا شماره تماس..."
                                               value="{{ $order->customer->name }} @if($order->customer->company_name) - {{ $order->customer->company_name }} @endif @if($order->customer->mobile) ({{ $order->customer->mobile }}) @endif">
                                        <select name="customer_id" id="customer_id"
                                                class="hidden w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('customer_id') border-red-500 @enderror"
                                                required>
                                            <option value="">انتخاب مشتری</option>
                                            @foreach($customers as $customer)
                                                <option value="{{ $customer->id }}"
                                                        data-search="{{ $customer->name }} {{ $customer->company_name }} {{ $customer->mobile }} {{ $customer->phone }}"
                                                    {{ old('customer_id', $order->customer_id) == $customer->id ? 'selected' : '' }}>
                                                    {{ $customer->name }}
                                                    @if($customer->company_name) - {{ $customer->company_name }} @endif
                                                    @if($customer->mobile) ({{ $customer->mobile }}) @endif
                                                </option>
                                            @endforeach
                                        </select>
                                        <div id="customerResults" class="hidden absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                                    </div>
                                    @error('customer_id')
                                    <p class="text-red-500 text-xs">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- وضعیت‌های سفارش -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">وضعیت‌های سفارش</h3>
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <div>
                                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                                            وضعیت سفارش <span class="text-red-500">*</span>
                                        </label>
                                        <select name="status" id="status"
                                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('status') border-red-500 @enderror"
                                                required>
                                            <option value="pending" {{ old('status', $order->status) == 'pending' ? 'selected' : '' }}>در انتظار</option>
                                            <option value="confirmed" {{ old('status', $order->status) == 'confirmed' ? 'selected' : '' }}>تایید شده</option>
                                            <option value="processing" {{ old('status', $order->status) == 'processing' ? 'selected' : '' }}>در حال پردازش</option>
                                            <option value="shipped" {{ old('status', $order->status) == 'shipped' ? 'selected' : '' }}>ارسال شده</option>
                                            <option value="delivered" {{ old('status', $order->status) == 'delivered' ? 'selected' : '' }}>تحویل داده شده</option>
                                            <option value="cancelled" {{ old('status', $order->status) == 'cancelled' ? 'selected' : '' }}>لغو شده</option>
                                        </select>
                                        @error('status')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                    <div>
                                        <label for="payment_status" class="block text-sm font-medium text-gray-700 mb-2">
                                            وضعیت پرداخت <span class="text-red-500">*</span>
                                        </label>
                                        <select name="payment_status" id="payment_status"
                                                class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent @error('payment_status') border-red-500 @enderror"
                                                required>
                                            <option value="pending" {{ old('payment_status', $order->payment_status) == 'pending' ? 'selected' : '' }}>در انتظار پرداخت</option>
                                            <option value="paid" {{ old('payment_status', $order->payment_status) == 'paid' ? 'selected' : '' }}>پرداخت شده</option>
                                            <option value="failed" {{ old('payment_status', $order->payment_status) == 'failed' ? 'selected' : '' }}>پرداخت ناموفق</option>
                                            <option value="refunded" {{ old('payment_status', $order->payment_status) == 'refunded' ? 'selected' : '' }}>عودت داده شده</option>
                                        </select>
                                        @error('payment_status')
                                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- کارت آیتم‌های سفارش -->
                            <div class="bg-white rounded-xl border border-gray-200 p-5 shadow-sm">
                                <div class="flex justify-between items-center mb-4">
                                    <h3 class="text-lg font-semibold text-gray-800">
                                        آیتم‌های سفارش
                                    </h3>
                                    <button type="button" id="addItem"
                                            class="bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2 text-sm">
                                        افزودن آیتم
                                    </button>
                                </div>

                                <div id="orderItems" class="space-y-5">
                                    @foreach($order->items as $index => $item)
                                        <div class="order-item bg-gray-50 p-5 rounded-xl border border-gray-200">
                                            <div class="grid grid-cols-1 md:grid-cols-12 gap-4 items-end">
                                                <div class="md:col-span-5">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">محصول</label>
                                                    <div class="relative">
                                                        <input type="text"
                                                               class="product-search w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                               placeholder="جستجو نام محصول یا کد کالا..."
                                                               value="{{ $item->product->name }} ({{ $item->product->sku }}) - موجودی: {{ $item->product->stock_quantity }}">
                                                        <select name="items[{{ $index }}][product_id]"
                                                                class="product-select hidden w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                                required>
                                                            <option value="">انتخاب محصول</option>
                                                            @foreach($products as $product)
                                                                <option value="{{ $product->id }}"
                                                                        data-search="{{ $product->name }} {{ $product->sku }}"
                                                                        data-price="{{ $product->price }}"
                                                                        data-stock="{{ $product->stock_quantity }}"
                                                                        data-sku="{{ $product->sku }}"
                                                                    {{ old("items.$index.product_id", $item->product_id) == $product->id ? 'selected' : '' }}>
                                                                    {{ $product->name }} ({{ $product->sku }}) - موجودی: {{ $product->stock_quantity }}
                                                                </option>
                                                            @endforeach
                                                        </select>
                                                        <div class="product-results hidden absolute z-10 w-full mt-1 bg-white border border-gray-300 rounded-lg shadow-lg max-h-60 overflow-y-auto"></div>
                                                    </div>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">تعداد</label>
                                                    <input type="number" name="items[{{ $index }}][quantity]"
                                                           class="quantity-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                           min="1" value="{{ old("items.$index.quantity", $item->quantity) }}" required>
                                                    <div class="stock-info text-xs mt-1 text-green-600">
                                                        موجودی: {{ $item->product->stock_quantity }} عدد
                                                    </div>
                                                </div>
                                                <div class="md:col-span-3">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">قیمت واحد (تومان)</label>
                                                    <input type="number" name="items[{{ $index }}][unit_price]"
                                                           class="price-input w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                           step="0.01" min="0" value="{{ old("items.$index.unit_price", $item->unit_price) }}" required>
                                                </div>
                                                <div class="md:col-span-2">
                                                    <label class="block text-sm font-medium text-gray-700 mb-2">قیمت کل</label>
                                                    <div class="total-price w-full px-4 py-2.5 bg-blue-50 rounded-lg text-sm font-bold text-blue-700 text-center">
                                                        {{ number_format($item->total_price) }} تومان
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="mt-3 flex justify-end">
                                                <button type="button" class="remove-item text-red-500 hover:text-red-700 text-sm font-medium">
                                                    حذف آیتم
                                                </button>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <!-- کارت محاسبات مالی -->
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                <h3 class="text-lg font-semibold text-gray-800 mb-4">
                                    محاسبات مالی
                                </h3>
                                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                                    <div>
                                        <label for="discount_percent" class="block text-sm font-medium text-gray-700 mb-2">تخفیف (%)</label>
                                        <input type="number" id="discount_percent"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               min="0" max="100" step="0.1" value="{{ number_format($order->discount / $order->total_price * 100, 1) }}">
                                        <input type="hidden" id="discount" name="discount" value="{{ $order->discount }}">
                                        <div class="text-xs text-gray-500 mt-1" id="discount-amount">{{ number_format($order->discount) }} تومان</div>
                                    </div>
                                    <div>
                                        <label for="tax_percent" class="block text-sm font-medium text-gray-700 mb-2">مالیات (%)</label>
                                        <input type="number" id="tax_percent"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               min="0" max="100" step="0.1" value="{{ number_format($order->tax / $order->total_price * 100, 1) }}">
                                        <input type="hidden" id="tax" name="tax" value="{{ $order->tax }}">
                                        <div class="text-xs text-gray-500 mt-1" id="tax-amount">{{ number_format($order->tax) }} تومان</div>
                                    </div>
                                    <div>
                                        <label for="shipping_cost" class="block text-sm font-medium text-gray-700 mb-2">هزینه ارسال (تومان)</label>
                                        <input type="number" id="shipping_cost" name="shipping_cost"
                                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                               step="0.01" min="0" value="{{ old('shipping_cost', $order->shipping_cost) }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- سایدبار -->
                        <div class="space-y-6">
                            <!-- کارت خلاصه سفارش -->
                            <div class="bg-green-50 p-5 rounded-xl border border-green-200">
                                <h3 class="text-lg font-semibold text-green-800 mb-4">
                                    خلاصه سفارش
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">جمع محصولات:</span>
                                        <span id="subtotal" class="font-bold text-gray-800">{{ number_format($order->total_price) }} تومان</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">هزینه ارسال:</span>
                                        <span id="shipping-display" class="font-medium text-gray-800">{{ number_format($order->shipping_cost) }} تومان</span>
                                    </div>
                                    <div class="flex justify-between border-t border-gray-300 pt-2">
                                        <span class="text-gray-700">جمع پایه:</span>
                                        <span id="base-total" class="font-bold text-blue-600">{{ number_format($order->total_price + $order->shipping_cost) }} تومان</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">مالیات:</span>
                                        <span id="tax-display" class="font-medium text-gray-800">{{ number_format($order->tax) }} تومان ({{ number_format($order->tax / $order->total_price * 100, 1) }}%)</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700">تخفیف:</span>
                                        <span id="discount-display" class="font-medium text-red-600">{{ number_format($order->discount) }} تومان ({{ number_format($order->discount / $order->total_price * 100, 1) }}%)</span>
                                    </div>
                                    <div class="flex justify-between border-t border-green-300 pt-3 font-bold text-lg bg-green-100 -mx-3 -mb-3 px-3 py-3 rounded-b-xl">
                                        <span class="text-green-800">مبلغ نهایی:</span>
                                        <span id="final-price" class="text-green-600">{{ number_format($order->final_price) }} تومان</span>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت اطلاعات پرداخت -->
                            <div class="bg-blue-50 p-5 rounded-xl border border-blue-200">
                                <h3 class="text-lg font-semibold text-blue-800 mb-4">
                                    اطلاعات پرداخت
                                </h3>
                                <div>
                                    <label for="payment_method" class="block text-sm font-medium text-gray-700 mb-2">روش پرداخت</label>
                                    <select name="payment_method" id="payment_method"
                                            class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                        <option value="">انتخاب روش پرداخت</option>
                                        @foreach($paymentMethods as $method)
                                            <option value="{{ $method }}" {{ old('payment_method', $order->payment_method) == $method ? 'selected' : '' }}>
                                                {{ $method }}
                                            </option>
                                        @endforeach
                                    </select>
                                </div>
                            </div>

                            <!-- کارت آدرس‌ها -->
                            <div class="bg-purple-50 p-5 rounded-xl border border-purple-200">
                                <h3 class="text-lg font-semibold text-purple-800 mb-4">
                                    آدرس‌ها
                                </h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="shipping_address" class="block text-sm font-medium text-gray-700 mb-2">آدرس ارسال</label>
                                        <textarea name="shipping_address" id="shipping_address"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3">{{ old('shipping_address', $order->shipping_address) }}</textarea>
                                    </div>
                                    <div>
                                        <label for="billing_address" class="block text-sm font-medium text-gray-700 mb-2">آدرس صورتحساب</label>
                                        <textarea name="billing_address" id="billing_address"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3">{{ old('billing_address', $order->billing_address) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت یادداشت‌ها -->
                            <div class="bg-yellow-50 p-5 rounded-xl border border-yellow-200">
                                <h3 class="text-lg font-semibold text-yellow-800 mb-4">
                                    یادداشت‌ها
                                </h3>
                                <div class="space-y-4">
                                    <div>
                                        <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت داخلی</label>
                                        <textarea name="notes" id="notes"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3">{{ old('notes', $order->notes) }}</textarea>
                                    </div>
                                    <div>
                                        <label for="customer_notes" class="block text-sm font-medium text-gray-700 mb-2">یادداشت برای مشتری</label>
                                        <textarea name="customer_notes" id="customer_notes"
                                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                                  rows="3">{{ old('customer_notes', $order->customer_notes) }}</textarea>
                                    </div>
                                </div>
                            </div>

                            <!-- کارت دکمه‌های اقدام -->
                            <div class="bg-gray-50 p-5 rounded-xl border border-gray-200">
                                <div class="space-y-3">
                                    <button type="submit"
                                            class="w-full bg-blue-500 hover:bg-blue-600 text-white font-medium py-3 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                        بروزرسانی سفارش
                                    </button>
                                    <a href="{{ route('orders.index') }}"
                                       class="w-full bg-gray-500 hover:bg-gray-600 text-white font-medium py-3 px-4 rounded-lg block text-center transition-all shadow-md hover:shadow-lg">
                                        انصراف
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let itemCount = {{ count($order->items) }};

            // تمام کدهای JavaScript از صفحه create کپی می‌شوند...
            // جستجوی مشتری
            const customerSearch = document.getElementById('customerSearch');
            const customerSelect = document.getElementById('customer_id');
            const customerResults = document.getElementById('customerResults');

            customerSearch.addEventListener('input', function() {
                const searchTerm = this.value.toLowerCase();
                const options = customerSelect.querySelectorAll('option');

                customerResults.innerHTML = '';

                if (searchTerm.length > 1) {
                    let hasResults = false;

                    options.forEach(option => {
                        if (option.value && option.getAttribute('data-search').toLowerCase().includes(searchTerm)) {
                            const div = document.createElement('div');
                            div.className = 'px-4 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100';
                            div.textContent = option.textContent;
                            div.addEventListener('click', function() {
                                customerSelect.value = option.value;
                                customerSearch.value = option.textContent;
                                customerResults.classList.add('hidden');
                            });
                            customerResults.appendChild(div);
                            hasResults = true;
                        }
                    });

                    if (hasResults) {
                        customerResults.classList.remove('hidden');
                    } else {
                        customerResults.classList.add('hidden');
                    }
                } else {
                    customerResults.classList.add('hidden');
                }
            });

            document.addEventListener('click', function(e) {
                if (!customerSearch.contains(e.target) && !customerResults.contains(e.target)) {
                    customerResults.classList.add('hidden');
                }
            });

            // تابع جستجوی محصول (کاملاً مشابه create)
            function initProductSearch(productSearch, productSelect, productResults) {
                productSearch.addEventListener('input', function() {
                    const searchTerm = this.value.toLowerCase();
                    const options = productSelect.querySelectorAll('option');

                    productResults.innerHTML = '';

                    if (searchTerm.length > 1) {
                        let hasResults = false;

                        options.forEach(option => {
                            if (option.value && option.getAttribute('data-search').toLowerCase().includes(searchTerm)) {
                                const div = document.createElement('div');
                                div.className = 'px-4 py-2 hover:bg-blue-50 cursor-pointer border-b border-gray-100';
                                div.textContent = option.textContent;
                                div.addEventListener('click', function() {
                                    productSelect.value = option.value;
                                    productSearch.value = option.textContent;
                                    productResults.classList.add('hidden');

                                    const price = option.getAttribute('data-price');
                                    const stock = option.getAttribute('data-stock');
                                    const item = productSearch.closest('.order-item');

                                    if (price) {
                                        item.querySelector('.price-input').value = price;
                                    }

                                    const stockInfo = item.querySelector('.stock-info');
                                    if (stock) {
                                        stockInfo.textContent = `موجودی: ${stock} عدد`;
                                        stockInfo.className = `stock-info text-xs mt-1 ${stock > 0 ? 'text-green-600' : 'text-red-600'}`;
                                    }

                                    calculateItemTotal(item);
                                    calculateTotals();
                                });
                                productResults.appendChild(div);
                                hasResults = true;
                            }
                        });

                        if (hasResults) {
                            productResults.classList.remove('hidden');
                        } else {
                            productResults.classList.add('hidden');
                        }
                    } else {
                        productResults.classList.add('hidden');
                    }
                });

                document.addEventListener('click', function(e) {
                    if (!productSearch.contains(e.target) && !productResults.contains(e.target)) {
                        productResults.classList.add('hidden');
                    }
                });
            }

            // مقداردهی اولیه برای آیتم‌های موجود
            document.querySelectorAll('.order-item').forEach(item => {
                const productSearch = item.querySelector('.product-search');
                const productSelect = item.querySelector('.product-select');
                const productResults = item.querySelector('.product-results');
                initProductSearch(productSearch, productSelect, productResults);
            });

            // افزودن آیتم جدید
            document.getElementById('addItem').addEventListener('click', function() {
                const template = document.querySelector('.order-item');
                const newItem = template.cloneNode(true);

                newItem.querySelectorAll('input, select').forEach(input => {
                    const name = input.getAttribute('name');
                    if (name) {
                        input.setAttribute('name', name.replace(/\[\d+\]/, `[${itemCount}]`));
                    }
                    if (input.classList.contains('quantity-input')) input.value = '1';
                    if (input.classList.contains('price-input')) input.value = '';
                    if (input.classList.contains('product-search')) input.value = '';
                    if (input.classList.contains('product-select')) input.value = '';
                });

                newItem.querySelector('.total-price').textContent = '0 تومان';
                newItem.querySelector('.stock-info').textContent = '';
                newItem.querySelector('.stock-info').className = 'stock-info text-xs mt-1';

                const productSearch = newItem.querySelector('.product-search');
                const productSelect = newItem.querySelector('.product-select');
                const productResults = newItem.querySelector('.product-results');
                initProductSearch(productSearch, productSelect, productResults);

                document.getElementById('orderItems').appendChild(newItem);
                itemCount++;
            });

            // حذف آیتم
            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-item')) {
                    if (document.querySelectorAll('.order-item').length > 1) {
                        e.target.closest('.order-item').remove();
                        calculateTotals();
                    }
                }
            });

            // محاسبه قیمت کل آیتم
            document.addEventListener('input', function(e) {
                if (e.target.classList.contains('quantity-input') ||
                    e.target.classList.contains('price-input') ||
                    e.target.id === 'discount_percent' ||
                    e.target.id === 'tax_percent') {
                    const item = e.target.closest('.order-item');
                    if (item) calculateItemTotal(item);
                    calculateTotals();
                }
            });

            function calculateItemTotal(item) {
                const qty = parseFloat(item.querySelector('.quantity-input').value) || 0;
                const price = parseFloat(item.querySelector('.price-input').value) || 0;
                const total = qty * price;
                item.querySelector('.total-price').textContent = total.toLocaleString() + ' تومان';
            }

            function calculatePercentages() {
                const subtotal = parseFloat(document.getElementById('subtotal').textContent.replace(/[^\d.]/g, '')) || 0;
                const discountPercent = parseFloat(document.getElementById('discount_percent').value) || 0;
                const taxPercent = parseFloat(document.getElementById('tax_percent').value) || 0;

                const discountAmount = (subtotal * discountPercent) / 100;
                const taxAmount = (subtotal * taxPercent) / 100;

                document.getElementById('discount').value = discountAmount;
                document.getElementById('tax').value = taxAmount;
                document.getElementById('discount-amount').textContent = discountAmount.toLocaleString() + ' تومان';
                document.getElementById('tax-amount').textContent = taxAmount.toLocaleString() + ' تومان';

                return { discountAmount, taxAmount };
            }

            function calculateTotals() {
                let subtotal = 0;
                document.querySelectorAll('.order-item').forEach(item => {
                    const qty = parseFloat(item.querySelector('.quantity-input').value) || 0;
                    const price = parseFloat(item.querySelector('.price-input').value) || 0;
                    subtotal += qty * price;
                });

                const shipping = parseFloat(document.getElementById('shipping_cost').value) || 0;
                const baseTotal = subtotal + shipping;

                const { discountAmount, taxAmount } = calculatePercentages();

                const final = (baseTotal * (1 + (parseFloat(document.getElementById('tax_percent').value) || 0) / 100)) - discountAmount;

                document.getElementById('subtotal').textContent = subtotal.toLocaleString() + ' تومان';
                document.getElementById('shipping-display').textContent = shipping.toLocaleString() + ' تومان';
                document.getElementById('base-total').textContent = baseTotal.toLocaleString() + ' تومان';
                document.getElementById('tax-display').textContent = taxAmount.toLocaleString() + ' تومان (' + (document.getElementById('tax_percent').value || 0) + '%)';
                document.getElementById('discount-display').textContent = discountAmount.toLocaleString() + ' تومان (' + (document.getElementById('discount_percent').value || 0) + '%)';
                document.getElementById('final-price').textContent = final.toLocaleString() + ' تومان';
            }

            ['discount_percent', 'tax_percent', 'shipping_cost'].forEach(id => {
                document.getElementById(id).addEventListener('input', calculateTotals);
            });

            // محاسبه اولیه
            calculateTotals();
        });
    </script>
@endsection

@extends('layouts.sidebar')

@section('title', 'ثبت ارسال سفارش')
@section('page-title', 'ثبت ارسال سفارش')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ثبت ارسال سفارش</h1>
                <p class="text-gray-600 mt-1">شماره سفارش: #{{ $order->order_number }}</p>
            </div>

            <div class="flex gap-3">
                <a href="{{ route('warehouse.orders') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- Order Information -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="space-y-2">
                    <p class="text-sm text-gray-600">مشتری</p>
                    <p class="font-semibold text-gray-800">{{ $order->customer->name }}</p>
                    @if($order->customer->company_name)
                        <p class="text-sm text-gray-600">{{ $order->customer->company_name }}</p>
                    @endif
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">آدرس ارسال</p>
                    <p class="font-semibold text-gray-800 text-sm">{{ $order->shipping_address ?? 'ثبت نشده' }}</p>
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">مبلغ سفارش</p>
                    <p class="font-semibold text-green-600">{{ number_format($order->final_price) }} تومان</p>
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">تاریخ آماده‌سازی</p>
                    <p class="font-semibold text-gray-800">
                        @if($order->prepared_at)
                            {{ \Morilog\Jalali\Jalalian::fromCarbon($order->prepared_at)->format('Y/m/d H:i') }}
                        @else
                            ثبت نشده
                        @endif
                    </p>
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">تاریخ آماده ارسال</p>
                    <p class="font-semibold text-gray-800">
                        @if($order->ready_at)
                            {{ \Morilog\Jalali\Jalalian::fromCarbon($order->ready_at)->format('Y/m/d H:i') }}
                        @else
                            ثبت نشده
                        @endif
                    </p>
                </div>

                <div class="space-y-2">
                    <p class="text-sm text-gray-600">انبار مبدا</p>
                    <p class="font-semibold text-gray-800">{{ $order->warehouse->name }}</p>
                </div>
            </div>

            @if($order->warehouse_notes)
                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm font-medium text-blue-800">یادداشت انبار:</p>
                    <p class="text-sm text-blue-700 mt-1">{{ $order->warehouse_notes }}</p>
                </div>
            @endif
        </div>

        <!-- Order Items Summary -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">اقلام سفارش</h3>
                <p class="text-sm text-gray-600 mt-1">محصولاتی که ارسال خواهند شد</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تعداد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">قیمت واحد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">جمع</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $item)
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                        </svg>
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $item->product->name }}</div>
                                        <div class="text-sm text-gray-500">SKU: {{ $item->product->sku }}</div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($item->quantity) }} عدد
                                    </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm text-gray-900">
                                        {{ number_format($item->unit_price) }} تومان
                                    </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="text-sm font-medium text-gray-900">
                                        {{ number_format($item->total_price) }} تومان
                                    </span>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                    <tfoot>
                    <tr class="bg-gray-50">
                        <td colspan="3" class="px-4 py-3 text-left text-sm font-medium text-gray-900">جمع کل:</td>
                        <td class="px-4 py-3 text-left text-sm font-bold text-gray-900">
                            {{ number_format($order->final_price) }} تومان
                        </td>
                    </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <!-- Shipping Information Form -->
        <form action="{{ route('orders.ship', $order->id) }}" method="POST" class="bg-white rounded-xl shadow-lg p-6">
            @csrf

            <div class="space-y-6">
                <h3 class="text-lg font-semibold text-gray-800">اطلاعات ارسال</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- Shipping Company -->
                    <div>
                        <label for="shipping_company" class="block text-sm font-medium text-gray-700 mb-2">
                            شرکت حمل‌ونقل <span class="text-red-500">*</span>
                        </label>
                        <select name="shipping_company"
                                id="shipping_company"
                                required
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">انتخاب شرکت حمل‌ونقل</option>
                            @foreach($shippingCompanies as $company)
                                <option value="{{ $company }}" {{ old('shipping_company') == $company ? 'selected' : '' }}>
                                    {{ $company }}
                                </option>
                            @endforeach
                        </select>
                        @error('shipping_company')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Tracking Number -->
                    <div>
                        <label for="tracking_number" class="block text-sm font-medium text-gray-700 mb-2">
                            شماره پیگیری (کد رهگیری)
                        </label>
                        <input type="text"
                               name="tracking_number"
                               id="tracking_number"
                               value="{{ old('tracking_number') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="مثال: 1234567890">
                        @error('tracking_number')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Shipping Cost -->
                    <div>
                        <label for="shipping_cost" class="block text-sm font-medium text-gray-700 mb-2">
                            هزینه ارسال (تومان)
                        </label>
                        <input type="number"
                               name="shipping_cost"
                               id="shipping_cost"
                               value="{{ old('shipping_cost', $order->shipping_cost) }}"
                               min="0"
                               step="1000"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="0">
                        @error('shipping_cost')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- Estimated Delivery Date -->
                    <div>
                        <label for="estimated_delivery_date" class="block text-sm font-medium text-gray-700 mb-2">
                            تاریخ تخمینی تحویل
                        </label>
                        <input type="date"
                               name="estimated_delivery_date"
                               id="estimated_delivery_date"
                               value="{{ old('estimated_delivery_date') }}"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                        @error('estimated_delivery_date')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Custom Shipping Company (if "سایر" is selected) -->
                <div id="custom_shipping_container" class="hidden">
                    <label for="custom_shipping_company" class="block text-sm font-medium text-gray-700 mb-2">
                        نام شرکت حمل‌ونقل
                    </label>
                    <input type="text"
                           name="custom_shipping_company"
                           id="custom_shipping_company"
                           value="{{ old('custom_shipping_company') }}"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="نام شرکت حمل‌ونقل را وارد کنید">
                </div>

                <!-- Shipping Notes -->
                <div>
                    <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                        یادداشت ارسال (اختیاری)
                    </label>
                    <textarea name="notes"
                              id="notes"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="یادداشت‌های مربوط به ارسال...">{{ old('notes') }}</textarea>
                    @error('notes')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Shipping Checklist -->
                <div class="bg-blue-50 border border-blue-200 rounded-lg p-4">
                    <h4 class="text-sm font-medium text-blue-800 mb-3">چک‌لیست قبل از ارسال</h4>
                    <div class="space-y-2">
                        <label class="flex items-center gap-3">
                            <input type="checkbox"
                                   name="check_packaging"
                                   value="1"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                {{ old('check_packaging') ? 'checked' : '' }}>
                            <span class="text-sm text-blue-700">بسته‌بندی به درستی انجام شده است</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox"
                                   name="check_address"
                                   value="1"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                {{ old('check_address') ? 'checked' : '' }}>
                            <span class="text-sm text-blue-700">آدرس مشتری صحیح است</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox"
                                   name="check_documents"
                                   value="1"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                {{ old('check_documents') ? 'checked' : '' }}>
                            <span class="text-sm text-blue-700">مستندات لازم در بسته موجود است</span>
                        </label>
                        <label class="flex items-center gap-3">
                            <input type="checkbox"
                                   name="check_insurance"
                                   value="1"
                                   class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500"
                                {{ old('check_insurance') ? 'checked' : '' }}>
                            <span class="text-sm text-blue-700">در صورت نیاز، بیمه ارسال فعال شده است</span>
                        </label>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-3 pt-4">
                    <a href="{{ route('warehouse.orders') }}"
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all text-center">
                        انصراف
                    </a>

                    <button type="submit"
                            class="flex-1 bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                        </svg>
                        ثبت ارسال سفارش
                    </button>
                </div>
            </div>
        </form>

        <!-- Important Notes -->
        <div class="bg-yellow-50 border border-yellow-200 rounded-xl p-6">
            <div class="flex items-start gap-3">
                <svg class="w-6 h-6 text-yellow-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                </svg>
                <div>
                    <h4 class="text-lg font-semibold text-yellow-800">نکات مهم قبل از ارسال</h4>
                    <ul class="text-yellow-700 mt-2 space-y-1 list-disc list-inside text-sm">
                        <li>از صحت آدرس تحویل اطمینان حاصل کنید</li>
                        <li>شماره تماس مشتری را برای راننده ارسال کنید</li>
                        <li>در صورت نیاز به بیمه، هزینه آن را محاسبه و ثبت کنید</li>
                        <li>کد رهگیری را حتما به مشتری اطلاع دهید</li>
                        <li>از سالم بودن بسته‌بندی اطمینان حاصل کنید</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const shippingCompanySelect = document.getElementById('shipping_company');
            const customShippingContainer = document.getElementById('custom_shipping_container');

            // Show/hide custom shipping company input
            shippingCompanySelect.addEventListener('change', function() {
                if (this.value === 'سایر') {
                    customShippingContainer.classList.remove('hidden');
                    // Make custom shipping company required
                    document.getElementById('custom_shipping_company').setAttribute('required', 'required');
                } else {
                    customShippingContainer.classList.add('hidden');
                    // Remove required attribute
                    document.getElementById('custom_shipping_company').removeAttribute('required');
                }
            });

            // Initialize on page load
            if (shippingCompanySelect.value === 'سایر') {
                customShippingContainer.classList.remove('hidden');
                document.getElementById('custom_shipping_company').setAttribute('required', 'required');
            }

            // Set default estimated delivery date (3 days from now)
            const today = new Date();
            const estimatedDate = new Date(today);
            estimatedDate.setDate(today.getDate() + 3);

            const formattedDate = estimatedDate.toISOString().split('T')[0];
            if (!document.getElementById('estimated_delivery_date').value) {
                document.getElementById('estimated_delivery_date').value = formattedDate;
            }

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const shippingCompany = document.getElementById('shipping_company').value;
                if (!shippingCompany) {
                    e.preventDefault();
                    alert('لطفا شرکت حمل‌ونقل را انتخاب کنید.');
                    return false;
                }

                if (shippingCompany === 'سایر') {
                    const customCompany = document.getElementById('custom_shipping_company').value;
                    if (!customCompany.trim()) {
                        e.preventDefault();
                        alert('لطفا نام شرکت حمل‌ونقل را وارد کنید.');
                        return false;
                    }
                }

                // Confirm before submission
                if (!confirm('آیا از ثبت ارسال این سفارش اطمینان دارید؟ این عمل قابل بازگشت نیست.')) {
                    e.preventDefault();
                    return false;
                }
            });
        });
    </script>
@endsection

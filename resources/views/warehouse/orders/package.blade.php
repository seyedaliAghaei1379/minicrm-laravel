@extends('layouts.sidebar')

@section('title', 'بسته‌بندی سفارش')
@section('page-title', 'بسته‌بندی سفارش')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">بسته‌بندی سفارش</h1>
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
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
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
                    <p class="text-sm text-gray-600">تاریخ شروع آماده‌سازی</p>
                    <p class="font-semibold text-gray-800">
                        @if($order->prepared_at)
                            {{ \Morilog\Jalali\Jalalian::fromCarbon($order->prepared_at)->format('Y/m/d H:i') }}
                        @else
                            ثبت نشده
                        @endif
                    </p>
                </div>
            </div>

            @if($order->warehouse_notes)
                <div class="mt-4 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                    <p class="text-sm font-medium text-blue-800">یادداشت انبار:</p>
                    <p class="text-sm text-blue-700 mt-1">{{ $order->warehouse_notes }}</p>
                </div>
            @endif
        </div>

        <!-- Packaging Checklist -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">چک‌لیست بسته‌بندی</h3>

            <div class="space-y-4">
                <!-- Order Items Check -->
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <input type="checkbox" id="check_items" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="check_items" class="text-sm font-medium text-gray-700">بررسی اقلام سفارش</label>
                            <p class="text-sm text-gray-500 mt-1">مطمئن شوید تمام اقلام سفارش حاضر و صحیح هستند</p>
                        </div>
                    </div>
                    <div class="text-left">
                        <span class="text-xs text-gray-500">{{ $order->items->count() }} قلم</span>
                    </div>
                </div>

                <!-- Quality Check -->
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <input type="checkbox" id="check_quality" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="check_quality" class="text-sm font-medium text-gray-700">کنترل کیفیت</label>
                            <p class="text-sm text-gray-500 mt-1">بررسی سلامت و کیفیت محصولات</p>
                        </div>
                    </div>
                </div>

                <!-- Packaging Materials -->
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <input type="checkbox" id="check_packaging" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="check_packaging" class="text-sm font-medium text-gray-700">مواد بسته‌بندی</label>
                            <p class="text-sm text-gray-500 mt-1">جعبه، بسته‌بندی حفاظتی، برچسب و ...</p>
                        </div>
                    </div>
                </div>

                <!-- Documentation -->
                <div class="flex items-center justify-between p-4 border border-gray-200 rounded-lg">
                    <div class="flex items-center gap-3">
                        <div class="flex-shrink-0">
                            <input type="checkbox" id="check_documents" class="w-4 h-4 text-blue-600 border-gray-300 rounded focus:ring-blue-500">
                        </div>
                        <div>
                            <label for="check_documents" class="text-sm font-medium text-gray-700">مستندات</label>
                            <p class="text-sm text-gray-500 mt-1">فاکتور، راهنما، گارانتی و ...</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Items for Packaging -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">لیست اقلام برای بسته‌بندی</h3>
                <p class="text-sm text-gray-600 mt-1">بررسی نهایی قبل از بسته‌بندی</p>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصول</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تعداد</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">یادداشت</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @foreach($order->items as $index => $item)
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
                                <select name="item_status[{{ $item->id }}]"
                                        class="text-sm border border-gray-300 rounded-lg px-3 py-1 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                    <option value="ready">آماده</option>
                                    <option value="damaged">آسیب دیده</option>
                                    <option value="missing">مفقود</option>
                                    <option value="replaced">تعویض شده</option>
                                </select>
                            </td>
                            <td class="px-4 py-4">
                                <input type="text"
                                       name="item_notes[{{ $item->id }}]"
                                       placeholder="یادداشت (اختیاری)"
                                       class="w-full text-sm border border-gray-300 rounded-lg px-3 py-1 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- Package Information -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات بسته</h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <div>
                    <label for="package_weight" class="block text-sm font-medium text-gray-700 mb-2">
                        وزن بسته (کیلوگرم)
                    </label>
                    <input type="number"
                           step="0.1"
                           min="0.1"
                           name="package_weight"
                           id="package_weight"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="0.0"
                           value="{{ old('package_weight') }}">
                </div>

                <div>
                    <label for="package_dimensions" class="block text-sm font-medium text-gray-700 mb-2">
                        ابعاد بسته (سانتی‌متر)
                    </label>
                    <input type="text"
                           name="package_dimensions"
                           id="package_dimensions"
                           class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                           placeholder="طول × عرض × ارتفاع"
                           value="{{ old('package_dimensions') }}">
                </div>

                <div class="md:col-span-2">
                    <label for="packaging_notes" class="block text-sm font-medium text-gray-700 mb-2">
                        یادداشت بسته‌بندی (اختیاری)
                    </label>
                    <textarea name="packaging_notes"
                              id="packaging_notes"
                              rows="3"
                              class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                              placeholder="یادداشت‌های مربوط به بسته‌بندی...">{{ old('packaging_notes') }}</textarea>
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="flex gap-3">
            <a href="{{ route('warehouse.orders') }}"
               class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all text-center">
                انصراف
            </a>

            <form action="{{ route('orders.mark-ready', $order->id) }}" method="POST" class="flex-1">
                @csrf
                <button type="submit"
                        class="w-full bg-green-500 hover:bg-green-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2"
                        onclick="return confirm('آیا از تکمیل بسته‌بندی و آماده بودن سفارش برای ارسال اطمینان دارید؟')">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                    </svg>
                    تکمیل بسته‌بندی و آماده ارسال
                </button>
            </form>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Validate all checkboxes are checked before allowing submission
            const submitButton = document.querySelector('button[type="submit"]');
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');

            function validateCheckboxes() {
                const allChecked = Array.from(checkboxes).every(checkbox => checkbox.checked);
                // submitButton.disabled = !allChecked;
            }

            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', validateCheckboxes);
            });

            // Initialize validation
            validateCheckboxes();
        });
    </script>
@endsection

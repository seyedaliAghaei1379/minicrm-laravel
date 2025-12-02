@extends('layouts.sidebar')

@section('title', 'بارنامه')
@section('page-title', 'بارنامه و لیست بسته‌بندی')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه‌های اکشن -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">بارنامه و لیست بسته‌بندی</h2>
                <p class="text-gray-600 mt-1">بارنامه سفارش #{{ $order->order_number }}</p>
            </div>
            <div class="flex justify-end gap-2 flex-wrap">
                <button onclick="printPackingSlip()"
                        class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"/>
                    </svg>
                    چاپ بارنامه
                </button>
                <button onclick="generatePackingList()"
                        class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-4l-4 4m0 0l-4-4m4 4V4"/>
                    </svg>
                    دانلود لیست
                </button>
                @if($order->warehouse_status === 'preparing')
                    <button onclick="markAsReady()"
                            class="bg-purple-500 hover:bg-purple-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                        </svg>
                        علامت‌گذاری آماده
                    </button>
                @endif
                <a href="{{ route('orders.show', $order) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- اطلاعات کلی سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6">
                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-blue-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">شماره سفارش</p>
                            <p class="text-lg font-semibold">{{ $order->order_number }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-green-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">مشتری</p>
                            <p class="text-lg font-semibold">{{ $order->customer->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-purple-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">انبار</p>
                            <p class="text-lg font-semibold">{{ $order->warehouse->name }}</p>
                        </div>
                    </div>
                </div>

                <div class="space-y-2">
                    <div class="flex items-center gap-3">
                        <div class="w-10 h-10 bg-orange-100 rounded-full flex items-center justify-center">
                            <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </div>
                        <div>
                            <p class="text-sm text-gray-500">وضعیت انبار</p>
                            <p class="text-lg font-semibold text-{{ $order->warehouse_status === 'ready_to_ship' ? 'green' : 'orange' }}-600">
                                {{ $order->warehouse_status_label }}
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- اطلاعات بسته‌بندی -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6 mb-6">
            <!-- اطلاعات مشتری برای ارسال -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                    اطلاعات ارسال
                </h3>

                <div class="space-y-3">
                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                        <div>
                            <p class="font-medium">{{ $order->customer->name }}</p>
                            <p class="text-sm text-gray-500">{{ $order->customer->type }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                        </svg>
                        <div>
                            <p class="text-gray-700">{{ $order->customer->phone }}</p>
                            <p class="text-sm text-gray-500">{{ $order->customer->mobile }}</p>
                        </div>
                    </div>

                    <div class="flex items-start gap-3">
                        <svg class="w-5 h-5 text-gray-400 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                        <div>
                            <p class="text-gray-700">{{ $order->shipping_address ?? $order->customer->address }}</p>
                            <p class="text-sm text-gray-500">
                                {{ $order->customer->city }} - کدپستی: {{ $order->customer->postal_code }}
                            </p>
                        </div>
                    </div>

                    @if($order->customer_notes)
                        <div class="mt-4 p-3 bg-yellow-50 rounded-lg border border-yellow-200">
                            <div class="flex items-start gap-2">
                                <svg class="w-5 h-5 text-yellow-600 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                <div>
                                    <p class="text-sm font-medium text-yellow-800">یادداشت مشتری</p>
                                    <p class="text-sm text-yellow-700 mt-1">{{ $order->customer_notes }}</p>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>

            <!-- اطلاعات بسته‌بندی -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    مشخصات بسته
                </h3>

                <div class="space-y-4">
                    <div class="grid grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">تعداد کل آیتم‌ها</label>
                            <p class="text-lg font-semibold">{{ $order->items->count() }}</p>
                        </div>
                        <div>
                            <label class="block text-sm text-gray-500 mb-1">تعداد کل واحدها</label>
                            <p class="text-lg font-semibold">{{ number_format($order->items->sum('quantity')) }}</p>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500 mb-2">وزن تخمینی</label>
                        <div class="flex items-center gap-4">
                            <div class="flex-1">
                                <input type="number" id="estimated_weight"
                                       class="w-full px-3 py-2 border border-gray-300 rounded-lg"
                                       value="{{ $order->items->sum(function($item) { return $item->quantity * ($item->product->weight ?? 0); }) }}">
                            </div>
                            <span class="text-gray-500">کیلوگرم</span>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500 mb-2">ابعاد بسته (سانتی‌متر)</label>
                        <div class="grid grid-cols-3 gap-2">
                            <input type="number" id="package_length" placeholder="طول"
                                   class="px-3 py-2 border border-gray-300 rounded-lg text-center">
                            <input type="number" id="package_width" placeholder="عرض"
                                   class="px-3 py-2 border border-gray-300 rounded-lg text-center">
                            <input type="number" id="package_height" placeholder="ارتفاع"
                                   class="px-3 py-2 border border-gray-300 rounded-lg text-center">
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500 mb-2">نوع بسته‌بندی</label>
                        <select id="packaging_type" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="box">جعبه مقوایی</option>
                            <option value="envelope">پاکت پستی</option>
                            <option value="pallet">پالت</option>
                            <option value="bag">کیسه</option>
                            <option value="other">سایر</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500 mb-2">توضیحات بسته‌بندی</label>
                        <textarea id="packaging_notes" rows="2"
                                  class="w-full px-3 py-2 border border-gray-300 rounded-lg"></textarea>
                    </div>
                </div>
            </div>

            <!-- اطلاعات تحویل -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4 flex items-center gap-2">
                    <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    اطلاعات تحویل
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm text-gray-500 mb-2">روش ارسال</label>
                        <select id="shipping_method" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="post">پست پیشتاز</option>
                            <option value="tipax">تیپاکس</option>
                            <option value="snappbox">اسنپ باکس</option>
                            <option value="freight">باربری</option>
                            <option value="pickup">دریافت حضوری</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500 mb-2">تاریخ تحویل تخمینی</label>
                        <input type="text" id="estimated_delivery_date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg persian-datepicker"
                               value="{{ (now()->addDays(3))->format('Y/m/d') }}"
                               readonly>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500 mb-2">ساعت تحویل ترجیحی</label>
                        <select id="delivery_time" class="w-full px-3 py-2 border border-gray-300 rounded-lg">
                            <option value="9-13">9 صبح تا 13 بعدازظهر</option>
                            <option value="13-17">13 تا 17 بعدازظهر</option>
                            <option value="17-21">17 تا 21 شب</option>
                            <option value="any">هر زمان</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-gray-500 mb-2">خدمات اضافی</label>
                        <div class="space-y-2">
                            <label class="flex items-center">
                                <input type="checkbox" id="insurance" class="w-4 h-4 text-blue-600 rounded">
                                <span class="mr-2 text-sm">بیمه ارسال</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" id="fragile" class="w-4 h-4 text-blue-600 rounded">
                                <span class="mr-2 text-sm">کالای شکننده</span>
                            </label>
                            <label class="flex items-center">
                                <input type="checkbox" id="cash_on_delivery" class="w-4 h-4 text-blue-600 rounded">
                                <span class="mr-2 text-sm">پرداخت در محل</span>
                            </label>
                        </div>
                    </div>

                    @if($order->warehouse_status === 'preparing')
                        <div class="pt-4 border-t border-gray-200">
                            <button onclick="savePackingInfo()"
                                    class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2.5 rounded-lg transition-all">
                                ذخیره اطلاعات بسته‌بندی
                            </button>
                        </div>
                    @endif
                </div>
            </div>
        </div>

        <!-- لیست اقلام برای بسته‌بندی -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                لیست اقلام برای بسته‌بندی
            </h3>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-gray-200">
                    <thead class="bg-gray-50">
                    <tr>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            محصول
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            مشخصات
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            موجودی و رزرو
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            وضعیت بسته‌بندی
                        </th>
                        <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                            عملیات
                        </th>
                    </tr>
                    </thead>
                    <tbody class="bg-white divide-y divide-gray-200">
                    @foreach($order->items as $item)
                        <tr class="hover:bg-gray-50 transition-colors" data-item-id="{{ $item->id }}">
                            <!-- ستون محصول -->
                            <td class="px-6 py-4">
                                <div class="flex items-center">
                                    @if($item->product->image)
                                        <div class="flex-shrink-0 h-12 w-12">
                                            <img class="h-12 w-12 rounded-lg object-cover"
                                                 src="{{ asset('storage/' . $item->product->image) }}"
                                                 alt="{{ $item->product->name }}">
                                        </div>
                                    @endif
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">
                                            {{ $item->product->name }}
                                        </div>
                                        <div class="text-sm text-gray-500">
                                            SKU: {{ $item->product->sku }}
                                        </div>
                                    </div>
                                </div>
                            </td>

                            <!-- ستون مشخصات -->
                            <td class="px-6 py-4">
                                <div class="space-y-2">
                                    <div>
                                        <span class="text-sm text-gray-500">تعداد سفارش: </span>
                                        <span class="text-sm font-medium">{{ number_format($item->quantity) }}</span>
                                        <span class="text-xs text-gray-400">{{ $item->product->unit }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-500">قیمت: </span>
                                        <span class="text-sm">{{ number_format($item->unit_price) }} تومان</span>
                                    </div>
                                    @if($item->product->weight)
                                        <div>
                                            <span class="text-sm text-gray-500">وزن واحد: </span>
                                            <span class="text-sm">{{ number_format($item->product->weight) }} کیلوگرم</span>
                                        </div>
                                    @endif
                                </div>
                            </td>

                            <!-- ستون موجودی و رزرو -->
                            <td class="px-6 py-4">
                                <div class="space-y-2">
                                    @php
                                        $stock = $item->product->getStockInWarehouse($order->warehouse_id);
                                        $reserved = $item->quantity;
                                        $available = $stock - $reserved;
                                    @endphp
                                    <div>
                                        <span class="text-sm text-gray-500">موجودی انبار: </span>
                                        <span class="text-sm font-medium {{ $stock >= $item->quantity ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($stock) }}
                                    </span>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-500">رزرو شده: </span>
                                        <span class="text-sm font-medium text-blue-600">{{ number_format($reserved) }}</span>
                                    </div>
                                    <div>
                                        <span class="text-sm text-gray-500">موجودی باقی‌مانده: </span>
                                        <span class="text-sm font-medium {{ $available >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($available) }}
                                    </span>
                                    </div>
                                </div>
                            </td>

                            <!-- ستون وضعیت بسته‌بندی -->
                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="relative">
                                        <div class="w-32 h-2 bg-gray-200 rounded-full overflow-hidden">
                                            <div id="progress-{{ $item->id }}"
                                                 class="h-full bg-green-500 transition-all duration-500"
                                                 style="width: 0%"></div>
                                        </div>
                                        <span id="progress-text-{{ $item->id }}"
                                              class="absolute -top-6 right-0 text-xs text-gray-600">0%</span>
                                    </div>
                                    <span id="status-{{ $item->id }}"
                                          class="px-2 py-1 text-xs rounded-full bg-gray-100 text-gray-800">
                                    در انتظار
                                </span>
                                </div>
                            </td>

                            <!-- ستون عملیات -->
                            <td class="px-6 py-4 whitespace-nowrap">
                                <div class="flex items-center gap-2">
                                    <button onclick="packItem({{ $item->id }}, {{ $item->quantity }})"
                                            class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg text-sm flex items-center gap-2 transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                        </svg>
                                        بسته‌بندی شد
                                    </button>
                                    <button onclick="showItemBatches({{ $item->id }})"
                                            class="text-gray-600 hover:text-gray-900 p-2 hover:bg-gray-100 rounded-lg transition-colors">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                                        </svg>
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>

        <!-- چک‌لیست آماده‌سازی -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                چک‌لیست آماده‌سازی
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-1" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-1" class="text-sm text-gray-700">بررسی کامل بودن سفارش</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-2" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-2" class="text-sm text-gray-700">کنترل کیفیت محصولات</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-3" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-3" class="text-sm text-gray-700">مطابقت با لیست سفارش</label>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-4" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-4" class="text-sm text-gray-700">بسته‌بندی مناسب</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-5" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-5" class="text-sm text-gray-700">درج بارکد سفارش</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-6" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-6" class="text-sm text-gray-700">مهر و موم بسته</label>
                    </div>
                </div>

                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-7" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-7" class="text-sm text-gray-700">تکمیل فرم حمل</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-8" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-8" class="text-sm text-gray-700">اسکن نهایی</label>
                    </div>
                    <div class="flex items-center gap-3">
                        <input type="checkbox" id="check-9" class="w-5 h-5 text-blue-600 rounded">
                        <label for="check-9" class="text-sm text-gray-700">آماده برای تحویل به پست</label>
                    </div>
                </div>
            </div>
        </div>

        <!-- بارنامه قابل چاپ -->
        <div class="bg-white rounded-xl shadow-lg p-8" id="printable-packing-slip">
            <div class="flex flex-col items-center space-y-8">
                <!-- هدر بارنامه -->
                <div class="w-full text-center border-b-2 border-gray-300 pb-6">
                    <div class="flex justify-between items-center mb-6">
                        <div class="text-right">
                            <h1 class="text-3xl font-bold text-gray-800">بارنامه و لیست بسته‌بندی</h1>
                            <p class="text-gray-600 mt-2">شماره سفارش: {{ $order->order_number }}</p>
                        </div>
                        <div class="text-left">
                            <div class="text-4xl font-bold text-blue-600">PACKING SLIP</div>
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-8 text-right">
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">فرستنده</h3>
                            <p class="text-gray-600">{{ $order->warehouse->name }}</p>
                            <p class="text-gray-600">{{ $order->warehouse->address }}</p>
                            <p class="text-gray-600">انبار: {{ $order->warehouse->code }}</p>
                        </div>
                        <div>
                            <h3 class="text-lg font-semibold text-gray-700 mb-2">گیرنده</h3>
                            <p class="text-gray-600">{{ $order->customer->name }}</p>
                            <p class="text-gray-600">{{ $order->shipping_address ?? $order->customer->address }}</p>
                            <p class="text-gray-600">تلفن: {{ $order->customer->phone }}</p>
                        </div>
                    </div>
                </div>

                <!-- اطلاعات بارنامه -->
                <div class="w-full">
                    <table class="w-full border-collapse">
                        <thead>
                        <tr class="bg-gray-100">
                            <th class="border border-gray-300 px-4 py-3 text-right">ردیف</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">شرح کالا</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">کد محصول</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">تعداد</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">واحد</th>
                            <th class="border border-gray-300 px-4 py-3 text-right">توضیحات</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order->items as $index => $item)
                            <tr>
                                <td class="border border-gray-300 px-4 py-3 text-center">{{ $index + 1 }}</td>
                                <td class="border border-gray-300 px-4 py-3">{{ $item->product->name }}</td>
                                <td class="border border-gray-300 px-4 py-3 text-center">{{ $item->product->sku }}</td>
                                <td class="border border-gray-300 px-4 py-3 text-center">{{ number_format($item->quantity) }}</td>
                                <td class="border border-gray-300 px-4 py-3 text-center">{{ $item->product->unit }}</td>
                                <td class="border border-gray-300 px-4 py-3"></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- اطلاعات بسته -->
                <div class="w-full grid grid-cols-3 gap-8 pt-8 border-t border-gray-300">
                    <div>
                        <h4 class="font-semibold text-gray-700 mb-3">مشخصات بسته</h4>
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex justify-between">
                                <span>تعداد اقلام:</span>
                                <span>{{ $order->items->count() }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>وزن تخمینی:</span>
                                <span id="print-weight">0 کیلوگرم</span>
                            </div>
                            <div class="flex justify-between">
                                <span>ابعاد:</span>
                                <span id="print-dimensions">0×0×0 سانتیمتر</span>
                            </div>
                            <div class="flex justify-between">
                                <span>نوع بسته:</span>
                                <span id="print-packaging-type">جعبه مقوایی</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-700 mb-3">اطلاعات ارسال</h4>
                        <div class="space-y-2 text-sm text-gray-600">
                            <div class="flex justify-between">
                                <span>روش ارسال:</span>
                                <span id="print-shipping-method">پست پیشتاز</span>
                            </div>
                            <div class="flex justify-between">
                                <span>تاریخ تحویل:</span>
                                <span id="print-delivery-date">{{ (now()->addDays(3))->format('Y/m/d') }}</span>
                            </div>
                            <div class="flex justify-between">
                                <span>ساعت تحویل:</span>
                                <span id="print-delivery-time">9-13</span>
                            </div>
                        </div>
                    </div>

                    <div>
                        <h4 class="font-semibold text-gray-700 mb-3">خدمات ویژه</h4>
                        <div class="space-y-2 text-sm text-gray-600">
                            <div id="print-insurance" class="flex items-center gap-2">
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>بیمه ارسال</span>
                            </div>
                            <div id="print-fragile" class="flex items-center gap-2 opacity-0">
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>کالای شکننده</span>
                            </div>
                            <div id="print-cod" class="flex items-center gap-2 opacity-0">
                                <svg class="w-4 h-4 text-green-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                                </svg>
                                <span>پرداخت در محل</span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- پایین صفحه بارنامه -->
                <div class="w-full pt-8 border-t border-gray-300">
                    <div class="grid grid-cols-3 gap-8">
                        <div class="text-center">
                            <p class="font-semibold mb-2">مسئول انبار</p>
                            <div class="h-16 border-t border-gray-400 mt-4"></div>
                            <p class="text-sm text-gray-600 mt-2">نام و امضاء</p>
                        </div>
                        <div class="text-center">
                            <p class="font-semibold mb-2">کنترل کیفیت</p>
                            <div class="h-16 border-t border-gray-400 mt-4"></div>
                            <p class="text-sm text-gray-600 mt-2">تایید شده</p>
                        </div>
                        <div class="text-center">
                            <p class="font-semibold mb-2">تحویل به پست</p>
                            <div class="h-16 border-t border-gray-400 mt-4"></div>
                            <p class="text-sm text-gray-600 mt-2">مهر و تاریخ</p>
                        </div>
                    </div>

                    <div class="mt-8 text-center text-sm text-gray-500">
                        <p>تاریخ آماده‌سازی: {{ (now())->format('Y/m/d H:i') }}</p>
                        <p class="mt-1">این برگه به منزله رسید انبار می‌باشد</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- بارکد سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex flex-col items-center">
                <h4 class="text-lg font-semibold text-gray-800 mb-4">بارکد سفارش</h4>
                <div class="bg-gray-100 p-6 rounded-lg">
                    <div class="text-center mb-4">
                        <div class="text-2xl font-bold text-gray-800">{{ $order->order_number }}</div>
                        <div class="text-sm text-gray-600 mt-1">شماره سفارش</div>
                    </div>
                    <div class="text-center">
                        <!-- اینجا می‌توانید بارکد واقعی قرار دهید -->
                        <div class="bg-white p-4 rounded border border-gray-300 inline-block">
                            <div class="flex space-x-1">
                                @for($i = 0; $i < 20; $i++)
                                    <div class="w-3 h-16 bg-black"></div>
                                @endfor
                            </div>
                        </div>
                    </div>
                    <div class="text-center mt-4 text-sm text-gray-600">
                        این بارکد بر روی بسته الصاق شود
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/persian-datepicker@latest/dist/js/persian-datepicker.min.js"></script>
    <script>
        // فعال‌سازی تقویم شمسی
        document.addEventListener('DOMContentLoaded', function() {
            $('.persian-datepicker').persianDatepicker({
                format: 'YYYY/MM/DD',
                initialValue: false,
                autoClose: true
            });
        });

        // ذخیره اطلاعات بسته‌بندی
        function savePackingInfo() {
            const data = {
                estimated_weight: document.getElementById('estimated_weight').value,
                package_length: document.getElementById('package_length').value,
                package_width: document.getElementById('package_width').value,
                package_height: document.getElementById('package_height').value,
                packaging_type: document.getElementById('packaging_type').value,
                packaging_notes: document.getElementById('packaging_notes').value,
                shipping_method: document.getElementById('shipping_method').value,
                estimated_delivery_date: document.getElementById('estimated_delivery_date').value,
                delivery_time: document.getElementById('delivery_time').value,
                insurance: document.getElementById('insurance').checked,
                fragile: document.getElementById('fragile').checked,
                cash_on_delivery: document.getElementById('cash_on_delivery').checked
            };

{{--            fetch("{{ route('orders.packing.save', $order) }}", {--}}
            fetch("/", {
                method: 'POST',
                headers: {
                    'X-CSRF-TOKEN': '{{ csrf_token() }}',
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        alert('اطلاعات بسته‌بندی ذخیره شد');
                    } else {
                        alert('خطا در ذخیره اطلاعات');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('خطا در ذخیره اطلاعات');
                });
        }

        // علامت‌گذاری آیتم به عنوان بسته‌بندی شده
        function packItem(itemId, totalQuantity) {
            const row = document.querySelector(`tr[data-item-id="${itemId}"]`);
            const progressBar = document.getElementById(`progress-${itemId}`);
            const progressText = document.getElementById(`progress-text-${itemId}`);
            const statusBadge = document.getElementById(`status-${itemId}`);

            // شبیه‌سازی بسته‌بندی
            let currentProgress = parseInt(progressBar.style.width) || 0;
            const increment = 100 / totalQuantity;

            if (currentProgress < 100) {
                currentProgress = Math.min(100, currentProgress + increment * totalQuantity);
                progressBar.style.width = `${currentProgress}%`;
                progressText.textContent = `${Math.round(currentProgress)}%`;

                if (currentProgress >= 100) {
                    statusBadge.textContent = 'بسته‌بندی شده';
                    statusBadge.className = 'px-2 py-1 text-xs rounded-full bg-green-100 text-green-800';

                    // علامت‌گذاری در چک‌لیست
                    const checkId = `check-${Math.floor(Math.random() * 9) + 1}`;
                    const checkbox = document.getElementById(checkId);
                    if (checkbox) checkbox.checked = true;
                } else if (currentProgress > 0) {
                    statusBadge.textContent = 'در حال بسته‌بندی';
                    statusBadge.className = 'px-2 py-1 text-xs rounded-full bg-yellow-100 text-yellow-800';
                }
            }
        }

        // نمایش دسته‌های آیتم
        function showItemBatches(itemId) {
            // در اینجا می‌توانید اطلاعات دسته‌ها را از سرور بگیرید
            alert(`نمایش دسته‌های آیتم ${itemId}`);
        }

        // علامت‌گذاری سفارش به عنوان آماده
        function markAsReady() {
            if (confirm('آیا سفارش آماده ارسال است؟')) {
                fetch("/", {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            alert('سفارش آماده ارسال شد');
                            location.reload();
                        } else {
                            alert('خطا در بروزرسانی وضعیت');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('خطا در بروزرسانی وضعیت');
                    });
            }
        }

        // چاپ بارنامه
        function printPackingSlip() {
            // به‌روزرسانی اطلاعات چاپ
            document.getElementById('print-weight').textContent =
                document.getElementById('estimated_weight').value + ' کیلوگرم';

            const length = document.getElementById('package_length').value || '0';
            const width = document.getElementById('package_width').value || '0';
            const height = document.getElementById('package_height').value || '0';
            document.getElementById('print-dimensions').textContent =
                `${length}×${width}×${height} سانتیمتر`;

            document.getElementById('print-packaging-type').textContent =
                document.getElementById('packaging_type').options[document.getElementById('packaging_type').selectedIndex].text;

            document.getElementById('print-shipping-method').textContent =
                document.getElementById('shipping_method').options[document.getElementById('shipping_method').selectedIndex].text;

            document.getElementById('print-delivery-date').textContent =
                document.getElementById('estimated_delivery_date').value;

            document.getElementById('print-delivery-time').textContent =
                document.getElementById('delivery_time').options[document.getElementById('delivery_time').selectedIndex].text;

            // نمایش/مخفی کردن خدمات
            document.getElementById('print-insurance').style.opacity =
                document.getElementById('insurance').checked ? '1' : '0';
            document.getElementById('print-fragile').style.opacity =
                document.getElementById('fragile').checked ? '1' : '0';
            document.getElementById('print-cod').style.opacity =
                document.getElementById('cash_on_delivery').checked ? '1' : '0';

            const printContents = document.getElementById('printable-packing-slip').innerHTML;
            const originalContents = document.body.innerHTML;

            document.body.innerHTML = `
            <!DOCTYPE html>
            <html dir="rtl">
            <head>
                <title>بارنامه سفارش {{ $order->order_number }}</title>
                <style>
                    @import url('https://fonts.googleapis.com/css2?family=Vazirmatn:wght@400;500;600;700&display=swap');
                    body {
                        font-family: 'Vazirmatn', sans-serif;
                        margin: 0;
                        padding: 20px;
                        background: white;
                        color: black;
                    }
                    .packing-slip-container {
                        max-width: 1000px;
                        margin: 0 auto;
                    }
                    table {
                        width: 100%;
                        border-collapse: collapse;
                    }
                    th, td {
                        border: 1px solid #333;
                        padding: 8px;
                        text-align: center;
                    }
                    @media print {
                        .no-print {
                            display: none !important;
                        }
                        body {
                            padding: 0;
                        }
                    }
                </style>
            </head>
            <body>
                <div class="packing-slip-container">
                    ${printContents}
                </div>
            </body>
            </html>
        `;

            window.print();
            document.body.innerHTML = originalContents;
            window.location.reload();
        }

        // تولید و دانلود لیست بسته‌بندی
        function generatePackingList() {
            const data = [];

            // جمع‌آوری اطلاعات اقلام
            @foreach($order->items as $item)
            data.push({
                product: "{{ $item->product->name }}",
                sku: "{{ $item->product->sku }}",
                quantity: "{{ number_format($item->quantity) }}",
                unit: "{{ $item->product->unit }}"
            });
            @endforeach

            // ایجاد فایل CSV
            let csv = 'محصول,کد محصول,تعداد,واحد\n';
            data.forEach(row => {
                csv += `${row.product},${row.sku},${row.quantity},${row.unit}\n`;
            });

            // ایجاد لینک دانلود
            const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
            const url = URL.createObjectURL(blob);
            const link = document.createElement('a');
            link.href = url;
            link.download = `packing-list-{{ $order->order_number }}.csv`;
            document.body.appendChild(link);
            link.click();
            document.body.removeChild(link);
        }

        // بررسی تکمیل چک‌لیست
        function checkChecklist() {
            const checkboxes = document.querySelectorAll('input[type="checkbox"]');
            let checkedCount = 0;

            checkboxes.forEach(checkbox => {
                if (checkbox.checked) checkedCount++;
            });

            const progress = (checkedCount / checkboxes.length) * 100;

            // به‌روزرسانی نوار پیشرفت
            const progressBar = document.getElementById('checklist-progress');
            if (progressBar) {
                progressBar.style.width = `${progress}%`;
            }
        }

        // اضافه کردن رویداد به چک‌باکس‌ها
        document.querySelectorAll('input[type="checkbox"]').forEach(checkbox => {
            checkbox.addEventListener('change', checkChecklist);
        });

        // ایجاد نوار پیشرفت چک‌لیست
        const checklistSection = document.querySelector('.bg-white.rounded-xl.shadow-lg.p-6.mb-6:last-of-type');
        if (checklistSection) {
            const progressHtml = `
            <div class="mt-6 pt-6 border-t border-gray-200">
                <div class="flex justify-between items-center mb-2">
                    <span class="text-sm text-gray-600">پیشرفت چک‌لیست</span>
                    <span class="text-sm font-medium" id="checklist-percentage">0%</span>
                </div>
                <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div id="checklist-progress" class="h-full bg-green-500 transition-all duration-500" style="width: 0%"></div>
                </div>
            </div>
        `;
            checklistSection.innerHTML += progressHtml;

            // به‌روزرسانی اولیه
            checkChecklist();
        }
    </script>

    <style>
        /* استایل‌های سفارشی */
        #printable-packing-slip {
            display: none;
        }

        @media print {
            .no-print {
                display: none !important;
            }

            #printable-packing-slip {
                display: block !important;
                box-shadow: none !important;
                padding: 0 !important;
            }
        }

        /* انیمیشن نوار پیشرفت */
        .progress-bar {
            transition: width 0.5s ease-in-out;
        }

        /* استایل‌های جدول */
        table {
            border-spacing: 0;
            border-collapse: separate;
        }

        th, td {
            border-bottom: 1px solid #e5e7eb;
        }

        tr:last-child td {
            border-bottom: none;
        }

        /* استایل‌های چک‌لیست */
        input[type="checkbox"]:checked + label {
            text-decoration: line-through;
            color: #9ca3af;
        }
    </style>

    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/persian-datepicker@latest/dist/css/persian-datepicker.min.css">
@endsection

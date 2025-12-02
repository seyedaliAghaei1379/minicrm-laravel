@extends('layouts.sidebar')

@section('title', 'مدیریت اقلام')
@section('page-title', 'مدیریت اقلام سفارش')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه‌های اکشن -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">مدیریت اقلام سفارش</h2>
                <p class="text-gray-600 mt-1">مدیریت اقلام سفارش #{{ $order->order_number }}</p>
            </div>
            <div class="flex justify-end gap-2 flex-wrap">
                @if($order->status === 'pending')
                    <button onclick="showAddItemModal()"
                            class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                        </svg>
                        افزودن آیتم
                    </button>
                @endif
                <a href="{{ route('orders.batch-selection', $order) }}"
                   class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                    </svg>
                    انتخاب دسته‌ها
                </a>
                <a href="{{ route('orders.show', $order) }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- خلاصه سفارش -->
        <div class="bg-white rounded-xl shadow-lg p-6 mb-6">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                <div class="bg-blue-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">تعداد اقلام</p>
                    <p class="text-2xl font-bold text-blue-700">{{ $order->items->count() }}</p>
                </div>
                <div class="bg-green-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">جمع مقدار</p>
                    <p class="text-2xl font-bold text-green-700">{{ number_format($order->items->sum('quantity')) }}</p>
                </div>
                <div class="bg-purple-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">جمع قیمت</p>
                    <p class="text-2xl font-bold text-purple-700">{{ number_format($order->subtotal) }} تومان</p>
                </div>
                <div class="bg-orange-50 p-4 rounded-lg">
                    <p class="text-sm text-gray-500">وضعیت</p>
                    <p class="text-2xl font-bold text-{{ $order->status_color }}-700">{{ $order->status_label }}</p>
                </div>
            </div>
        </div>

        <!-- لیست اقلام -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <h3 class="text-lg font-semibold text-gray-800 mb-6 flex items-center gap-2">
                <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"/>
                </svg>
                اقلام سفارش
            </h3>

            @if($order->items->isEmpty())
                <div class="text-center py-12">
                    <svg class="w-16 h-16 mx-auto text-gray-400 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"/>
                    </svg>
                    <p class="text-gray-500 text-lg mb-4">هیچ آیتمی در این سفارش وجود ندارد</p>
                    @if($order->status === 'pending')
                        <button onclick="showAddItemModal()"
                                class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 inline-flex">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                            </svg>
                            افزودن اولین آیتم
                        </button>
                    @endif
                </div>
            @else
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200">
                        <thead class="bg-gray-50">
                        <tr>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                محصول
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                اطلاعات فنی
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                قیمت‌گذاری
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                موجودی و هزینه
                            </th>
                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                سود
                            </th>
                            @if($order->status === 'pending')
                                <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                    عملیات
                                </th>
                            @endif
                        </tr>
                        </thead>
                        <tbody class="bg-white divide-y divide-gray-200">
                        @foreach($order->items as $item)
                            <tr class="hover:bg-gray-50 transition-colors">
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
                                            <div class="text-xs text-gray-400 mt-1">
                                                دسته: {{ $item->product->category->name ?? 'بدون دسته' }}
                                            </div>
                                        </div>
                                    </div>
                                </td>

                                <!-- ستون اطلاعات فنی -->
                                <td class="px-6 py-4">
                                    <div class="space-y-2">
                                        <div>
                                            <span class="text-sm text-gray-500">تعداد: </span>
                                            <span class="text-sm font-medium">{{ number_format($item->quantity) }}</span>
                                            <span class="text-xs text-gray-400">{{ $item->product->unit }}</span>
                                        </div>
                                        <div>
                                            <span class="text-sm text-gray-500">وزن/حجم: </span>
                                            <span class="text-sm">--</span>
                                        </div>
                                        <div class="flex items-center gap-2">
                                            @php
                                                $stock = $item->product->getStockInWarehouse($order->warehouse_id);
                                                $stockClass = $stock >= $item->quantity ? 'bg-green-100 text-green-800' :
                                                             ($stock > 0 ? 'bg-yellow-100 text-yellow-800' : 'bg-red-100 text-red-800');
                                            @endphp
                                            <span class="text-sm text-gray-500">موجودی: </span>
                                            <span class="px-2 py-1 text-xs rounded-full {{ $stockClass }}">
                                            {{ number_format($stock) }}
                                        </span>
                                        </div>
                                    </div>
                                </td>

                                <!-- ستون قیمت‌گذاری -->
                                <td class="px-6 py-4">
                                    <div class="space-y-2">
                                        <div>
                                            <span class="text-sm text-gray-500">قیمت واحد: </span>
                                            <span class="text-sm font-medium">{{ number_format($item->unit_price) }} تومان</span>
                                        </div>
                                        @if($item->discount_amount > 0 || $item->discount_percentage > 0)
                                            <div class="text-sm text-green-600">
                                                تخفیف:
                                                @if($item->discount_amount > 0)
                                                    {{ number_format($item->discount_amount) }} تومان
                                                @endif
                                                @if($item->discount_percentage > 0)
                                                    ({{ $item->discount_percentage }}%)
                                                @endif
                                            </div>
                                        @endif
                                        @if($item->tax_amount > 0)
                                            <div class="text-sm text-gray-600">
                                                مالیات: {{ number_format($item->tax_amount) }} تومان
                                                @if($item->tax_rate > 0)
                                                    ({{ $item->tax_rate }}%)
                                                @endif
                                            </div>
                                        @endif
                                        <div class="font-medium">
                                            مجموع: {{ number_format($item->total_price) }} تومان
                                        </div>
                                    </div>
                                </td>

                                <!-- ستون موجودی و هزینه -->
                                <td class="px-6 py-4">
                                    <div class="space-y-2">
                                        <div>
                                            <span class="text-sm text-gray-500">هزینه واحد: </span>
                                            <span class="text-sm">{{ number_format($item->cost_price ?? 0) }} تومان</span>
                                        </div>
                                        <div>
                                            <span class="text-sm text-gray-500">هزینه کل: </span>
                                            <span class="text-sm font-medium">{{ number_format($item->total_cost ?? 0) }} تومان</span>
                                        </div>
                                        @if($item->reserved_batches)
                                            <div class="mt-2">
                                                <button onclick="showBatchesModal({{ $item->id }})"
                                                        class="text-xs text-blue-600 hover:text-blue-800 flex items-center gap-1">
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                                                    </svg>
                                                    مشاهده دسته‌های رزرو شده
                                                </button>
                                            </div>
                                        @endif
                                    </div>
                                </td>

                                <!-- ستون سود -->
                                <td class="px-6 py-4">
                                    <div class="space-y-1">
                                        <div class="text-sm {{ $item->profit >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                            {{ number_format($item->profit ?? 0) }} تومان
                                        </div>
                                        @if($item->profit_margin)
                                            <div class="text-xs {{ $item->profit_margin >= 0 ? 'text-green-500' : 'text-red-500' }}">
                                                حاشیه سود: {{ number_format($item->profit_margin, 1) }}%
                                            </div>
                                        @endif
                                        <div class="text-xs text-gray-500 mt-2">
                                            ROI: {{ $item->total_price > 0 && $item->total_cost > 0 ?
                                              number_format((($item->total_price - $item->total_cost) / $item->total_cost) * 100, 1) : 0 }}%
                                        </div>
                                    </div>
                                </td>

                                <!-- ستون عملیات (فقط برای سفارش‌های pending) -->
                                @if($order->status === 'pending')
                                    <td class="px-6 py-4 whitespace-nowrap text-sm font-medium">
                                        <div class="flex items-center gap-2">
                                            <button onclick="editItem({{ $item->id }})"
                                                    class="text-blue-600 hover:text-blue-900 p-2 hover:bg-blue-50 rounded-lg transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                                                </svg>
                                            </button>
                                            <button onclick="deleteItem({{ $item->id }})"
                                                    class="text-red-600 hover:text-red-900 p-2 hover:bg-red-50 rounded-lg transition-colors">
                                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/>
                                                </svg>
                                            </button>
                                        </div>
                                    </td>
                                @endif
                            </tr>
                        @endforeach
                        </tbody>
                        <tfoot class="bg-gray-50">
                        <tr>
                            <td colspan="{{ $order->status === 'pending' ? 6 : 5 }}" class="px-6 py-4 text-right">
                                <div class="flex justify-between items-center">
                                    <div class="text-sm text-gray-500">جمع کل سفارش:</div>
                                    <div class="space-y-1">
                                        <div class="text-lg font-bold text-gray-900">
                                            {{ number_format($order->subtotal) }} تومان
                                        </div>
                                        <div class="text-sm {{ $order->gross_profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            سود کل: {{ number_format($order->gross_profit) }} تومان
                                            ({{ number_format($order->profit_margin, 1) }}%)
                                        </div>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        </tfoot>
                    </table>
                </div>
            @endif
        </div>

        <!-- آمار اقلام -->
        @if($order->items->isNotEmpty())
            <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
                <!-- نمودار توزیع سود -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">توزیع سود اقلام</h4>
                    <div class="h-64 flex items-center justify-center">
                        <canvas id="profitDistributionChart"></canvas>
                    </div>
                </div>

                <!-- آمار خلاصه -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">آمار اقلام</h4>
                    <div class="space-y-4">
                        @php
                            $avgProfitMargin = $order->items->avg('profit_margin');
                            $avgQuantity = $order->items->avg('quantity');
                            $maxProfitItem = $order->items->sortByDesc('profit')->first();
                            $minProfitItem = $order->items->sortBy('profit')->first();
                        @endphp
                        <div class="grid grid-cols-2 gap-4">
                            <div class="bg-blue-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-500">میانگین حاشیه سود</p>
                                <p class="text-2xl font-bold {{ $avgProfitMargin >= 0 ? 'text-green-700' : 'text-red-700' }}">
                                    {{ number_format($avgProfitMargin, 1) }}%
                                </p>
                            </div>
                            <div class="bg-green-50 p-4 rounded-lg">
                                <p class="text-sm text-gray-500">میانگین تعداد</p>
                                <p class="text-2xl font-bold text-green-700">{{ number_format($avgQuantity, 1) }}</p>
                            </div>
                        </div>

                        <div class="space-y-3">
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-600">سودآورترین محصول:</span>
                                <div class="text-right">
                                    <p class="font-medium">{{ $maxProfitItem->product->name }}</p>
                                    <p class="text-sm text-green-600">{{ number_format($maxProfitItem->profit) }} تومان</p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-600">کم‌سودترین محصول:</span>
                                <div class="text-right">
                                    <p class="font-medium">{{ $minProfitItem->product->name }}</p>
                                    <p class="text-sm {{ $minProfitItem->profit >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        {{ number_format($minProfitItem->profit) }} تومان
                                    </p>
                                </div>
                            </div>

                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <span class="text-sm text-gray-600">تعداد محصولات منحصربه‌فرد:</span>
                                <span class="font-medium">{{ $order->items->unique('product_id')->count() }}</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- مودال افزودن/ویرایش آیتم -->
    <div id="itemModal" class="fixed inset-0 z-50 overflow-y-auto hidden" aria-labelledby="modal-title" role="dialog" aria-modal="true">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity" aria-hidden="true"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen" aria-hidden="true">​</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-4xl sm:w-full">
                <form id="itemForm" method="POST">
                    @csrf
                    <input type="hidden" id="item_id" name="item_id">
                    <input type="hidden" name="_method" id="form_method" value="POST">

                    <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                        <div class="sm:flex sm:items-start">
                            <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                                <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"/>
                                </svg>
                            </div>
                            <div class="mt-3 text-center sm:mt-0 sm:mr-4 sm:text-right w-full">
                                <h3 class="text-lg leading-6 font-medium text-gray-900" id="modal-title">
                                    افزودن آیتم جدید
                                </h3>
                                <div class="mt-2">
                                    <p class="text-sm text-gray-500">اطلاعات آیتم جدید را وارد کنید</p>
                                </div>
                            </div>
                        </div>

                        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- انتخاب محصول -->
                            <div>
                                <label for="product_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    انتخاب محصول <span class="text-red-500">*</span>
                                </label>
                                <select id="product_id" name="product_id" required
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                        onchange="updateProductInfo()">
                                    <option value="">انتخاب محصول</option>
                                    @foreach($products = \App\Models\Product::where('status', 'active')->get() as $product)
                                        <option value="{{ $product->id }}"
                                                data-price="{{ $product->price }}"
                                                data-unit="{{ $product->unit }}"
                                                data-stock="{{ $product->getStockInWarehouse($order->warehouse_id) }}"
                                                data-sku="{{ $product->sku }}">
                                            {{ $product->name }} ({{ $product->sku }})
                                        </option>
                                    @endforeach
                                </select>
                                <div id="product-info" class="mt-2 space-y-1 hidden">
                                    <div class="text-sm text-gray-600 flex justify-between">
                                        <span>قیمت پایه:</span>
                                        <span id="base-price">0 تومان</span>
                                    </div>
                                    <div class="text-sm text-gray-600 flex justify-between">
                                        <span>موجودی انبار:</span>
                                        <span id="available-stock">0</span>
                                    </div>
                                    <div class="text-sm text-gray-600 flex justify-between">
                                        <span>واحد:</span>
                                        <span id="product-unit">عدد</span>
                                    </div>
                                </div>
                            </div>

                            <!-- تعداد -->
                            <div>
                                <label for="quantity" class="block text-sm font-medium text-gray-700 mb-2">
                                    تعداد <span class="text-red-500">*</span>
                                </label>
                                <div class="flex items-center gap-2">
                                    <input type="number" id="quantity" name="quantity" required step="0.001" min="0.001"
                                           class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           oninput="calculateTotal()">
                                    <span id="quantity-unit" class="text-gray-500 whitespace-nowrap">عدد</span>
                                </div>
                                <div id="stock-warning" class="mt-2 text-sm text-red-600 hidden">
                                    موجودی کافی نیست!
                                </div>
                            </div>

                            <!-- قیمت واحد -->
                            <div>
                                <label for="unit_price" class="block text-sm font-medium text-gray-700 mb-2">
                                    قیمت واحد (تومان) <span class="text-red-500">*</span>
                                </label>
                                <input type="number" id="unit_price" name="unit_price" required step="0.01" min="0"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                       oninput="calculateTotal()">
                            </div>

                            <!-- تخفیف -->
                            <div>
                                <label for="discount" class="block text-sm font-medium text-gray-700 mb-2">
                                    تخفیف
                                </label>
                                <div class="flex gap-2">
                                    <input type="number" id="discount_amount" name="discount_amount" step="0.01" min="0"
                                           class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="مبلغ" oninput="calculateTotal()">
                                    <input type="number" id="discount_percentage" name="discount_percentage" step="0.01" min="0" max="100"
                                           class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="درصد" oninput="calculateTotal()">
                                </div>
                            </div>

                            <!-- مالیات -->
                            <div>
                                <label for="tax_rate" class="block text-sm font-medium text-gray-700 mb-2">
                                    مالیات
                                </label>
                                <div class="flex gap-2">
                                    <input type="number" id="tax_rate" name="tax_rate" step="0.01" min="0" max="100"
                                           class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="نرخ %" oninput="calculateTotal()">
                                    <input type="number" id="tax_amount" name="tax_amount" step="0.01" min="0"
                                           class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                                           placeholder="مبلغ" oninput="calculateTotal()" readonly>
                                </div>
                            </div>

                            <!-- توضیحات -->
                            <div class="md:col-span-2">
                                <label for="notes" class="block text-sm font-medium text-gray-700 mb-2">
                                    توضیحات
                                </label>
                                <textarea id="notes" name="notes" rows="2"
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"></textarea>
                            </div>
                        </div>

                        <!-- خلاصه محاسبات -->
                        <div class="mt-6 bg-gray-50 p-4 rounded-lg">
                            <h4 class="text-sm font-medium text-gray-700 mb-3">خلاصه محاسبات</h4>
                            <div class="grid grid-cols-2 md:grid-cols-4 gap-4">
                                <div>
                                    <p class="text-sm text-gray-500">قیمت پایه</p>
                                    <p id="summary-base" class="text-lg font-medium">0 تومان</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">تخفیف</p>
                                    <p id="summary-discount" class="text-lg font-medium text-green-600">0 تومان</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">مالیات</p>
                                    <p id="summary-tax" class="text-lg font-medium">0 تومان</p>
                                </div>
                                <div>
                                    <p class="text-sm text-gray-500">قیمت نهایی</p>
                                    <p id="summary-total" class="text-2xl font-bold text-blue-700">0 تومان</p>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                        <button type="submit"
                                class="w-full inline-flex justify-center rounded-md border border-transparent shadow-sm px-4 py-2 bg-blue-600 text-base font-medium text-white hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:ml-3 sm:w-auto sm:text-sm">
                            ذخیره
                        </button>
                        <button type="button" onclick="closeModal()"
                                class="mt-3 w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                            انصراف
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- مودال نمایش دسته‌های رزرو شده -->
    <div id="batchesModal" class="fixed inset-0 z-50 overflow-y-auto hidden">
        <div class="flex items-end justify-center min-h-screen pt-4 px-4 pb-20 text-center sm:block sm:p-0">
            <div class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"></div>
            <span class="hidden sm:inline-block sm:align-middle sm:h-screen">​</span>
            <div class="inline-block align-bottom bg-white rounded-lg text-right overflow-hidden shadow-xl transform transition-all sm:my-8 sm:align-middle sm:max-w-2xl sm:w-full">
                <div class="bg-white px-4 pt-5 pb-4 sm:p-6 sm:pb-4">
                    <div class="sm:flex sm:items-start">
                        <div class="mx-auto flex-shrink-0 flex items-center justify-center h-12 w-12 rounded-full bg-blue-100 sm:mx-0 sm:h-10 sm:w-10">
                            <svg class="h-6 w-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 7v10c0 2.21 3.582 4 8 4s8-1.79 8-4V7M4 7c0 2.21 3.582 4 8 4s8-1.79 8-4M4 7c0-2.21 3.582-4 8-4s8 1.79 8 4m0 5c0 2.21-3.582 4-8 4s-8-1.79-8-4"/>
                            </svg>
                        </div>
                        <div class="mt-3 text-center sm:mt-0 sm:mr-4 sm:text-right w-full">
                            <h3 class="text-lg leading-6 font-medium text-gray-900">
                                دسته‌های رزرو شده
                            </h3>
                            <div class="mt-2">
                                <p class="text-sm text-gray-500">لیست دسته‌های FIFO رزرو شده برای این آیتم</p>
                            </div>
                        </div>
                    </div>

                    <div class="mt-6">
                        <div id="batchesContent" class="space-y-4">
                            <!-- محتوای دسته‌ها به صورت داینامیک لود می‌شود -->
                        </div>
                    </div>
                </div>

                <div class="bg-gray-50 px-4 py-3 sm:px-6 sm:flex sm:flex-row-reverse">
                    <button type="button" onclick="closeBatchesModal()"
                            class="w-full inline-flex justify-center rounded-md border border-gray-300 shadow-sm px-4 py-2 bg-white text-base font-medium text-gray-700 hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                        بستن
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // نمایش مودال افزودن آیتم
        function showAddItemModal() {
            document.getElementById('modal-title').textContent = 'افزودن آیتم جدید';
            {{--document.getElementById('itemForm').action = "{{ route('orders.items.store', $order) }}";--}}
            document.getElementById('itemForm').action = '/';
            document.getElementById('form_method').value = 'POST';
            document.getElementById('item_id').value = '';

            // ریست فرم
            document.getElementById('product_id').value = '';
            document.getElementById('quantity').value = '';
            document.getElementById('unit_price').value = '';
            document.getElementById('discount_amount').value = '';
            document.getElementById('discount_percentage').value = '';
            document.getElementById('tax_rate').value = '';
            document.getElementById('tax_amount').value = '';
            document.getElementById('notes').value = '';

            document.getElementById('itemModal').classList.remove('hidden');
            updateProductInfo();
            calculateTotal();
        }

        // ویرایش آیتم
        function editItem(itemId) {
            // در اینجا می‌توانید اطلاعات آیتم را از سرور بگیرید
            // برای سادگی، فعلاً مودال خالی نمایش می‌دهیم
            document.getElementById('modal-title').textContent = 'ویرایش آیتم';
            document.getElementById('itemForm').action = `/orders/items/${itemId}/update`;
            document.getElementById('form_method').value = 'PUT';
            document.getElementById('item_id').value = itemId;

            document.getElementById('itemModal').classList.remove('hidden');
        }

        // حذف آیتم
        function deleteItem(itemId) {
            if (confirm('آیا از حذف این آیتم اطمینان دارید؟')) {
                fetch(`/orders/items/${itemId}`, {
                    method: 'DELETE',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.success) {
                            location.reload();
                        } else {
                            alert('خطا در حذف آیتم');
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        alert('خطا در حذف آیتم');
                    });
            }
        }

        // بستن مودال
        function closeModal() {
            document.getElementById('itemModal').classList.add('hidden');
        }

        // به‌روزرسانی اطلاعات محصول
        function updateProductInfo() {
            const productSelect = document.getElementById('product_id');
            const selectedOption = productSelect.options[productSelect.selectedIndex];

            if (selectedOption.value) {
                const price = selectedOption.getAttribute('data-price');
                const unit = selectedOption.getAttribute('data-unit');
                const stock = selectedOption.getAttribute('data-stock');

                document.getElementById('product-info').classList.remove('hidden');
                document.getElementById('base-price').textContent = parseInt(price).toLocaleString('fa-IR') + ' تومان';
                document.getElementById('available-stock').textContent = parseFloat(stock).toLocaleString('fa-IR');
                document.getElementById('product-unit').textContent = unit;
                document.getElementById('quantity-unit').textContent = unit;

                // تنظیم قیمت پیش‌فرض
                document.getElementById('unit_price').value = price;

                // بررسی موجودی
                checkStock();
            } else {
                document.getElementById('product-info').classList.add('hidden');
            }

            calculateTotal();
        }

        // بررسی موجودی
        function checkStock() {
            const productSelect = document.getElementById('product_id');
            const selectedOption = productSelect.options[productSelect.selectedIndex];
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const stock = parseFloat(selectedOption.getAttribute('data-stock') || 0);

            if (selectedOption.value && quantity > stock) {
                document.getElementById('stock-warning').classList.remove('hidden');
            } else {
                document.getElementById('stock-warning').classList.add('hidden');
            }
        }

        // محاسبه مجموع
        function calculateTotal() {
            const quantity = parseFloat(document.getElementById('quantity').value) || 0;
            const unitPrice = parseFloat(document.getElementById('unit_price').value) || 0;
            const discountAmount = parseFloat(document.getElementById('discount_amount').value) || 0;
            const discountPercentage = parseFloat(document.getElementById('discount_percentage').value) || 0;
            const taxRate = parseFloat(document.getElementById('tax_rate').value) || 0;

            // محاسبه قیمت پایه
            const basePrice = quantity * unitPrice;

            // محاسبه تخفیف
            let discount = discountAmount;
            if (discountPercentage > 0) {
                discount += (basePrice * discountPercentage / 100);
            }

            // قیمت بعد از تخفیف
            const priceAfterDiscount = Math.max(0, basePrice - discount);

            // محاسبه مالیات
            let tax = 0;
            if (taxRate > 0) {
                tax = priceAfterDiscount * taxRate / 100;
            }

            // قیمت نهایی
            const totalPrice = priceAfterDiscount + tax;

            // به‌روزرسانی نمایش
            document.getElementById('summary-base').textContent = basePrice.toLocaleString('fa-IR') + ' تومان';
            document.getElementById('summary-discount').textContent = discount.toLocaleString('fa-IR') + ' تومان';
            document.getElementById('summary-tax').textContent = tax.toLocaleString('fa-IR') + ' تومان';
            document.getElementById('summary-total').textContent = totalPrice.toLocaleString('fa-IR') + ' تومان';

            // به‌روزرسانی فیلد مالیات
            document.getElementById('tax_amount').value = tax;

            // بررسی موجودی
            checkStock();
        }

        // نمایش مودال دسته‌ها
        function showBatchesModal(itemId) {
            // دریافت اطلاعات دسته‌ها از سرور
            fetch(`/api/order-items/${itemId}/batches`)
                .then(response => response.json())
                .then(data => {
                    const content = document.getElementById('batchesContent');
                    if (data.batches && data.batches.length > 0) {
                        let html = '<div class="space-y-3">';
                        data.batches.forEach(batch => {
                            html += `
                            <div class="border border-gray-200 rounded-lg p-4">
                                <div class="flex justify-between items-center mb-2">
                                    <span class="font-medium">${batch.batch_number}</span>
                                    <span class="px-2 py-1 text-xs bg-blue-100 text-blue-800 rounded">${batch.quantity} عدد</span>
                                </div>
                                <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                                    <div>تاریخ ورود: ${batch.received_date}</div>
                                    <div>هزینه واحد: ${batch.unit_cost.toLocaleString('fa-IR')} تومان</div>
                                    ${batch.expiry_date ? `<div>تاریخ انقضا: ${batch.expiry_date}</div>` : ''}
                                    <div>هزینه کل: ${(batch.quantity * batch.unit_cost).toLocaleString('fa-IR')} تومان</div>
                                </div>
                            </div>
                        `;
                        });
                        html += '</div>';
                        content.innerHTML = html;
                    } else {
                        content.innerHTML = '<p class="text-gray-500 text-center py-4">هیچ دسته‌ای رزرو نشده است</p>';
                    }

                    document.getElementById('batchesModal').classList.remove('hidden');
                })
                .catch(error => {
                    console.error('Error:', error);
                    document.getElementById('batchesContent').innerHTML =
                        '<p class="text-red-500 text-center py-4">خطا در بارگذاری اطلاعات</p>';
                    document.getElementById('batchesModal').classList.remove('hidden');
                });
        }

        // بستن مودال دسته‌ها
        function closeBatchesModal() {
            document.getElementById('batchesModal').classList.add('hidden');
        }

        // رسم نمودار توزیع سود
        document.addEventListener('DOMContentLoaded', function() {
            @if($order->items->isNotEmpty())
            const ctx = document.getElementById('profitDistributionChart').getContext('2d');

            const labels = @json($order->items->pluck('product.name'));
            const profits = @json($order->items->pluck('profit'));
            const colors = profits.map(p => p >= 0 ? '#10b981' : '#ef4444');

            new Chart(ctx, {
                type: 'bar',
                data: {
                    labels: labels,
                    datasets: [{
                        label: 'سود (تومان)',
                        data: profits,
                        backgroundColor: colors,
                        borderColor: colors.map(c => c.replace('0.8', '1')),
                        borderWidth: 1
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    scales: {
                        y: {
                            beginAtZero: true,
                            ticks: {
                                callback: function(value) {
                                    return value.toLocaleString('fa-IR') + ' تومان';
                                }
                            }
                        }
                    },
                    plugins: {
                        legend: {
                            display: false
                        },
                        tooltip: {
                            callbacks: {
                                label: function(context) {
                                    return 'سود: ' + context.parsed.y.toLocaleString('fa-IR') + ' تومان';
                                }
                            }
                        }
                    }
                }
            });
            @endif
        });

        // مدیریت ارسال فرم
        document.getElementById('itemForm').addEventListener('submit', function(e) {
            e.preventDefault();

            // اعتبارسنجی
            if (!document.getElementById('product_id').value) {
                alert('لطفا محصول را انتخاب کنید');
                return;
            }

            if (!document.getElementById('quantity').value || document.getElementById('quantity').value <= 0) {
                alert('لطفا تعداد معتبر وارد کنید');
                return;
            }

            if (!document.getElementById('unit_price').value || document.getElementById('unit_price').value <= 0) {
                alert('لطفا قیمت معتبر وارد کنید');
                return;
            }

            // ارسال فرم
            this.submit();
        });
    </script>

    <style>
        /* استایل‌های سفارشی */
        #itemModal, #batchesModal {
            display: none;
        }

        #itemModal.hidden, #batchesModal.hidden {
            display: none !important;
        }

        .modal-overlay {
            z-index: 40;
        }

        .modal-container {
            z-index: 50;
        }

        /* انیمیشن مودال */
        @keyframes modalFadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        #itemModal > div, #batchesModal > div {
            animation: modalFadeIn 0.3s ease-out;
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
    </style>
@endsection

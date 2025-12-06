@extends('layouts.sidebar')
@section('title', $product->name)
@section('page-title', $product->name)

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-4 items-center">
            <div>
                <h2 class="text-2xl font-bold text-gray-800">{{ $product->name }}</h2>
                <p class="text-gray-600 mt-1">مشاهده جزئیات کامل محصول</p>
            </div>
            <div class="flex justify-end gap-3">
                <a href="{{ route('products.edit', $product->id) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                    ویرایش محصول
                </a>
                <a href="{{ route('products.index') }}"
                   class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                    </svg>
                    بازگشت به لیست
                </a>
            </div>
        </div>

        <!-- Product Overview -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Info -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Information Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات پایه</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">نام محصول</label>
                            <p class="mt-1 text-lg font-semibold text-gray-900">{{ $product->name }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">کد SKU</label>
                            <p class="mt-1 font-mono text-gray-900 bg-gray-100 px-3 py-1 rounded-lg inline-block">{{ $product->sku }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">بارکد</label>
                            <p class="mt-1 text-gray-900">{{ $product->barcode ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">واحد اندازه‌گیری</label>
                            <p class="mt-1 text-gray-900">{{ $product->unit }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">دسته‌بندی</label>
                            <p class="mt-1 text-gray-900">{{ $product->category->name ?? '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">تأمین‌کننده</label>
                            <p class="mt-1 text-gray-900">{{ $product->supplier->name ?? '-' }}</p>
                        </div>
                    </div>
                    @if($product->description)
                        <div class="mt-4">
                            <label class="block text-sm font-medium text-gray-600">توضیحات</label>
                            <p class="mt-1 text-gray-900">{{ $product->description }}</p>
                        </div>
                    @endif
                </div>

                <!-- Inventory & Pricing Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">موجودی و قیمت‌گذاری</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        <div class="text-center p-4 bg-blue-50 rounded-lg">
                            <p class="text-sm text-blue-600">قیمت فروش</p>
                            <p class="text-2xl font-bold text-blue-700 mt-1">{{ number_format($product->price) }}</p>
                            <p class="text-xs text-blue-500 mt-1">تومان</p>
                        </div>
                        <div class="text-center p-4 bg-green-50 rounded-lg">
                            <p class="text-sm text-green-600">موجودی کل</p>
                            <p class="text-2xl font-bold text-green-700 mt-1">{{ number_format($stats['total_stock']) }}</p>
                            <p class="text-xs text-green-500 mt-1">{{ $product->unit }}</p>
                        </div>
                        <div class="text-center p-4 bg-purple-50 rounded-lg">
                            <p class="text-sm text-purple-600">هزینه میانگین</p>
                            <p class="text-2xl font-bold text-purple-700 mt-1">{{ number_format($stats['average_cost']) }}</p>
                            <p class="text-xs text-purple-500 mt-1">تومان</p>
                        </div>
                        <div class="text-center p-4 bg-orange-50 rounded-lg">
                            <p class="text-sm text-orange-600">درصد سود</p>
                            <p class="text-2xl font-bold {{ $stats['profit_margin'] >= 0 ? 'text-orange-700' : 'text-red-700' }} mt-1">
                                {{ number_format($stats['profit_margin'], 1) }}%
                            </p>
                        </div>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mt-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600">حداقل موجودی</label>
                            <p class="mt-1 text-gray-900">{{ number_format($product->min_stock) }} {{ $product->unit }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">حداکثر موجودی</label>
                            <p class="mt-1 text-gray-900">{{ $product->max_stock ? number_format($product->max_stock) . ' ' . $product->unit : '-' }}</p>
                        </div>
                        <div>
                            <label class="block text-sm font-medium text-gray-600">نقطه سفارش</label>
                            <p class="mt-1 text-gray-900">{{ $product->reorder_point ? number_format($product->reorder_point) . ' ' . $product->unit : '-' }}</p>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Status Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">وضعیت</h3>
                    <div class="space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">وضعیت محصول:</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ $product->status === 'active' ? 'bg-green-100 text-green-800' :
                                   ($product->status === 'inactive' ? 'bg-gray-100 text-gray-800' : 'bg-red-100 text-red-800') }}">
                                {{ $product->status === 'active' ? 'فعال' :
                                   ($product->status === 'inactive' ? 'غیرفعال' : 'متوقف شده') }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">وضعیت موجودی:</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ $stats['stock_status'] === 'in_stock' ? 'bg-green-100 text-green-800' :
                                   ($stats['stock_status'] === 'low_stock' ? 'bg-orange-100 text-orange-800' :
                                   ($stats['stock_status'] === 'out_of_stock' ? 'bg-red-100 text-red-800' : 'bg-blue-100 text-blue-800')) }}">
                                {{ $stats['stock_status_text'] }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">ردیابی موجودی:</span>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ $product->is_trackable ? 'bg-blue-100 text-blue-800' : 'bg-gray-100 text-gray-800' }}">
                                {{ $product->is_trackable ? 'فعال' : 'غیرفعال' }}
                            </span>
                        </div>
                    </div>
                </div>

                <!-- Image Card -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">تصویر محصول</h3>
                    <div class="flex justify-center">
                        @if($product->image)
                            <img src="{{ Storage::url($product->image) }}"
                                 alt="{{ $product->name }}"
                                 class="w-48 h-48 rounded-lg object-cover shadow-md">
                        @else
                            <div class="w-48 h-48 bg-gray-100 rounded-lg flex items-center justify-center">
                                <svg class="w-16 h-16 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16l4.586-4.586a2 2 0 012.828 0L16 16m-2-2l1.586-1.586a2 2 0 012.828 0L20 14m-6-6h.01M6 20h12a2 2 0 002-2V6a2 2 0 00-2-2H6a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                </svg>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">عملیات سریع</h3>
                    <div class="space-y-3">
                        <a href="{{ route('products.transactions', $product->id) }}"
                           class="w-full bg-blue-50 hover:bg-blue-100 text-blue-700 font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"/>
                            </svg>
                            تاریخچه تراکنش‌ها
                        </a>
                        <a href="{{ route('products.batches', $product->id) }}"
                           class="w-full bg-green-50 hover:bg-green-100 text-green-700 font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                            </svg>
                            بچ‌های موجودی
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Warehouse Stock -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="text-lg font-semibold text-gray-800">موجودی در انبارها</h3>
                <span class="text-sm text-gray-500">
            مجموع: {{ number_format($stats['total_stock']) }} {{ $product->unit }}
        </span>
            </div>

            @if($warehouseStock->count() > 0)
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">انبار</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">درصد از کل</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">آخرین بروزرسانی</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @foreach($warehouseStock as $stock)
                            @php
                                $percentage = $stats['total_stock'] > 0
                                    ? round(($stock['quantity'] / $stats['total_stock']) * 100, 1)
                                    : 0;

                                $status = $stock['quantity'] <= 0 ? 'out_of_stock' :
                                         ($stock['quantity'] <= $product->min_stock ? 'low_stock' : 'in_stock');

                                $statusConfig = match($status) {
                                    'out_of_stock' => ['color' => 'red', 'text' => 'ناموجود', 'icon' => 'x-circle'],
                                    'low_stock' => ['color' => 'orange', 'text' => 'موجودی کم', 'icon' => 'exclamation-triangle'],
                                    'in_stock' => ['color' => 'green', 'text' => 'موجود', 'icon' => 'check-circle'],
                                };
                            @endphp

                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                        <span class="text-sm font-medium text-gray-900">{{ $stock['warehouse_name'] }}</span>
                                    </div>
                                </td>

                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                    <span class="text-sm font-bold {{ $stock['quantity'] <= 0 ? 'text-red-600' : 'text-gray-900' }}">
                                        {{ number_format($stock['quantity']) }}
                                    </span>
                                        <span class="text-xs text-gray-500">{{ $product->unit }}</span>
                                    </div>
                                </td>

                                <td class="px-4 py-4 whitespace-nowrap">
                                    <div class="flex items-center gap-2">
                                        <div class="flex-1 bg-gray-200 rounded-full h-2 max-w-[100px]">
                                            <div class="bg-blue-500 h-2 rounded-full transition-all"
                                                 style="width: {{ min($percentage, 100) }}%"></div>
                                        </div>
                                        <span class="text-xs font-medium text-gray-600">{{ $percentage }}%</span>
                                    </div>
                                </td>

                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                    @if($stock['last_updated'])
                                        <div class="flex flex-col">
                                            <span>{{ \Morilog\Jalali\Jalalian::fromCarbon($stock['last_updated'])->format('Y/m/d') }}</span>
                                            <span class="text-xs text-gray-400">{{ \Morilog\Jalali\Jalalian::fromCarbon($stock['last_updated'])->format('H:i') }}</span>
                                        </div>
                                    @else
                                        <span class="text-gray-400">-</span>
                                    @endif
                                </td>

                                <td class="px-4 py-4 whitespace-nowrap">
                                <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-medium bg-{{ $statusConfig['color'] }}-100 text-{{ $statusConfig['color'] }}-800">
                                    <svg class="w-3.5 h-3.5" fill="currentColor" viewBox="0 0 20 20">
                                        @if($statusConfig['icon'] === 'check-circle')
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"/>
                                        @elseif($statusConfig['icon'] === 'exclamation-triangle')
                                            <path fill-rule="evenodd" d="M8.257 3.099c.765-1.36 2.722-1.36 3.486 0l5.58 9.92c.75 1.334-.213 2.98-1.742 2.98H4.42c-1.53 0-2.493-1.646-1.743-2.98l5.58-9.92zM11 13a1 1 0 11-2 0 1 1 0 012 0zm-1-8a1 1 0 00-1 1v3a1 1 0 002 0V6a1 1 0 00-1-1z" clip-rule="evenodd"/>
                                        @else
                                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"/>
                                        @endif
                                    </svg>
                                    {{ $statusConfig['text'] }}
                                </span>
                                </td>

                                <td class="px-4 py-4 whitespace-nowrap text-sm">
                                    <a href="{{ route('warehouses.show', $stock['warehouse_id']) }}"
                                       class="text-blue-600 hover:text-blue-800 font-medium transition-colors">
                                        مشاهده انبار →
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>

                        @if($warehouseStock->count() > 1)
                            <tfoot class="bg-gray-50 border-t-2 border-gray-300">
                            <tr>
                                <td class="px-4 py-3 text-sm font-bold text-gray-700">جمع کل</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                <span class="text-sm font-bold text-gray-900">
                                    {{ number_format($stats['total_stock']) }}
                                </span>
                                    <span class="text-xs text-gray-500 mr-1">{{ $product->unit }}</span>
                                </td>
                                <td class="px-4 py-3 text-sm text-gray-500">100%</td>
                                <td colspan="3"></td>
                            </tr>
                            </tfoot>
                        @endif
                    </table>
                </div>
            @else
                <div class="text-center py-12 text-gray-500">
                    <svg class="w-16 h-16 mx-auto text-gray-300 mb-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                    <p class="text-lg font-medium mb-2">هیچ موجودی در انبارها ثبت نشده است</p>
                    <p class="text-sm">برای شروع، محصول را به یکی از انبارها اضافه کنید</p>
                </div>
            @endif
        </div>



        <!-- Recent Batches -->
        @if($product->inventoryBatches->count() > 0)
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">آخرین بچ‌های موجودی</h3>
                <div class="overflow-x-auto">
                    <table class="w-full">
                        <thead>
                        <tr class="bg-gray-50 border-b border-gray-200">
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شماره بچ</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">انبار</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ دریافت</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ انقضا</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">موجودی باقی‌مانده</th>
                            <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">هزینه واحد</th>
                        </tr>
                        </thead>
                        <tbody class="divide-y divide-gray-200">
                        @foreach($product->inventoryBatches->take(5) as $batch)
                            <tr class="hover:bg-gray-50 transition-colors">
                                <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">
                                    {{ $batch->batch_number }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $batch->warehouse->name ?? '-' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ \Morilog\Jalali\Jalalian::fromCarbon($batch->received_date)->format('Y/m/d') }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ $batch->expiry_date ? \Morilog\Jalali\Jalalian::fromCarbon($batch->expiry_date)->format('Y/m/d') : '-' }}
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap">
                                        <span class="text-sm font-semibold {{ $batch->remaining_quantity <= 0 ? 'text-red-600' : 'text-gray-900' }}">
                                            {{ number_format($batch->remaining_quantity) }}
                                        </span>
                                    <span class="text-xs text-gray-500 mr-1">{{ $product->unit }}</span>
                                </td>
                                <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-600">
                                    {{ number_format($batch->unit_cost) }} تومان
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
                @if($product->inventoryBatches->count() > 5)
                    <div class="mt-4 text-center">
                        <a href="{{ route('products.batches', $product->id) }}"
                           class="text-blue-600 hover:text-blue-800 font-medium text-sm">
                            مشاهده همه بچ‌ها →
                        </a>
                    </div>
                @endif
            </div>
        @endif

        <!-- Notes -->
        @if($product->notes)
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">یادداشت‌ها</h3>
                <p class="text-gray-700 leading-relaxed">{{ $product->notes }}</p>
            </div>
        @endif
    </div>
@endsection

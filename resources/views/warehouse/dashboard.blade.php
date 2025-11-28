@extends('layouts.sidebar')

@section('title', 'داشبورد انبار')
@section('page-title', 'داشبورد انبار')

@section('content')
    <div class="min-h-screen bg-gradient-to-br from-zinc-100 to-gray-200 space-y-6 p-4 md:p-6">

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-5">
            <!-- Total Warehouses -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-600 text-xs font-medium mb-1">انبارهای فعال</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $totalWarehouses }}</h3>
                        <p class="text-xs text-gray-400 mt-1">انبار</p>
                    </div>
                    <div class="bg-blue-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Products -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-600 text-xs font-medium mb-1">کل موجودی</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($totalProducts) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">واحد کالا</p>
                    </div>
                    <div class="bg-green-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Value -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-600 text-xs font-medium mb-1">ارزش کل موجودی</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ number_format($totalValue) }}</h3>
                        <p class="text-xs text-gray-400 mt-1">تومان</p>
                    </div>
                    <div class="bg-purple-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Orders Stats -->
            <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200 hover:shadow-md transition-shadow">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-600 text-xs font-medium mb-1">سفارشات این هفته</p>
                        <h3 class="text-2xl font-bold text-gray-800">{{ $shippedOrders }}</h3>
                        <p class="text-xs text-gray-400 mt-1">سفارش ارسال شده</p>
                    </div>
                    <div class="bg-orange-50 p-3 rounded-lg">
                        <svg class="w-6 h-6 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Order Status Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Pending Orders -->
            <div class="bg-gradient-to-br from-yellow-500 to-yellow-600 text-white p-4 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-yellow-100 text-sm">در انتظار</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $pendingOrders }}</h3>
                    </div>
                    <div class="bg-yellow-400/30 p-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Preparing Orders -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-4 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">در حال آماده‌سازی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $preparingOrders }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Ready to Ship -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-4 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">آماده ارسال</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $readyOrders }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Shipped Orders -->
            <div class="bg-gradient-to-br from-indigo-500 to-indigo-600 text-white p-4 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-indigo-100 text-sm">ارسال شده</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $shippedOrders }}</h3>
                    </div>
                    <div class="bg-indigo-400/30 p-2 rounded-lg">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Charts & Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Weekly Transactions Chart -->
                <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
                    <div class="flex items-center justify-between mb-5">
                        <h3 class="text-base font-semibold text-gray-800">تراکنش‌های هفته جاری</h3>
                        <div class="flex gap-2">
                            <button class="text-xs px-3 py-1 bg-blue-100 text-blue-600 rounded-lg font-medium">هفته</button>
                            <button class="text-xs px-3 py-1 bg-gray-100 text-gray-600 rounded-lg font-medium">ماه</button>
                        </div>
                    </div>
                    <div id="weeklyChart" style="height: 280px;"></div>
                </div>

                <!-- Recent Transactions -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
                    <div class="p-5 border-b border-zinc-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-800">آخرین تراکنش‌ها</h3>
                            <a href="{{ route('warehouse-transactions.index') }}" class="text-blue-600 hover:text-blue-700 text-xs flex items-center gap-1">
                                مشاهده همه
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="divide-y divide-zinc-200">
                        @forelse($todayTransactions as $transaction)
                            <div class="p-4 hover:bg-zinc-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 rounded-lg flex items-center justify-center
                                            {{ $transaction->transaction_type === 'IN' ? 'bg-green-100 text-green-600' : 'bg-red-100 text-red-600' }}">
                                            <svg class="w-4.5 h-4.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                @if($transaction->transaction_type === 'IN')
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                                                @else
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                                                @endif
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">{{ $transaction->product->name ?? 'نامشخص' }}</p>
                                            <p class="text-xs text-gray-500">{{ $transaction->warehouse->name ?? 'نامشخص' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-sm font-semibold {{ $transaction->transaction_type === 'IN' ? 'text-green-600' : 'text-red-600' }}">
                                            {{ $transaction->transaction_type === 'IN' ? '+' : '-' }}{{ number_format($transaction->quantity) }}
                                        </p>
                                        <span class="text-xs px-2 py-0.5 rounded-full
                                            {{ $transaction->transaction_type === 'IN' ? 'bg-green-50 text-green-600' : 'bg-red-50 text-red-600' }} font-medium">
                                            {{ $transaction->transaction_type_text }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-400">
                                <p class="text-sm">تراکنشی امروز ثبت نشده است</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

            <!-- Right Column -->
            <div class="space-y-6">
                <!-- My Assigned Orders -->
                @if($myAssignedOrders->count() > 0)
                    <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
                        <div class="p-5 border-b border-zinc-200">
                            <h3 class="text-base font-semibold text-gray-800">سفارشات محول شده به من</h3>
                        </div>
                        <div class="divide-y divide-zinc-200">
                            @foreach($myAssignedOrders as $order)
                                <div class="p-4 hover:bg-zinc-50 transition-colors">
                                    <div class="flex items-center justify-between mb-2">
                                        <span class="text-sm font-medium text-gray-800">#{{ $order->order_number }}</span>
                                        <span class="text-xs px-2 py-1 rounded-full bg-blue-50 text-blue-600">
                                            {{ $order->warehouse_status_label }}
                                        </span>
                                    </div>
                                    <p class="text-xs text-gray-600 mb-2">{{ $order->customer->name ?? 'مشتری نامشخص' }}</p>
                                    <div class="flex justify-between items-center">
                                        <span class="text-sm font-semibold text-gray-800">{{ number_format($order->final_price) }} تومان</span>
                                        <a href="{{ route('orders.show', $order->id) }}" class="text-blue-600 hover:text-blue-800 text-xs">
                                            مشاهده
                                        </a>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Low Stock Products -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
                    <div class="p-5 border-b border-zinc-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-800">کالاهای کم موجود</h3>
                            <a href="{{ route('products.low-stock') }}" class="text-orange-600 hover:text-orange-700 text-xs flex items-center gap-1">
                                مشاهده همه
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="divide-y divide-zinc-200">
                        @forelse($lowStockProducts as $item)
                            <div class="p-4 hover:bg-zinc-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-orange-50 rounded-lg flex items-center justify-center">
                                            <svg class="w-4.5 h-4.5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">{{ $item->product->name ?? 'نامشخص' }}</p>
                                            <p class="text-xs text-gray-500">{{ $item->warehouse->name ?? 'نامشخص' }}</p>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-sm font-semibold text-orange-600">{{ $item->physical_quantity }} عدد</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-400">
                                <p class="text-sm">همه محصولات موجود هستند ✅</p>
                            </div>
                        @endforelse
                    </div>
                </div>

                <!-- Expiring Batches -->
                <div class="bg-white rounded-xl shadow-sm overflow-hidden border border-zinc-200">
                    <div class="p-5 border-b border-zinc-200">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-semibold text-gray-800">بچ‌های در حال انقضا</h3>
                            <a href="{{ route('inventories-batches.expiring') }}" class="text-red-600 hover:text-red-700 text-xs flex items-center gap-1">
                                مشاهده همه
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                                </svg>
                            </a>
                        </div>
                    </div>
                    <div class="divide-y divide-zinc-200">
                        @forelse($expiringBatches as $batch)
                            <div class="p-4 hover:bg-zinc-50 transition-colors">
                                <div class="flex items-center justify-between">
                                    <div class="flex items-center gap-3">
                                        <div class="w-9 h-9 bg-red-50 rounded-lg flex items-center justify-center">
                                            <svg class="w-4.5 h-4.5 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">{{ $batch->product->name ?? 'نامشخص' }}</p>
                                            <p class="text-xs text-gray-500">{{ $batch->batch_number }}</p>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-sm font-semibold text-red-600">{{ $batch->days_until_expiry }} روز</p>
                                        <p class="text-xs text-gray-400">{{ $batch->remaining_quantity }} عدد</p>
                                    </div>
                                </div>
                            </div>
                        @empty
                            <div class="p-8 text-center text-gray-400">
                                <p class="text-sm">بچ در حال انقضا وجود ندارد ✅</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="bg-white rounded-xl shadow-sm p-5 border border-zinc-200">
            <h3 class="text-base font-semibold text-gray-800 mb-4">دسترسی سریع</h3>
            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-6 gap-3">
                <!-- Receive Goods -->
                <a href="{{ route('warehouses.receive-form', auth()->user()->warehouse_id ?? 1) }}"
                   class="flex flex-col items-center gap-2 p-3 bg-green-50 rounded-lg hover:bg-green-100 transition-colors group">
                    <div class="w-11 h-11 bg-green-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16V4m0 0L3 8m4-4l4 4m6 0v12m0 0l4-4m-4 4l-4-4"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">دریافت کالا</span>
                </a>

                <!-- Issue Goods -->
                <a href="{{ route('warehouses.issue-form', auth()->user()->warehouse_id ?? 1) }}"
                   class="flex flex-col items-center gap-2 p-3 bg-red-50 rounded-lg hover:bg-red-100 transition-colors group">
                    <div class="w-11 h-11 bg-red-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 13l-5 5m0 0l-5-5m5 5V6"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">صدور کالا</span>
                </a>

                <!-- Transfer Goods -->
                <a href="{{ route('warehouses.transfer-form', auth()->user()->warehouse_id ?? 1) }}"
                   class="flex flex-col items-center gap-2 p-3 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors group">
                    <div class="w-11 h-11 bg-blue-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7h12m0 0l-4-4m4 4l-4 4m0 6H4m0 0l4 4m-4-4l4-4"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">انتقال کالا</span>
                </a>

                <!-- Adjust Inventory -->
                <a href="{{ route('warehouses.adjust-form', auth()->user()->warehouse_id ?? 1) }}"
                   class="flex flex-col items-center gap-2 p-3 bg-orange-50 rounded-lg hover:bg-orange-100 transition-colors group">
                    <div class="w-11 h-11 bg-orange-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">تعدیل موجودی</span>
                </a>

                <!-- Warehouse Orders -->
                <a href="{{ route('warehouse.orders') }}"
                   class="flex flex-col items-center gap-2 p-3 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors group">
                    <div class="w-11 h-11 bg-purple-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">سفارشات انبار</span>
                </a>

                <!-- Inventory Report -->
                <a href="{{ route('reports.inventories') }}"
                   class="flex flex-col items-center gap-2 p-3 bg-indigo-50 rounded-lg hover:bg-indigo-100 transition-colors group">
                    <div class="w-11 h-11 bg-indigo-500 rounded-lg flex items-center justify-center group-hover:scale-105 transition-transform">
                        <svg class="w-5 h-5 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                    <span class="text-xs font-medium text-gray-700">گزارش موجودی</span>
                </a>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/apexcharts"></script>
    <script>
        // Weekly Transactions Chart
        document.addEventListener('DOMContentLoaded', function() {
            @if(isset($weeklyChart))
            const weeklyOptions = {
                series: [
                    {
                        name: 'دریافت',
                        data: {!! json_encode($weeklyChart->pluck('receive')) !!}
                    },
                    {
                        name: 'صدور',
                        data: {!! json_encode($weeklyChart->pluck('issue')) !!}
                    }
                ],
                chart: {
                    type: 'bar',
                    height: 280,
                    fontFamily: 'Vazirmatn, Tahoma, sans-serif',
                    toolbar: { show: false },
                    stacked: false
                },
                plotOptions: {
                    bar: {
                        horizontal: false,
                        columnWidth: '55%',
                        borderRadius: 4
                    },
                },
                dataLabels: { enabled: false },
                stroke: {
                    show: true,
                    width: 2,
                    colors: ['transparent']
                },
                colors: ['#10b981', '#ef4444'],
                xaxis: {
                    categories: {!! json_encode($weeklyChart->pluck('label')) !!},
                    labels: {
                        style: {
                            fontSize: '11px',
                            colors: ['#6b7280']
                        }
                    }
                },
                yaxis: {
                    title: {
                        text: 'تعداد تراکنش',
                        style: {
                            fontSize: '11px',
                            color: '#6b7280'
                        }
                    },
                    labels: {
                        formatter: function(value) {
                            return value.toLocaleString('fa-IR');
                        },
                        style: {
                            fontSize: '10px',
                            colors: ['#6b7280']
                        }
                    }
                },
                fill: {
                    opacity: 1
                },
                tooltip: {
                    y: {
                        formatter: function(value) {
                            return value.toLocaleString('fa-IR') + ' واحد';
                        }
                    }
                },
                grid: {
                    borderColor: '#e5e7eb',
                    strokeDashArray: 6
                },
                legend: {
                    position: 'top',
                    horizontalAlign: 'left',
                    fontSize: '12px',
                    markers: {
                        width: 8,
                        height: 8,
                        radius: 4
                    }
                }
            };

            const weeklyChart = new ApexCharts(document.querySelector("#weeklyChart"), weeklyOptions);
            weeklyChart.render();
            @endif
        });

        // Auto-refresh every 2 minutes
        function refreshDashboard() {
            fetch(window.location.href)
                .then(response => response.text())
                .then(html => {
                    const parser = new DOMParser();
                    const doc = parser.parseFromString(html, 'text/html');

                    // Update stats cards
                    const stats = doc.querySelectorAll('[class*="text-2xl"]');
                    if (stats.length > 0) {
                        document.querySelectorAll('.bg-white .text-2xl').forEach((el, index) => {
                            if (stats[index]) {
                                el.textContent = stats[index].textContent;
                            }
                        });
                    }
                })
                .catch(error => console.error('Error refreshing dashboard:', error));
        }

        // Refresh every 2 minutes
        setInterval(refreshDashboard, 120000);
    </script>
@endpush

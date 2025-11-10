@extends('layouts.sidebar')
@section('title', 'جزئیات محصول: ' . $product->name)
@section('page-title', 'جزئیات محصول: ' . $product->name)
@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                جزئیات محصول: {{ $product->name }}
            </h2>
            <a href="{{ route('products.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- کارت اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
                    <!-- بخش اصلی -->
                    <div class="lg:col-span-2 space-y-6">
                        <!-- هدر محصول -->
                        <div class="flex items-start justify-between">
                            <div class="flex items-center gap-4">
                                @if($product->image)
                                    <img src="{{ Storage::url($product->image) }}"
                                         alt="{{ $product->name }}"
                                         class="w-20 h-20 rounded-lg object-cover shadow-md">
                                @else
                                    <div class="w-20 h-20 bg-gradient-to-br from-gray-300 to-gray-400 dark:from-gray-700 dark:to-gray-800 rounded-lg flex items-center justify-center shadow-md">
                                        <i class="fas fa-box text-gray-500 dark:text-gray-400 text-3xl"></i>
                                    </div>
                                @endif
                                <div>
                                    <h1 class="text-2xl font-bold text-gray-900 dark:text-white">{{ $product->name }}</h1>
                                    <p class="text-gray-600 dark:text-gray-400 font-mono">SKU: {{ $product->sku }}</p>
                                    <div class="flex gap-2 mt-2">
                                    <span class="bg-{{ $product->stock_status_color }}-100 text-{{ $product->stock_status_color }}-800 text-sm px-3 py-1 rounded-full shadow-sm dark:bg-{{ $product->stock_status_color }}-900 dark:text-{{ $product->stock_status_color }}-300">
                                        {{ $product->stock_status_text }}
                                    </span>
                                        @if(!$product->is_active)
                                            <span class="bg-gray-100 text-gray-800 text-sm px-3 py-1 rounded-full shadow-sm dark:bg-gray-900 dark:text-gray-300">
                                            غیرفعال
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- شبکه اطلاعات -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- اطلاعات محصول -->
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-4 pb-3 border-b border-blue-200 dark:border-blue-700 flex items-center gap-2">
                                    اطلاعات محصول
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">نام محصول:</label>
                                        <p class="font-medium text-gray-900 dark:text-white mt-1">{{ $product->name }}</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">SKU:</label>
                                        <p class="font-mono text-gray-900 dark:text-white mt-1">{{ $product->sku }}</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">دسته‌بندی:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ $product->category ?? 'ندارد' }}</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">واحد:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ $product->unit }}</p>
                                    </div>
                                </div>
                            </div>

                            <!-- قیمت‌گذاری -->
                            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-green-800 dark:text-green-300 mb-4 pb-3 border-b border-green-200 dark:border-green-700 flex items-center gap-2">
                                    قیمت‌گذاری
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">قیمت فروش:</label>
                                        <p class="text-2xl font-bold text-green-600 mt-1">{{ number_format($product->price) }} تومان</p>
                                    </div>
                                    @if($product->cost_price)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">قیمت تمام شده:</label>
                                            <p class="text-lg text-gray-900 dark:text-white mt-1">{{ number_format($product->cost_price) }} تومان</p>
                                        </div>
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">سود:</label>
                                            <p class="text-lg font-bold text-blue-600 mt-1">{{ number_format($product->profit) }} تومان</p>
                                        </div>
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">حاشیه سود:</label>
                                            <p class="text-lg font-bold text-green-600 mt-1">{{ number_format($product->profit_margin, 1) }}%</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- موجودی -->
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-300 mb-4 pb-3 border-b border-purple-200 dark:border-purple-700 flex items-center gap-2">
                                    موجودی
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">موجودی فعلی:</label>
                                        <p class="text-2xl font-bold text-purple-700 dark:text-purple-300 mt-1">
                                            {{ number_format($product->stock_quantity) }}
                                            <span class="text-sm font-normal text-gray-600 dark:text-gray-400">{{ $product->unit }}</span>
                                        </p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">حداقل موجودی:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ number_format($product->min_stock) }} {{ $product->unit }}</p>
                                    </div>
                                    @if($product->inventory_value)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">ارزش موجودی:</label>
                                            <p class="text-lg font-bold text-purple-600 mt-1">{{ number_format($product->inventory_value) }} تومان</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- اطلاعات تکمیلی -->
                            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-300 mb-4 pb-3 border-b border-indigo-200 dark:border-indigo-700 flex items-center gap-2">
                                    اطلاعات تکمیلی
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">تامین‌کننده:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">{{ $product->supplier->name ?? 'ندارد' }}</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">وضعیت:</label>
                                        <p class="mt-1">
                                            @if($product->is_active)
                                                <span class="bg-green-100 text-green-800 px-3 py-1 rounded-full text-sm shadow-sm dark:bg-green-900 dark:text-green-300">فعال</span>
                                            @else
                                                <span class="bg-gray-100 text-gray-800 px-3 py-1 rounded-full text-sm shadow-sm dark:bg-gray-900 dark:text-gray-300">غیرفعال</span>
                                            @endif
                                        </p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">تاریخ ایجاد:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($product->created_at)</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">آخرین بروزرسانی:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($product->updated_at)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- توضیحات -->
                        @if($product->description)
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center gap-2">
                                    توضیحات محصول
                                </h3>
                                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line leading-relaxed">{{ $product->description }}</p>
                            </div>
                        @endif

                        <!-- یادداشت‌ها -->
                        @if($product->notes)
                            <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900/20 dark:to-yellow-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-yellow-800 dark:text-yellow-300 mb-3 flex items-center gap-2">
                                    یادداشت‌ها
                                </h3>
                                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line leading-relaxed">{{ $product->notes }}</p>
                            </div>
                        @endif
                    </div>

                    <!-- سایدبار -->
                    <div class="space-y-6">
                        <!-- عملیات -->
                        <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-5 rounded-xl shadow-md">
                            <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-4 flex items-center gap-2">
                                عملیات
                            </h3>
                            <div class="space-y-3">
                                <a href="{{ route('products.edit', $product->id) }}"
                                   class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-lg block text-center transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    ویرایش محصول
                                </a>
                                <form action="{{ route('products.destroy', $product->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                                            onclick="return confirm('آیا از حذف این محصول اطمینان دارید؟')">
                                        حذف محصول
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- آمار فروش -->
                        @if($product->orderItems->count() > 0)
                            <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-4 flex items-center gap-2">
                                    آمار فروش
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-700 dark:text-gray-300">تعداد فروش:</span>
                                        <span class="font-bold text-blue-700 dark:text-blue-300">{{ $product->orderItems->sum('quantity') }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700 dark:text-gray-300">تعداد سفارشات:</span>
                                        <span class="font-bold text-blue-700 dark:text-blue-300">{{ $product->orderItems->count() }}</span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span class="text-gray-700 dark:text-gray-300">درآمد کل:</span>
                                        <span class="font-bold text-green-600">
                                        {{ number_format($product->orderItems->sum(fn($item) => $item->quantity * $item->price)) }} تومان
                                    </span>
                                    </div>
                                </div>
                            </div>
                        @endif

                        <!-- اطلاعات انبار -->
                        @if($product->inventory)
                            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-green-800 dark:text-green-300 mb-4 flex items-center gap-2">
                                    اطلاعات انبار
                                </h3>
                                <div class="space-y-3 text-sm">
                                    <div class="flex justify-between">
                                        <span class="text-gray-700 dark:text-gray-300">مکان:</span>
                                        <span class="font-medium text-green-700 dark:text-green-300">{{ $product->inventory->location }}</span>
                                    </div>
                                    @if($product->inventory->batch_number)
                                        <div class="flex justify-between">
                                            <span class="text-gray-700 dark:text-gray-300">شماره بچ:</span>
                                            <span class="font-medium text-green-700 dark:text-green-300">{{ $product->inventory->batch_number }}</span>
                                        </div>
                                    @endif
                                    @if($product->inventory->expiry_date)
                                        <div class="flex justify-between">
                                            <span class="text-gray-700 dark:text-gray-300">تاریخ انقضا:</span>
                                            <span class="font-medium {{ $product->inventory->is_expired ? 'text-red-600' : 'text-green-700 dark:text-green-300' }}">
                                            @jalali($product->inventory->expiry_date)
                                        </span>
                                        </div>
                                    @endif
                                </div>
                                <a href="{{ route('inventory.edit', $product->inventory->id) }}"
                                   class="w-full bg-blue-500 hover:bg-blue-600 text-white text-center font-bold py-3 px-4 rounded-lg block mt-4 transition-all shadow-md hover:shadow-lg">
                                    مدیریت انبار
                                </a>
                            </div>
                        @else
                            <div class="bg-gradient-to-br from-orange-50 to-orange-100 dark:from-orange-900/20 dark:to-orange-800/20 p-5 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-orange-800 dark:text-orange-300 mb-4 flex items-center gap-2">
                                    اطلاعات انبار
                                </h3>
                                <p class="text-sm text-orange-600 dark:text-orange-400 mb-4">این محصول در انبار ثبت نشده است.</p>
                                <a href="{{ route('inventory.create') }}"
                                   class="w-full bg-orange-500 hover:bg-orange-600 text-white text-center font-bold py-3 px-4 rounded-lg block transition-all shadow-md hover:shadow-lg">
                                    افزودن به انبار
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

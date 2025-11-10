@extends('layouts.sidebar')
@section('title', 'جزئیات تامین‌کننده: ' . $supplier->name)
@section('page-title', 'جزئیات تامین‌کننده: ' . $supplier->name)
@section('content')
    <div class="max-w-6xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                جزئیات تامین‌کننده: {{ $supplier->name }}
            </h2>
            <a href="{{ route('suppliers.index') }}"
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
                        <!-- هدر تامین‌کننده -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-6 rounded-xl shadow-md">
                            <div class="flex items-start justify-between">
                                <div>
                                    <h1 class="text-2xl font-bold text-blue-800 dark:text-blue-300">{{ $supplier->name }}</h1>
                                    @if($supplier->company_name)
                                        <p class="text-lg text-blue-600 dark:text-blue-400 mt-1">{{ $supplier->company_name }}</p>
                                    @endif
                                    <div class="flex gap-3 mt-3">
                                    <span class="bg-{{ $supplier->status_color }}-100 text-{{ $supplier->status_color }}-800 px-3 py-1.5 rounded-full text-sm font-medium shadow-sm dark:bg-{{ $supplier->status_color }}-900 dark:text-{{ $supplier->status_color }}-300">
                                        {{ $supplier->status_text }}
                                    </span>
                                        @if($supplier->contact_person)
                                            <span class="bg-indigo-100 text-indigo-800 px-3 py-1.5 rounded-full text-sm font-medium shadow-sm dark:bg-indigo-900 dark:text-indigo-300">
                                            مخاطب: {{ $supplier->contact_person }}
                                        </span>
                                        @endif
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- شبکه اطلاعات -->
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- اطلاعات تماس -->
                            <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-300 mb-5 pb-3 border-b border-indigo-200 dark:border-indigo-700 flex items-center gap-2">
                                    اطلاعات تماس
                                </h3>
                                <div class="space-y-4 text-sm">
                                    @if($supplier->email)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">ایمیل:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->email }}</p>
                                        </div>
                                    @endif
                                    @if($supplier->phone)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">تلفن:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->phone }}</p>
                                        </div>
                                    @endif
                                    @if($supplier->website)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">وبسایت:</label>
                                            <a href="{{ $supplier->website }}" target="_blank" class="text-indigo-600 hover:text-indigo-800 underline mt-1 block">
                                                {{ $supplier->website }}
                                            </a>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- آدرس -->
                            <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-300 mb-5 pb-3 border-b border-purple-200 dark:border-purple-700 flex items-center gap-2">
                                    آدرس
                                </h3>
                                <div class="space-y-4 text-sm">
                                    @if($supplier->address)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">آدرس:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->address }}</p>
                                        </div>
                                    @endif
                                    @if($supplier->city)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">شهر:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->city }}</p>
                                        </div>
                                    @endif
                                    @if($supplier->country)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">کشور:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->country }}</p>
                                        </div>
                                    @endif
                                    @if($supplier->postal_code)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">کد پستی:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->postal_code }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- اطلاعات مالی -->
                            <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-green-800 dark:text-green-300 mb-5 pb-3 border-b border-green-200 dark:border-green-700 flex items-center gap-2">
                                    اطلاعات مالی
                                </h3>
                                <div class="space-y-4 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">مانده حساب:</label>
                                        <p class="text-xl font-bold mt-1 {{ $supplier->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                            {{ number_format($supplier->balance) }} تومان
                                        </p>
                                    </div>
                                    @if($supplier->tax_number)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">شماره مالیاتی:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->tax_number }}</p>
                                        </div>
                                    @endif
                                    @if($supplier->payment_terms)
                                        <div>
                                            <label class="font-medium text-gray-700 dark:text-gray-300">شرایط پرداخت:</label>
                                            <p class="text-gray-900 dark:text-white mt-1">{{ $supplier->payment_terms }}</p>
                                        </div>
                                    @endif
                                </div>
                            </div>

                            <!-- اطلاعات زمانی -->
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-5 pb-3 border-b border-gray-200 dark:border-gray-700 flex items-center gap-2">
                                    اطلاعات زمانی
                                </h3>
                                <div class="space-y-4 text-sm">
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">تاریخ ایجاد:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($supplier->created_at)</p>
                                    </div>
                                    <div>
                                        <label class="font-medium text-gray-700 dark:text-gray-300">آخرین ویرایش:</label>
                                        <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($supplier->updated_at)</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- توضیحات -->
                        @if($supplier->notes)
                            <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center gap-2">
                                    توضیحات
                                </h3>
                                <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line leading-relaxed">{{ $supplier->notes }}</p>
                            </div>
                        @endif

                        <!-- محصولات تامین‌کننده -->
                        @if($supplier->products->count() > 0)
                            <div class="bg-gradient-to-br from-teal-50 to-teal-100 dark:from-teal-900/20 dark:to-teal-800/20 p-6 rounded-xl shadow-md">
                                <h3 class="text-lg font-semibold text-teal-800 dark:text-teal-300 mb-5 pb-3 border-b border-teal-200 dark:border-teal-700 flex items-center gap-2">
                                    محصولات این تامین‌کننده ({{ $supplier->products_count }})
                                </h3>
                                <div class="overflow-x-auto">
                                    <table class="w-full table-auto text-sm">
                                        <thead>
                                        <tr class="bg-teal-200 dark:bg-teal-800/50">
                                            <th class="px-4 py-3 text-right font-medium text-teal-900 dark:text-teal-100">نام محصول</th>
                                            <th class="px-4 py-3 text-right font-medium text-teal-900 dark:text-teal-100">SKU</th>
                                            <th class="px-4 py-3 text-right font-medium text-teal-900 dark:text-teal-100">قیمت</th>
                                            <th class="px-4 py-3 text-right font-medium text-teal-900 dark:text-teal-100">موجودی</th>
                                        </tr>
                                        </thead>
                                        <tbody class="divide-y divide-teal-200 dark:divide-teal-700">
                                        @foreach($supplier->products as $product)
                                            <tr class="hover:bg-teal-50 dark:hover:bg-teal-800/30 transition-colors">
                                                <td class="px-4 py-3">
                                                    <a href="{{ route('products.show', $product->id) }}" class="text-teal-600 hover:text-teal-800 font-medium">
                                                        {{ $product->name }}
                                                    </a>
                                                </td>
                                                <td class="px-4 py-3 font-mono text-gray-700 dark:text-gray-300">{{ $product->sku }}</td>
                                                <td class="px-4 py-3 text-green-600 font-medium">{{ number_format($product->price) }} تومان</td>
                                                <td class="px-4 py-3">
                                                    <span class="bg-{{ $product->stock_status_color }}-100 text-{{ $product->stock_status_color }}-800 text-xs px-2.5 py-1 rounded-full shadow-sm dark:bg-{{ $product->stock_status_color }}-900 dark:text-{{ $product->stock_status_color }}-300">
                                                        {{ number_format($product->stock_quantity) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        @endif
                    </div>

                    <!-- سایدبار -->
                    <div class="space-y-6">
                        <!-- عملیات -->
                        <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 dark:from-yellow-900/20 dark:to-yellow-800/20 p-5 rounded-xl shadow-md">
                            <h3 class="text-lg font-semibold text-yellow-800 dark:text-yellow-300 mb-4 flex items-center gap-2">
                                عملیات
                            </h3>
                            <div class="space-y-3">
                                <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                   class="w-full bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-3 px-4 rounded-lg block text-center transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2">
                                    ویرایش تامین‌کننده
                                </a>
                                <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="inline">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit"
                                            class="w-full bg-red-500 hover:bg-red-600 text-white font-bold py-3 px-4 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center justify-center gap-2"
                                            onclick="return confirm('آیا از حذف این تامین‌کننده اطمینان دارید؟')">
                                        حذف تامین‌کننده
                                    </button>
                                </form>
                            </div>
                        </div>

                        <!-- آمار -->
                        <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-5 rounded-xl shadow-md">
                            <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-4 flex items-center gap-2">
                                آمار
                            </h3>
                            <div class="space-y-3 text-sm">
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">تعداد محصولات:</span>
                                    <span class="font-bold text-blue-700 dark:text-blue-300">{{ $supplier->products_count }}</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">مجموع ارزش موجودی:</span>
                                    <span class="font-bold text-green-600">{{ number_format($supplier->total_products_value) }} تومان</span>
                                </div>
                                <div class="flex justify-between">
                                    <span class="text-gray-700 dark:text-gray-300">مانده حساب:</span>
                                    <span class="font-bold {{ $supplier->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                    {{ number_format($supplier->balance) }} تومان
                                </span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

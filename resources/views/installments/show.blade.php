@extends('layouts.sidebar')

@section('title', 'جزئیات قسط')
@section('page-title', 'جزئیات قسط')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">جزئیات قسط</h1>
                <p class="text-gray-600 mt-1">مشاهده اطلاعات کامل قسط شماره {{ $installment->id }}</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('installments.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>

                <a href="{{ route('installments.edit', $installment->id) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    ویرایش
                </a>

                @if($installment->paid_amount < $installment->amount)
                    <a href="{{ route('payments.create') }}?installment_id={{ $installment->id }}&customer_id={{ $installment->customer_id }}"
                       class="bg-green-500 hover:bg-green-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                        </svg>
                        ثبت پرداخت
                    </a>
                @endif

                <button onclick="window.print()"
                        class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    چاپ
                </button>
            </div>
        </div>

        <!-- Installment Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات اصلی قسط</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">شماره قسط</label>
                            <p class="text-lg font-bold text-gray-800">#{{ $installment->id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">وضعیت</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ $installment->status == 'paid' ? 'bg-green-100 text-green-800' :
                                   ($installment->status == 'partial' ? 'bg-yellow-100 text-yellow-800' :
                                   ($installment->status == 'overdue' ? 'bg-red-100 text-red-800' :
                                   'bg-gray-100 text-gray-800')) }}">
                                {{ $installment->status == 'paid' ? 'پرداخت شده' :
                                   ($installment->status == 'partial' ? 'نیمه پرداخت شده' :
                                   ($installment->status == 'overdue' ? 'معوقه' : 'پرداخت نشده')) }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">مبلغ قسط</label>
                            <p class="text-2xl font-bold text-blue-600">
                                <span dir="ltr">{{ number_format($installment->amount) }}</span>
                                <span class="text-sm font-normal text-gray-500">تومان</span>
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">مبلغ پرداخت شده</label>
                            <p class="text-xl font-bold text-green-600">
                                <span dir="ltr">{{ number_format($installment->paid_amount) }}</span>
                                <span class="text-sm font-normal text-gray-500">تومان</span>
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">مانده</label>
                            <p class="text-xl font-bold text-orange-600">
                                <span dir="ltr">{{ number_format($installment->amount - $installment->paid_amount) }}</span>
                                <span class="text-sm font-normal text-gray-500">تومان</span>
                            </p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">تاریخ سررسید</label>
                            <p class="text-lg text-gray-800">
                                {{ $installment->due_date->format('Y/m/d') }}
                                @if($installment->due_date->isPast() && $installment->status != 'paid')
                                    <span class="text-xs text-red-500 block">معوقه</span>
                                @endif
                            </p>
                        </div>
                    </div>

                    <!-- Progress Bar -->
                    <div class="mt-4">
                        <div class="flex justify-between text-sm text-gray-600 mb-1">
                            <span>پیشرفت پرداخت</span>
                            <span>{{ number_format(($installment->paid_amount / $installment->amount) * 100, 1) }}%</span>
                        </div>
                        <div class="w-full bg-gray-200 rounded-full h-2">
                            <div class="bg-green-500 h-2 rounded-full"
                                 style="width: {{ $installment->amount > 0 ? ($installment->paid_amount / $installment->amount) * 100 : 0 }}%">
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Related Information -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات مرتبط</h3>
                    <div class="space-y-4">
                        <!-- Customer Info -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-blue-100 rounded-lg">
                                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">مشتری</p>
                                    <p class="text-sm text-gray-600">{{ $installment->customer->name }}</p>
                                </div>
                            </div>
                            <a href="{{ route('customers.show', $installment->customer->id) }}"
                               class="text-blue-500 hover:text-blue-600 text-sm font-medium">
                                مشاهده پروفایل
                            </a>
                        </div>

                        <!-- Order Info -->
                        <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                            <div class="flex items-center gap-3">
                                <div class="p-2 bg-green-100 rounded-lg">
                                    <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                    </svg>
                                </div>
                                <div>
                                    <p class="text-sm font-medium text-gray-800">سفارش مرتبط</p>
                                    <p class="text-sm text-gray-600">شماره {{ $installment->order->order_number }}</p>
                                </div>
                            </div>
                            <a href="{{ route('orders.show', $installment->order->id) }}"
                               class="text-green-500 hover:text-green-600 text-sm font-medium">
                                مشاهده سفارش
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Payment History -->
                @if($installment->payments && $installment->payments->count() > 0)
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-4">تاریخچه پرداخت‌ها</h3>
                        <div class="space-y-3">
                            @foreach($installment->payments as $payment)
                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg">
                                    <div class="flex items-center gap-3">
                                        <div class="p-2 bg-green-100 rounded-lg">
                                            <svg class="w-4 h-4 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                            </svg>
                                        </div>
                                        <div>
                                            <p class="text-sm font-medium text-gray-800">
                                                پرداخت شماره {{ $payment->id }}
                                            </p>
                                            <p class="text-xs text-gray-500">
                                                {{ $payment->created_at->format('Y/m/d H:i') }} -
                                                {{ \App\Enums\PaymentMethod::from($payment->method)->label() }}
                                            </p>
                                        </div>
                                    </div>
                                    <div class="text-left">
                                        <p class="text-sm font-medium text-green-600">
                                            <span dir="ltr">{{ number_format($payment->amount) }}</span>
                                        </p>
                                        <p class="text-xs text-gray-500">تومان</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                @endif

                <!-- Description -->
                @if($installment->description)
                    <div class="bg-white rounded-xl shadow-lg p-6">
                        <h3 class="text-lg font-semibold text-gray-800 mb-3">توضیحات</h3>
                        <p class="text-gray-700 leading-relaxed">{{ $installment->description }}</p>
                    </div>
                @endif
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">عملیات سریع</h3>
                    <div class="space-y-3">
                        @if($installment->paid_amount < $installment->amount)
                            <a href="{{ route('payments.create') }}?installment_id={{ $installment->id }}&customer_id={{ $installment->customer_id }}"
                               class="w-full bg-green-500 hover:bg-green-600 text-white py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2 text-sm font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                </svg>
                                ثبت پرداخت
                            </a>
                        @endif

                        <form action="{{ route('installments.destroy', $installment->id) }}" method="POST" class="inline w-full"
                              onsubmit="return confirm('آیا از حذف این قسط اطمینان دارید؟ این عمل غیرقابل بازگشت است.')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full bg-red-500 hover:bg-red-600 text-white py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2 text-sm font-medium">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                حذف قسط
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Installment Summary -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">خلاصه قسط</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">مبلغ کل:</span>
                            <span class="font-medium text-gray-800">
                                <span dir="ltr">{{ number_format($installment->amount) }}</span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">پرداخت شده:</span>
                            <span class="font-medium text-green-600">
                                <span dir="ltr">{{ number_format($installment->paid_amount) }}</span>
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">مانده:</span>
                            <span class="font-medium text-orange-600">
                                <span dir="ltr">{{ number_format($installment->amount - $installment->paid_amount) }}</span>
                            </span>
                        </div>
                        <div class="border-t border-gray-200 pt-2">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">درصد پرداخت:</span>
                                <span class="font-medium text-blue-600">
                                    {{ number_format(($installment->paid_amount / $installment->amount) * 100, 1) }}%
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Audit Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">اطلاعات سیستمی</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>تاریخ ایجاد:</span>
                            <span>{{ $installment->created_at->format('Y/m/d H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>آخرین ویرایش:</span>
                            <span>{{ $installment->updated_at->format('Y/m/d H:i') }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Print Styles -->
    <style>
        @media print {
            .no-print {
                display: none !important;
            }
            body {
                background: white !important;
            }
            .bg-white {
                background: white !important;
                box-shadow: none !important;
                border: 1px solid #e5e7eb !important;
            }
        }
    </style>
@endsection

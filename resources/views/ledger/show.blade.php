@extends('layouts.sidebar')

@section('title', 'جزئیات تراکنش دفتر حساب')
@section('page-title', 'جزئیات تراکنش دفتر حساب')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">جزئیات تراکنش دفتر حساب</h1>
                <p class="text-gray-600 mt-1">مشاهده اطلاعات کامل تراکنش شماره {{ $ledger->id }}</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('ledger.customer', $ledger->customer_id) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به دفتر حساب
                </a>

                <button onclick="window.print()"
                        class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    چاپ
                </button>
            </div>
        </div>

        <!-- Transaction Details -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Main Information -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Basic Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات اصلی تراکنش</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">شماره تراکنش</label>
                            <p class="text-lg font-bold text-gray-800">#{{ $ledger->id }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">تاریخ و ساعت</label>
                            <p class="text-lg text-gray-800">{{ $ledger->created_at->format('Y/m/d H:i') }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">نوع تراکنش</label>
                            <span class="inline-flex items-center px-3 py-1 rounded-full text-sm font-medium
                                {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                {{ $ledger->type == 'debit' ? 'بدهکار' :
                                   ($ledger->type == 'credit' ? 'بستانکار' :
                                   ($ledger->type == 'installment-generation' ? 'ایجاد قسط' :
                                   ($ledger->type == 'installment-payment' ? 'پرداخت قسط' :
                                   ($ledger->type == 'adjustment-increase' ? 'تعدیل افزایش' : 'تعدیل کاهش')))) }}
                            </span>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-600 mb-1">مبلغ تراکنش</label>
                            <p class="text-2xl font-bold {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'text-red-600' : 'text-green-600' }}">
                                <span dir="ltr">{{ number_format($ledger->amount) }}</span>
                                <span class="text-sm font-normal text-gray-500">تومان</span>
                            </p>
                        </div>

                        <div class="md:col-span-2">
                            <label class="block text-sm font-medium text-gray-600 mb-1">شرح تراکنش</label>
                            <p class="text-gray-700 leading-relaxed">{{ $ledger->description }}</p>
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
                                    <p class="text-sm text-gray-600">{{ $ledger->customer->name }}</p>
                                </div>
                            </div>
                            <a href="{{ route('customers.show', $ledger->customer->id) }}"
                               class="text-blue-500 hover:text-blue-600 text-sm font-medium">
                                مشاهده پروفایل
                            </a>
                        </div>

                        <!-- Order Info -->
                        @if($ledger->order)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-green-100 rounded-lg">
                                        <svg class="w-5 h-5 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">سفارش مرتبط</p>
                                        <p class="text-sm text-gray-600">شماره {{ $ledger->order->order_number }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('orders.show', $ledger->order->id) }}"
                                   class="text-green-500 hover:text-green-600 text-sm font-medium">
                                    مشاهده سفارش
                                </a>
                            </div>
                        @endif

                        <!-- Payment Info -->
                        @if($ledger->payment)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-purple-100 rounded-lg">
                                        <svg class="w-5 h-5 text-purple-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">پرداخت مرتبط</p>
                                        <p class="text-sm text-gray-600">شماره {{ $ledger->payment->id }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('payments.show', $ledger->payment->id) }}"
                                   class="text-purple-500 hover:text-purple-600 text-sm font-medium">
                                    مشاهده پرداخت
                                </a>
                            </div>
                        @endif

                        <!-- Installment Info -->
                        @if($ledger->installment)
                            <div class="flex items-center justify-between p-3 bg-gray-50 rounded-lg">
                                <div class="flex items-center gap-3">
                                    <div class="p-2 bg-orange-100 rounded-lg">
                                        <svg class="w-5 h-5 text-orange-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <div>
                                        <p class="text-sm font-medium text-gray-800">قسط مرتبط</p>
                                        <p class="text-sm text-gray-600">شماره {{ $ledger->installment->id }}</p>
                                    </div>
                                </div>
                                <a href="{{ route('installments.show', $ledger->installment->id) }}"
                                   class="text-orange-500 hover:text-orange-600 text-sm font-medium">
                                    مشاهده قسط
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Sidebar -->
            <div class="space-y-6">
                <!-- Transaction Impact -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">تاثیر تراکنش</h3>
                    <div class="space-y-3 text-sm">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">نوع:</span>
                            <span class="font-medium {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'text-red-600' : 'text-green-600' }}">
                                {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'بدهکار' : 'بستانکار' }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">تاثیر بر مانده:</span>
                            <span class="font-medium {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'text-red-600' : 'text-green-600' }}">
                                {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'افزایش بدهی' : 'کاهش بدهی' }}
                            </span>
                        </div>
                        <div class="border-t border-gray-200 pt-2">
                            <div class="flex justify-between items-center">
                                <span class="text-gray-600">مبلغ:</span>
                                <span class="font-medium {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'text-red-600' : 'text-green-600' }}">
                                    <span dir="ltr">{{ number_format($ledger->amount) }}</span>
                                </span>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- System Info -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-3">اطلاعات سیستمی</h3>
                    <div class="space-y-2 text-sm text-gray-600">
                        <div class="flex justify-between">
                            <span>تاریخ ایجاد:</span>
                            <span>{{ $ledger->created_at->format('Y/m/d H:i') }}</span>
                        </div>
                        <div class="flex justify-between">
                            <span>آخرین ویرایش:</span>
                            <span>{{ $ledger->updated_at->format('Y/m/d H:i') }}</span>
                        </div>
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">عملیات سریع</h3>
                    <div class="space-y-3">
                        <a href="{{ route('ledger.customer', $ledger->customer_id) }}"
                           class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2 text-sm font-medium">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                            </svg>
                            مشاهده دفتر حساب
                        </a>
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

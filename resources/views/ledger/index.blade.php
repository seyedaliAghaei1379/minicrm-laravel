@extends('layouts.sidebar')

@section('title', 'دفتر حساب مشتری')
@section('page-title', 'دفتر حساب مشتری')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">دفتر حساب مشتری</h1>
                <p class="text-gray-600 mt-1">مشاهده سوابق مالی و تراکنش‌های {{ $customer->name }}</p>
            </div>

            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('customers.show', $customer->id) }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به پروفایل
                </a>

                <a href="{{ route('finance.summary', $customer->id) }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                    </svg>
                    خلاصه مالی
                </a>

                <button onclick="window.print()"
                        class="bg-purple-500 hover:bg-purple-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 17h2a2 2 0 002-2v-4a2 2 0 00-2-2H5a2 2 0 00-2 2v4a2 2 0 002 2h2m2 4h6a2 2 0 002-2v-4a2 2 0 00-2-2H9a2 2 0 00-2 2v4a2 2 0 002 2zm8-12V5a2 2 0 00-2-2H9a2 2 0 00-2 2v4h10z"></path>
                    </svg>
                    چاپ گزارش
                </button>
            </div>
        </div>

        <!-- Customer Info Card -->
        <div class="bg-white rounded-xl shadow-lg p-6">
            <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
                <div class="flex items-center gap-4">
                    <div class="flex-shrink-0 h-16 w-16 bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl flex items-center justify-center">
                        <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                        </svg>
                    </div>
                    <div>
                        <h2 class="text-xl font-bold text-gray-800">{{ $customer->name }}</h2>
                        <div class="flex flex-wrap gap-4 mt-2 text-sm text-gray-600">
                            @if($customer->company_name)
                                <span>{{ $customer->company_name }}</span>
                            @endif
                            @if($customer->national_code)
                                <span>کد ملی: {{ $customer->national_code }}</span>
                            @endif
                            <span>{{ $customer->type }}</span>
                        </div>
                    </div>
                </div>
                <div class="flex flex-col items-end">
                    <div class="text-2xl font-bold {{ $customer->balance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                        <span dir="ltr">{{ number_format($customer->balance) }}</span>
                        <span class="text-sm font-normal text-gray-500">تومان</span>
                    </div>
                    <div class="text-sm text-gray-600 mt-1">مانده حساب</div>
                </div>
            </div>
        </div>

        <!-- Financial Summary -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
            <!-- Total Debit -->
            <div class="bg-white rounded-xl shadow-lg p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">مجموع بدهکاری</p>
                        <h3 class="text-2xl font-bold text-red-600 mt-1">
                            <span dir="ltr">{{ number_format($totalDebit ?? 0) }}</span>
                        </h3>
                    </div>
                    <div class="p-3 bg-red-100 rounded-lg">
                        <svg class="w-6 h-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Total Credit -->
            <div class="bg-white rounded-xl shadow-lg p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">مجموع بستانکاری</p>
                        <h3 class="text-2xl font-bold text-green-600 mt-1">
                            <span dir="ltr">{{ number_format($totalCredit ?? 0) }}</span>
                        </h3>
                    </div>
                    <div class="p-3 bg-green-100 rounded-lg">
                        <svg class="w-6 h-6 text-green-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
            </div>

            <!-- Balance -->
            <div class="bg-white rounded-xl shadow-lg p-5">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-gray-600 text-sm">مانده نهایی</p>
                        <h3 class="text-2xl font-bold {{ ($totalDebit ?? 0) - ($totalCredit ?? 0) >= 0 ? 'text-green-600' : 'text-red-600' }} mt-1">
                            <span dir="ltr">{{ number_format(($totalDebit ?? 0) - ($totalCredit ?? 0)) }}</span>
                        </h3>
                    </div>
                    <div class="p-3 bg-blue-100 rounded-lg">
                        <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        </svg>
                    </div>
                </div>
            </div>
        </div>

        <!-- Ledger Transactions -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">سوابق تراکنش‌ها</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">تاریخ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">نوع تراکنش</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">شرح</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">بدهکار</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">بستانکار</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مانده</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @php
                        $runningBalance = 0;
                    @endphp
                    @forelse($ledgers as $ledger)
                        @php
                            if (in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase'])) {
                                $runningBalance += $ledger->amount;
                            } else {
                                $runningBalance -= $ledger->amount;
                            }
                        @endphp
                        <tr class="hover:bg-gray-50 transition-colors">
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-gray-900">
                                {{ $ledger->created_at->format('Y/m/d H:i') }}
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']) ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                        {{ $ledger->type == 'debit' ? 'بدهکار' :
                                           ($ledger->type == 'credit' ? 'بستانکار' :
                                           ($ledger->type == 'installment-generation' ? 'ایجاد قسط' :
                                           ($ledger->type == 'installment-payment' ? 'پرداخت قسط' :
                                           ($ledger->type == 'adjustment-increase' ? 'تعدیل افزایش' : 'تعدیل کاهش')))) }}
                                    </span>
                            </td>
                            <td class="px-4 py-4 text-sm text-gray-900">
                                {{ $ledger->description }}
                                @if($ledger->order)
                                    <div class="text-xs text-gray-500">سفارش: {{ $ledger->order->order_number }}</div>
                                @endif
                                @if($ledger->payment)
                                    <div class="text-xs text-gray-500">پرداخت: {{ $ledger->payment->id }}</div>
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-red-600 text-left">
                                @if(in_array($ledger->type, ['debit', 'installment-generation', 'adjustment-increase']))
                                    <span dir="ltr">{{ number_format($ledger->amount) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm text-green-600 text-left">
                                @if(in_array($ledger->type, ['credit', 'installment-payment', 'adjustment-decrease']))
                                    <span dir="ltr">{{ number_format($ledger->amount) }}</span>
                                @else
                                    -
                                @endif
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-left">
                                    <span class="{{ $runningBalance >= 0 ? 'text-green-600' : 'text-red-600' }}">
                                        <span dir="ltr">{{ number_format($runningBalance) }}</span>
                                    </span>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-center">
                                <a href="{{ route('ledger.show', $ledger->id) }}"
                                   class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors inline-block"
                                   title="مشاهده جزئیات">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                    </svg>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ تراکنشی یافت نشد</p>
                                    <p class="text-sm">هنوز هیچ تراکنشی برای این مشتری ثبت نشده است</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($ledgers->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    {{ $ledgers->links() }}
                </div>
            @endif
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

@extends('layouts.sidebar')

@section('title', 'مدیریت پرداخت‌ها')
@section('page-title', 'مدیریت پرداخت‌ها')

@section('content')
    <div class="space-y-6">
        <!-- Header -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">مدیریت پرداخت‌ها</h1>
                <p class="text-gray-600 mt-1">مشاهده و مدیریت تمام پرداخت‌های سیستم</p>
            </div>

            <a href="{{ route('payments.create') }}"
               class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                </svg>
                پرداخت جدید
            </a>
        </div>

        <!-- Payments List -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">لیست پرداخت‌ها</h3>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">#</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">مشتری</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">مبلغ</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">روش پرداخت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase">تاریخ</th>
                        <th class="px-4 py-3 text-center text-xs font-medium text-gray-500 uppercase">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    <!-- محتوای جدول -->
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

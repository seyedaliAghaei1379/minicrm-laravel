@extends('layouts.sidebar')
@section('title', 'مشاهده هزینه: ' . $expense->title)
@section('page-title', 'مشاهده هزینه: ' . $expense->title)
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                مشاهده هزینه: {{ $expense->title }}
            </h2>
            <a href="{{ route('expenses.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- کارت اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- اطلاعات هزینه -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-5 pb-3 border-b border-blue-200 dark:border-blue-700 flex items-center gap-2">
                            اطلاعات هزینه
                        </h3>
                        <div class="space-y-5 text-sm">
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">شناسه:</label>
                                <p class="text-gray-900 dark:text-white mt-1 font-mono">#{{ str_pad($expense->id, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">عنوان:</label>
                                <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ $expense->title }}</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">مبلغ:</label>
                                <p class="text-2xl font-bold text-red-600 mt-1">
                                    {{ number_format($expense->amount) }} تومان
                                </p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">دسته‌بندی:</label>
                                <span class="inline-block mt-1 bg-blue-100 text-blue-800 px-3 py-1.5 rounded-full text-sm font-medium shadow-sm dark:bg-blue-900 dark:text-blue-300">
                                {{ $expense->category }}
                            </span>
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات زمانی -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-300 mb-5 pb-3 border-b border-purple-200 dark:border-purple-700 flex items-center gap-2">
                            اطلاعات زمانی
                        </h3>
                        <div class="space-y-5 text-sm">
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">تاریخ هزینه:</label>
                                <p class="text-gray-900 dark:text-white mt-1 font-medium">@jalali($expense->date)</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">تاریخ ثبت:</label>
                                <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($expense->created_at)</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">آخرین ویرایش:</label>
                                <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($expense->updated_at)</p>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- توضیحات -->
                @if($expense->note)
                    <div class="mt-6 bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-gray-800 dark:text-gray-200 mb-3 flex items-center gap-2">
                            توضیحات
                        </h3>
                        <p class="text-gray-700 dark:text-gray-300 whitespace-pre-line leading-relaxed">{{ $expense->note }}</p>
                    </div>
                @endif

                <!-- دکمه‌های اقدام -->
                <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    <a href="{{ route('expenses.edit', $expense->id) }}"
                       class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                        ویرایش هزینه
                    </a>
                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit"
                                class="bg-red-500 hover:bg-red-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2"
                                onclick="return confirm('آیا از حذف این هزینه اطمینان دارید؟')">
                            حذف هزینه
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection

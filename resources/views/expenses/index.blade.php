@extends('layouts.sidebar')
@section('title', 'مدیریت هزینه‌ها')
@section('page-title', 'مدیریت هزینه‌ها')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه اضافه کردن -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">مدیریت هزینه‌ها</h2>
            <a href="{{ route('expenses.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus"></i>
                هزینه جدید
            </a>
        </div>

        <!-- کارت‌های آماری -->
        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">جمع کل هزینه‌ها</p>
                        <h3 class="text-3xl font-bold">{{ number_format($totalAmount) }}</h3>
                        <p class="text-blue-100 text-xs mt-1">تومان</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-money-bill-wave text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm mb-1">هزینه این ماه</p>
                        <h3 class="text-3xl font-bold">{{ number_format($monthlyAmount) }}</h3>
                        <p class="text-green-100 text-xs mt-1">تومان</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-calendar-alt text-3xl"></i>
                    </div>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm mb-1">تعداد رکوردها</p>
                        <h3 class="text-3xl font-bold">{{ $expenses->total() }}</h3>
                        <p class="text-purple-100 text-xs mt-1">هزینه</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-list-ul text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- فرم فیلتر و جستجو -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('expenses.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-4 gap-4">
                    <div>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                               placeholder="جستجو عنوان یا توضیحات..."
                               value="{{ request('search') }}">
                    </div>
                    <div>
                        <select name="category"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه دسته‌بندی‌ها</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat }}" {{ request('category') == $cat ? 'selected' : '' }}>
                                    {{ $cat }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div>
                        <input type="date" name="start_date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                               value="{{ request('start_date') }}">
                    </div>
                    <div>
                        <input type="date" name="end_date"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                               value="{{ request('end_date') }}">
                    </div>
                </div>
                <div class="flex gap-2 justify-end">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-all">
                        فیلتر
                    </button>
                    <a href="{{ route('expenses.index') }}"
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-all min-fit-content">
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- جدول هزینه‌ها -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700">
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">#</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عنوان</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">مبلغ</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">دسته‌بندی</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">تاریخ</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($expenses as $expense)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                            <td class="px-4 py-3 text-sm">{{ $expense->id }}</td>
                            <td class="px-4 py-3">
                                <div>
                                    <div class="font-medium text-gray-800 dark:text-white">{{ $expense->title }}</div>
                                    @if($expense->note)
                                        <div class="text-sm text-gray-500 dark:text-gray-400">
                                            {{ Str::limit($expense->note, 50) }}
                                        </div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 font-medium text-red-600">
                                {{ number_format($expense->amount) }} تومان
                            </td>
                            <td class="px-4 py-3">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full dark:bg-blue-900 dark:text-blue-300">
                                {{ $expense->category }}
                            </span>
                            </td>
                            <td class="px-4 py-3 text-sm">@jalali($expense->date)</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('expenses.show', $expense->id) }}"
                                       class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        مشاهده
                                    </a>
                                    <a href="{{ route('expenses.edit', $expense->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        ویرایش
                                    </a>
                                    <form action="{{ route('expenses.destroy', $expense->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm transition-all"
                                                onclick="return confirm('آیا از حذف این هزینه اطمینان دارید؟')">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-receipt text-4xl mb-3 text-gray-400"></i>
                                <p class="text-lg">هیچ هزینه‌ای ثبت نشده است.</p>
                                <a href="{{ route('expenses.create') }}" class="text-blue-600 hover:text-blue-700 mt-2 inline-block text-sm">
                                    اولین هزینه را ثبت کنید
                                </a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                {{ $expenses->links() }}
            </div>
        </div>
    </div>
@endsection

@extends('layouts.sidebar')
@section('title', 'ویرایش هزینه: ' . $expense->title)
@section('page-title', 'ویرایش هزینه: ' . $expense->title)
@section('content')
    <div class="max-w-3xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                ویرایش هزینه: {{ $expense->title }}
            </h2>
            <a href="{{ route('expenses.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- کارت اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8 space-y-8">
                <form action="{{ route('expenses.update', $expense->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- عنوان هزینه -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-6 rounded-xl shadow-md">
                        <label for="title" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                            عنوان هزینه <span class="text-red-500">*</span>
                        </label>
                        <input type="text"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('title') border-red-500 @enderror"
                               id="title" name="title" value="{{ old('title', $expense->title) }}" required>
                        @error('title')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- مبلغ و دسته‌بندی -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 p-6 rounded-xl shadow-md">
                            <label for="amount" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                مبلغ (تومان) <span class="text-red-500">*</span>
                            </label>
                            <input type="number" step="1000" min="0"
                                   class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-green-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('amount') border-red-500 @enderror"
                                   id="amount" name="amount" value="{{ old('amount', $expense->amount) }}" required>
                            @error('amount')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 p-6 rounded-xl shadow-md">
                            <label for="category" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                دسته‌بندی <span class="text-red-500">*</span>
                            </label>
                            <select name="category"
                                    class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('category') border-red-500 @enderror"
                                    required>
                                <option value="">انتخاب دسته‌بندی</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category }}" {{ old('category', $expense->category) == $category ? 'selected' : '' }}>
                                        {{ $category }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- تاریخ -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-6 rounded-xl shadow-md">
                        <x-date-input
                            name="date"
                            label="تاریخ (شمسی)"
                            :value="old('date', $expense->date)"
                            required
                        />
                    </div>

                    <!-- توضیحات -->
                    <div class="bg-gradient-to-br from-gray-50 to-gray-100 dark:from-gray-700 dark:to-gray-800 p-6 rounded-xl shadow-md">
                        <label for="note" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">توضیحات</label>
                        <textarea name="note"
                                  class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('note') border-red-500 @enderror"
                                  rows="4"
                                  placeholder="توضیحات اختیاری درباره هزینه...">{{ old('note', $expense->note) }}</textarea>
                        @error('note')
                        <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- دکمه‌های اقدام -->
                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('expenses.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg">
                            انصراف
                        </a>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            بروزرسانی هزینه
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

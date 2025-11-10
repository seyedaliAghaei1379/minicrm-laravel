@extends('layouts.sidebar')
@section('title', 'ویرایش کاربر')
@section('page-title', 'ویرایش کاربر: ' . $user->name)
@section('content')
    <div class="space-y-6">
        <!-- هدر -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">ویرایش کاربر: {{ $user->name }}</h2>
            <a href="{{ route('users.index') }}"
               class="bg-gray-500 hover:bg-gray-700 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- فرم -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('users.update', $user->id) }}" method="POST">
                @csrf @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- نام -->
                    <div>
                        <label for="name" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">نام</label>
                        <input type="text" name="name" id="name" value="{{ old('name', $user->name) }}" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('name') border-red-500 @enderror">
                        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>

                    <!-- ایمیل -->
                    <div>
                        <label for="email" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">ایمیل</label>
                        <input type="email" name="email" id="email" value="{{ old('email', $user->email) }}" required
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('email') border-red-500 @enderror">
                        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                    </div>
                </div>

                <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- رمز جدید -->
                    <div>
                        <label for="password" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">رمز عبور جدید (اختیاری)</label>
                        <input type="password" name="password" id="password"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('password') border-red-500 @enderror">
                        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
                        <p class="text-gray-500 text-xs mt-1">در صورت عدم تمایل به تغییر، خالی بگذارید.</p>
                    </div>

                    <!-- تکرار رمز -->
                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">تکرار رمز عبور جدید</label>
                        <input type="password" name="password_confirmation" id="password_confirmation"
                               class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                    </div>
                </div>

                <!-- نقش‌ها -->
                <div class="mt-6">
                    <label class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">نقش‌ها</label>
                    <div class="grid grid-cols-2 md:grid-cols-3 gap-3">
                        @foreach($roles as $role)
                            <label class="flex items-center gap-2 p-3 bg-gray-50 dark:bg-gray-700 rounded-lg cursor-pointer hover:bg-gray-100 dark:hover:bg-gray-600 transition-all">
                                <input type="checkbox" name="roles[]" value="{{ $role->id }}"
                                       class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                                    {{ in_array($role->id, $userRoles) ? 'checked' : '' }}>
                                <span class="text-sm font-medium text-gray-700 dark:text-gray-300">
                                    {{ $role->display_name ?? $role->name }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <!-- دکمه -->
                <div class="mt-8 flex justify-end">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-700 text-white font-bold px-8 py-2.5 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                        بروزرسانی کاربر
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection

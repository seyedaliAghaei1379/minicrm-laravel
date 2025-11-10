@extends('layouts.sidebar')
@section('title', 'مشاهده کاربر: ' . $user->name)
@section('page-title', 'مشاهده کاربر: ' . $user->name)
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- هدر -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200 flex items-center gap-3">
                مشاهده کاربر: {{ $user->name }}
                @if($user->email_verified_at)
                    <span class="bg-green-100 text-green-800 text-xs px-2.5 py-1 rounded-full font-medium shadow-sm dark:bg-green-900 dark:text-green-300">
                        تأیید شده
                    </span>
                @else
                    <span class="bg-yellow-100 text-yellow-800 text-xs px-2.5 py-1 rounded-full font-medium shadow-sm dark:bg-yellow-900 dark:text-yellow-300">
                        تأیید نشده
                    </span>
                @endif
            </h2>
            <a href="{{ route('users.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- کارت اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8">
                <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                    <!-- اطلاعات کاربر -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-5 pb-3 border-b border-blue-200 dark:border-blue-700">
                            اطلاعات کاربر
                        </h3>
                        <div class="space-y-5 text-sm">
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">شناسه:</label>
                                <p class="text-gray-900 dark:text-white mt-1 font-mono">#{{ str_pad($user->id, 5, '0', STR_PAD_LEFT) }}</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">نام:</label>
                                <p class="text-lg font-bold text-gray-900 dark:text-white mt-1">{{ $user->name }}</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">ایمیل:</label>
                                <p class="text-gray-900 dark:text-white mt-1 flex items-center gap-2">
                                    {{ $user->email }}
                                    @if($user->email_verified_at)
                                        <span class="text-green-600 text-xs">تأیید شده</span>
                                    @else
                                        <span class="text-yellow-600 text-xs">تأیید نشده</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">نقش‌ها:</label>
                                <div class="mt-1 flex gap-1 flex-wrap">
                                    @forelse($user->roles as $role)
                                        @php
                                            $color = match($role->name) {
                                                'admin' => 'red',
                                                'manager' => 'yellow',
                                                default => 'blue'
                                            };
                                        @endphp
                                        <span class="bg-{{ $color }}-100 text-{{ $color }}-800 text-xs px-2.5 py-1 rounded-full font-medium shadow-sm dark:bg-{{ $color }}-900 dark:text-{{ $color }}-300">
                                            {{ $role->display_name ?? $role->name }}
                                        </span>
                                    @empty
                                        <span class="text-gray-400 text-xs">بدون نقش</span>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات زمانی -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-300 mb-5 pb-3 border-b border-purple-200 dark:border-purple-700">
                            اطلاعات زمانی
                        </h3>
                        <div class="space-y-5 text-sm">
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">تاریخ ایجاد:</label>
                                <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($user->created_at)</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">آخرین بروزرسانی:</label>
                                <p class="text-gray-900 dark:text-white mt-1">@jalaliDateTime($user->updated_at)</p>
                            </div>
                            <div>
                                <label class="font-medium text-gray-700 dark:text-gray-300">وضعیت ایمیل:</label>
                                <div class="mt-1">
                                    @if($user->email_verified_at)
                                        <span class="bg-green-100 text-green-800 px-3 py-1.5 rounded-full text-xs font-medium shadow-sm dark:bg-green-900 dark:text-green-300">
                                            تأیید شده
                                        </span>
                                    @else
                                        <span class="bg-yellow-100 text-yellow-800 px-3 py-1.5 rounded-full text-xs font-medium shadow-sm dark:bg-yellow-900 dark:text-yellow-300">
                                            تأیید نشده
                                        </span>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های اقدام -->
                <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                    @can('edit users')
                        <a href="{{ route('users.edit', $user->id) }}"
                           class="bg-yellow-500 hover:bg-yellow-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            ویرایش کاربر
                        </a>
                    @endcan
                    @can('delete users')
                        @if($user->id !== auth()->id())
                            <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                                @csrf @method('DELETE')
                                <button type="submit"
                                        class="bg-red-500 hover:bg-red-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2"
                                        onclick="return confirm('آیا از حذف این کاربر اطمینان دارید؟')">
                                    حذف کاربر
                                </button>
                            </form>
                        @endif
                    @endcan
                </div>
            </div>
        </div>
    </div>
@endsection

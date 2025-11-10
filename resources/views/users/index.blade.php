@extends('layouts.sidebar')
@section('title', 'مدیریت کاربران')
@section('page-title', 'مدیریت کاربران')
@section('content')
    <div class="space-y-6">
        <!-- هدر -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">مدیریت کاربران</h2>
            @if(auth()->user()->hasPermission('create users'))
                <a href="{{ route('users.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    کاربر جدید
                </a>
            @endif
        </div>

        <!-- فرم جستجو -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('users.index') }}" method="GET" class="flex gap-3">
                <input type="text" name="search" value="{{ request('search') }}"
                       class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                       placeholder="جستجو بر اساس نام یا ایمیل...">
                <button type="submit"
                        class="bg-blue-500 hover:bg-blue-700 text-white font-bold px-6 py-2.5 rounded-lg transition-all shadow-md hover:shadow-lg">
                    جستجو
                </button>
                @if(request('search'))
                    <a href="{{ route('users.index') }}"
                       class="bg-gray-500 hover:bg-gray-700 text-white font-bold px-6 py-2.5 rounded-lg transition-all shadow-md hover:shadow-lg">
                        پاک کردن
                    </a>
                @endif
            </form>
        </div>

        <!-- جدول کاربران -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700">
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">#</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">نام</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">ایمیل</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">نقش‌ها</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">تاریخ ایجاد</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($users as $user)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400">{{ $loop->iteration }}</td>
                            <td class="px-4 py-3">
                                <div class="flex items-center gap-3">
                                    <div class="w-10 h-10 bg-gradient-to-br from-blue-400 to-blue-600 rounded-full flex items-center justify-center text-white font-bold shadow-md">
                                        {{ strtoupper(substr($user->name, 0, 2)) }}
                                    </div>
                                    <div class="font-medium text-gray-800 dark:text-white">{{ $user->name }}</div>
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-600 dark:text-gray-400 font-mono">{{ $user->email }}</td>
                            <td class="px-4 py-3">
                                <div class="flex gap-1 flex-wrap">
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
                            </td>
                            <td class="px-4 py-3 text-sm text-gray-500 dark:text-gray-400">
                                @jalaliDateTime($user->created_at)
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 justify-end">
                                    <!-- مشاهده همیشه نمایش داده شود (یا با دسترسی view users) -->
                                    @if(auth()->user()->hasPermission('view users'))
                                        <a href="{{ route('users.show', $user->id) }}"
                                           class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm transition-all">
                                            مشاهده
                                        </a>
                                    @endif

                                    @if(auth()->user()->hasPermission('edit users'))
                                        <a href="{{ route('users.edit', $user->id) }}"
                                           class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded text-sm transition-all">
                                            ویرایش
                                        </a>
                                    @endif

                                    @if(auth()->user()->hasPermission('delete users') && $user->id !== auth()->id())
                                        <form action="{{ route('users.destroy', $user->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                    class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm transition-all"
                                                    onclick="return confirm('آیا از حذف این کاربر اطمینان دارید؟')">
                                                حذف
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-users text-4xl mb-3 text-gray-400"></i>
                                <p class="text-lg">هیچ کاربری یافت نشد.</p>
                                @if(request('search'))
                                    <a href="{{ route('users.index') }}" class="text-blue-600 hover:text-blue-700 mt-2 inline-block text-sm">
                                        نمایش همه کاربران
                                    </a>
                                @else
                                    @if(auth()->user()->hasPermission('create users'))
                                        <a href="{{ route('users.create') }}" class="text-blue-600 hover:text-blue-700 mt-2 inline-block text-sm">
                                            اولین کاربر را ایجاد کنید
                                        </a>
                                    @endif
                                @endif
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                {{ $users->appends(['search' => request('search')])->links() }}
            </div>
        </div>
    </div>
@endsection

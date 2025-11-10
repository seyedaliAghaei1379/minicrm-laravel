@extends('layouts.sidebar')

@section('title', 'مدیریت نقش‌ها')
@section('page-title', 'مدیریت نقش‌ها و دسترسی‌ها')

@section('content')
<div class="space-y-6">
    <!-- دکمه اضافه کردن -->
    <div class="flex justify-end">
        <a href="{{ route('roles.create') }}" 
           class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
            <i class="fas fa-plus"></i>
            نقش جدید
        </a>
    </div>

    <!-- لیست نقش‌ها -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
        @foreach($roles as $role)
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden hover:shadow-2xl transition-all">
            <div class="bg-gradient-to-r from-blue-500 to-blue-600 p-6 text-white">
                <div class="flex items-center justify-between mb-2">
                    <h3 class="text-2xl font-bold">{{ $role->display_name }}</h3>
                    @if($role->name === 'admin')
                        <span class="bg-yellow-400 text-yellow-900 text-xs px-2 py-1 rounded-full">
                            <i class="fas fa-crown"></i> ویژه
                        </span>
                    @endif
                </div>
                <p class="text-blue-100 text-sm">{{ $role->name }}</p>
            </div>

            <div class="p-6">
                <p class="text-gray-600 dark:text-gray-400 mb-4 min-h-[3rem]">
                    {{ $role->description ?? 'بدون توضیحات' }}
                </p>

                <div class="grid grid-cols-2 gap-4 mb-4">
                    <div class="bg-blue-50 dark:bg-blue-900/20 p-3 rounded-lg text-center">
                        <div class="text-2xl font-bold text-blue-600 dark:text-blue-400">{{ $role->users_count }}</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">کاربر</div>
                    </div>
                    <div class="bg-green-50 dark:bg-green-900/20 p-3 rounded-lg text-center">
                        <div class="text-2xl font-bold text-green-600 dark:text-green-400">{{ $role->permissions_count }}</div>
                        <div class="text-xs text-gray-600 dark:text-gray-400">دسترسی</div>
                    </div>
                </div>

                <div class="flex gap-2">
                    <a href="{{ route('roles.show', $role->id) }}" 
                       class="flex-1 bg-blue-500 hover:bg-blue-600 text-white py-2 px-4 rounded-lg text-center transition-all">
                        <i class="fas fa-eye"></i> مشاهده
                    </a>
                    <a href="{{ route('roles.edit', $role->id) }}" 
                       class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white py-2 px-4 rounded-lg text-center transition-all">
                        <i class="fas fa-edit"></i> ویرایش
                    </a>
                    @if($role->name !== 'admin')
                    <form action="{{ route('roles.destroy', $role->id) }}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" 
                                class="bg-red-500 hover:bg-red-600 text-white py-2 px-4 rounded-lg transition-all"
                                onclick="return confirm('آیا از حذف این نقش اطمینان دارید؟')">
                            <i class="fas fa-trash"></i>
                        </button>
                    </form>
                    @endif
                </div>
            </div>
        </div>
        @endforeach
    </div>

    @if($roles->isEmpty())
    <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-12 text-center">
        <i class="fas fa-user-shield text-6xl text-gray-300 mb-4"></i>
        <h3 class="text-xl font-semibold text-gray-600 dark:text-gray-400 mb-2">هیچ نقشی یافت نشد</h3>
        <p class="text-gray-500 dark:text-gray-500 mb-4">برای شروع، اولین نقش را ایجاد کنید</p>
        <a href="{{ route('roles.create') }}" class="inline-block bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all">
            <i class="fas fa-plus"></i> ایجاد نقش جدید
        </a>
    </div>
    @endif
</div>
@endsection

@extends('layouts.sidebar')
@section('title', 'مدیریت تأمین‌کنندگان')
@section('page-title', 'مدیریت تأمین‌کنندگان')
@section('content')
    <div class="space-y-6">
        <!-- هدر و دکمه اضافه کردن -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">مدیریت تأمین‌کنندگان</h2>
            <a href="{{ route('suppliers.create') }}"
               class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                <i class="fas fa-plus"></i>
                تأمین‌کننده جدید
            </a>
        </div>

        <!-- کارت‌های آماری -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- کل تأمین‌کنندگان -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm mb-1">کل تأمین‌کنندگان</p>
                        <h3 class="text-3xl font-bold">{{ $totalSuppliers }}</h3>
                        <p class="text-blue-100 text-xs mt-1">تأمین‌کننده</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-truck text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- تأمین‌کنندگان فعال -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm mb-1">تأمین‌کنندگان فعال</p>
                        <h3 class="text-3xl font-bold">{{ $activeSuppliers }}</h3>
                        <p class="text-green-100 text-xs mt-1">فعال</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-check-circle text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- تعداد محصولات -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm mb-1">تعداد محصولات</p>
                        <h3 class="text-3xl font-bold">{{ $totalProductsFromSuppliers }}</h3>
                        <p class="text-purple-100 text-xs mt-1">محصول</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-boxes text-3xl"></i>
                    </div>
                </div>
            </div>

            <!-- میانگین محصولات -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 rounded-xl shadow-lg p-6 text-white transform hover:scale-105 transition-all">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm mb-1">میانگین محصولات</p>
                        <h3 class="text-3xl font-bold">
                            {{ $totalSuppliers > 0 ? round($totalProductsFromSuppliers / $totalSuppliers, 1) : 0 }}
                        </h3>
                        <p class="text-orange-100 text-xs mt-1">محصول به ازای هر تأمین‌کننده</p>
                    </div>
                    <div class="bg-white/20 p-4 rounded-lg">
                        <i class="fas fa-chart-bar text-3xl"></i>
                    </div>
                </div>
            </div>
        </div>

        <!-- فرم فیلتر و جستجو -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
            <form action="{{ route('suppliers.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <div>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                               placeholder="جستجو نام، شرکت، ایمیل یا تلفن..."
                               value="{{ request('search') }}">
                    </div>
                    <div>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-md focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>فعال</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                        </select>
                    </div>
                    <div class="flex gap-2 justify-end">
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-700 text-white font-bold py-2 px-4 rounded transition-all">
                            فیلتر
                        </button>
                        <a href="{{ route('suppliers.index') }}"
                           class="bg-gray-500 hover:bg-gray-700 text-white font-bold py-2 px-4 rounded transition-all min-fit-content">
                            پاک کردن
                        </a>
                    </div>
                </div>
            </form>
        </div>

        <!-- جدول تأمین‌کنندگان -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="overflow-x-auto">
                <table class="w-full table-auto">
                    <thead>
                    <tr class="bg-gray-200 dark:bg-gray-700">
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">#</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">تأمین‌کننده</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">تماس</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">محصولات</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">مانده حساب</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">وضعیت</th>
                        <th class="px-4 py-3 text-right text-sm font-semibold text-gray-700 dark:text-gray-300">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200 dark:divide-gray-700">
                    @forelse($suppliers as $supplier)
                        <tr class="hover:bg-gray-50 dark:hover:bg-gray-700 transition-all">
                            <td class="px-4 py-3 text-sm">{{ $supplier->id }}</td>
                            <td class="px-4 py-3">
                                <div>
                                    <div class="font-medium text-gray-800 dark:text-white">{{ $supplier->name }}</div>
                                    @if($supplier->company_name)
                                        <div class="text-sm text-gray-500 dark:text-gray-400">{{ $supplier->company_name }}</div>
                                    @endif
                                    @if($supplier->contact_person)
                                        <div class="text-xs text-gray-400">مخاطب: {{ $supplier->contact_person }}</div>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-3 text-sm">
                                @if($supplier->phone)
                                    <div class="flex items-center gap-1 text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-phone text-xs"></i>
                                        {{ $supplier->phone }}
                                    </div>
                                @endif
                                @if($supplier->email)
                                    <div class="flex items-center gap-1 text-gray-600 dark:text-gray-300">
                                        <i class="fas fa-envelope text-xs"></i>
                                        {{ $supplier->email }}
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3">
                            <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full dark:bg-blue-900 dark:text-blue-300">
                                {{ $supplier->products_count }} محصول
                            </span>
                            </td>
                            <td class="px-4 py-3">
                            <span class="{{ $supplier->balance >= 0 ? 'text-green-600' : 'text-red-600' }} font-medium">
                                {{ number_format($supplier->balance) }} تومان
                            </span>
                            </td>
                            <td class="px-4 py-3">
                            <span class="bg-{{ $supplier->status_color }}-100 text-{{ $supplier->status_color }}-800 text-xs px-2 py-1 rounded-full dark:bg-{{ $supplier->status_color }}-900 dark:text-{{ $supplier->status_color }}-300">
                                {{ $supplier->status_text }}
                            </span>
                            </td>
                            <td class="px-4 py-3">
                                <div class="flex gap-2 justify-end">
                                    <a href="{{ route('suppliers.show', $supplier->id) }}"
                                       class="bg-blue-500 hover:bg-blue-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        مشاهده
                                    </a>
                                    <a href="{{ route('suppliers.edit', $supplier->id) }}"
                                       class="bg-yellow-500 hover:bg-yellow-700 text-white py-1 px-3 rounded text-sm transition-all">
                                        ویرایش
                                    </a>
                                    <form action="{{ route('suppliers.destroy', $supplier->id) }}" method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="bg-red-500 hover:bg-red-700 text-white py-1 px-3 rounded text-sm transition-all"
                                                onclick="return confirm('آیا از حذف این تأمین‌کننده اطمینان دارید؟')">
                                            حذف
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-4 py-12 text-center text-gray-500 dark:text-gray-400">
                                <i class="fas fa-truck text-4xl mb-3 text-gray-400"></i>
                                <p class="text-lg">هیچ تأمین‌کننده‌ای یافت نشد.</p>
                                <a href="{{ route('suppliers.create') }}" class="text-blue-600 hover:text-blue-700 mt-2 inline-block text-sm">
                                    اولین تأمین‌کننده را ایجاد کنید
                                </a>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- صفحه‌بندی -->
            <div class="p-4 border-t border-gray-200 dark:border-gray-700">
                {{ $suppliers->links() }}
            </div>
        </div>
    </div>
@endsection

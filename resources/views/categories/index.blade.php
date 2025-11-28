@extends('layouts.sidebar')

@section('title', 'مدیریت دسته‌بندی‌ها')
@section('page-title', 'مدیریت دسته‌بندی‌ها')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">مدیریت دسته‌بندی‌ها</h1>
                <p class="text-gray-600 mt-1">سازماندهی و مدیریت دسته‌بندی‌های محصولات</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <!-- Bulk Actions Dropdown -->
                <div class="relative" id="bulk-actions-container">
                    <button id="bulk-actions-btn"
                            class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm disabled:opacity-50 disabled:cursor-not-allowed"
                            disabled>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        عملیات گروهی
                    </button>
                </div>

                <!-- Filter Button -->
                <button id="filter-toggle" class="bg-white border border-gray-300 hover:bg-gray-50 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                    </svg>
                    فیلترها
                </button>

                <!-- Create New Category Button -->
                <a href="{{ route('categories.create') }}"
                   class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-lg hover:shadow-xl">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                    </svg>
                    دسته‌بندی جدید
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <!-- Total Categories -->
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">کل دسته‌بندی‌ها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $categories->total() }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>همه دسته‌بندی‌های سیستم</span>
                </div>
            </div>

            <!-- Active Categories -->
            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">دسته‌بندی‌های فعال</p>
                        <h3 class="text-2xl font-bold mt-1">{{ \App\Models\ProductCategory::active()->count() }}</h3>
                    </div>
                    <div class="bg-green-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-green-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>دسته‌بندی‌های فعال و قابل استفاده</span>
                </div>
            </div>

            <!-- Parent Categories -->
            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">دسته‌بندی‌های اصلی</p>
                        <h3 class="text-2xl font-bold mt-1">{{ \App\Models\ProductCategory::parents()->count() }}</h3>
                    </div>
                    <div class="bg-purple-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 7v10a2 2 0 002 2h14a2 2 0 002-2V9a2 2 0 00-2-2h-6l-2-2H5a2 2 0 00-2 2z"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-purple-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>دسته‌بندی‌های سطح اول</span>
                </div>
            </div>

            <!-- Total Products -->
            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">کل محصولات</p>
                        <h3 class="text-2xl font-bold mt-1">{{ \App\Models\Product::count() }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>تعداد کل محصولات در سیستم</span>
                </div>
            </div>
        </div>

        <!-- Bulk Actions Info Bar -->
        <div id="bulk-actions-info" class="bg-blue-50 border border-blue-200 rounded-lg p-4 hidden">
            <div class="flex items-center justify-between">
                <div class="flex items-center gap-3">
                    <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                    <span class="text-blue-800 font-medium">
                        <span id="selected-count">0</span> دسته‌بندی انتخاب شده است
                    </span>
                </div>
                <button id="clear-selection" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                    لغو انتخاب
                </button>
            </div>
        </div>

        <!-- Filters Section -->
        <div id="filters-section" class="bg-white rounded-xl shadow-lg p-5 hidden">
            <form action="{{ route('categories.index') }}" method="GET" class="space-y-4">
                <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                    <!-- Search -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">جستجو</label>
                        <input type="text" name="search"
                               class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent"
                               placeholder="نام یا توضیحات..."
                               value="{{ request('search') }}">
                    </div>

                    <!-- Parent Category -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">دسته والد</label>
                        <select name="parent_id"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه دسته‌ها</option>
                            <option value="null" {{ request('parent_id') === 'null' ? 'selected' : '' }}>دسته‌های اصلی</option>
                            @foreach(\App\Models\ProductCategory::parents()->active()->get() as $parent)
                                <option value="{{ $parent->id }}" {{ request('parent_id') == $parent->id ? 'selected' : '' }}>
                                    {{ $parent->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Status -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-1">وضعیت</label>
                        <select name="status"
                                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                            <option value="">همه وضعیت‌ها</option>
                            <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>فعال</option>
                            <option value="inactive" {{ request('status') == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                        </select>
                    </div>
                </div>
                <div class="flex gap-2 pt-2">
                    <button type="submit"
                            class="bg-blue-500 hover:bg-blue-600 text-white font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17l-4 4v-6.586a1 1 0 00-.293-.707L3.293 7.414A1 1 0 013 6.707V4z"></path>
                        </svg>
                        اعمال فیلتر
                    </button>
                    <a href="{{ route('categories.index') }}"
                       class="bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2 px-6 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                        </svg>
                        پاک کردن
                    </a>
                </div>
            </form>
        </div>

        <!-- Categories Table -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <div class="p-5 border-b border-gray-200 flex justify-between items-center">
                <h3 class="text-lg font-semibold text-gray-800">لیست دسته‌بندی‌ها</h3>
                <div class="flex items-center gap-3 text-sm text-gray-600">
                    <label class="flex items-center gap-2 cursor-pointer">
                        <input type="checkbox" id="select-all" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        <span>انتخاب همه</span>
                    </label>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full" id="categories-table">
                    <thead>
                    <tr class="bg-gray-50 border-b border-gray-200">
                        <th class="w-12 px-4 py-3 text-center">
                            <input type="checkbox" id="select-all-header" class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                        </th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">#</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">دسته‌بندی</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">مسیر</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">محصولات</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">ترتیب</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">وضعیت</th>
                        <th class="px-4 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">عملیات</th>
                    </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-200">
                    @forelse($categories as $category)
                        <tr class="hover:bg-gray-50 transition-colors" data-category-id="{{ $category->id }}">
                            <td class="w-12 px-4 py-4 text-center">
                                <input type="checkbox" class="category-checkbox rounded border-gray-300 text-blue-600 focus:ring-blue-500" value="{{ $category->id }}">
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium text-gray-900">{{ $category->id }}</td>
                            <td class="px-4 py-4">
                                <div class="flex items-center">
                                    <div class="flex-shrink-0 h-10 w-10 bg-blue-100 rounded-lg flex items-center justify-center">
                                        @if($category->icon)
                                            <i class="{{ $category->icon }} text-blue-600"></i>
                                        @else
                                            <svg class="w-5 h-5 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                            </svg>
                                        @endif
                                    </div>
                                    <div class="mr-4">
                                        <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                                        @if($category->description)
                                            <div class="text-sm text-gray-500 line-clamp-1">{{ Str::limit($category->description, 50) }}</div>
                                        @endif
                                        <div class="text-xs text-gray-400">
                                            @if($category->parent)
                                                زیرمجموعه: {{ $category->parent->name }}
                                            @else
                                                دسته اصلی
                                            @endif
                                        </div>
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-4">
                                <div class="text-sm text-gray-600">
                                    {{ $category->full_path }}
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-center">
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-blue-100 text-blue-800">
                                    {{ $category->products_count }} محصول
                                </span>
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="text-sm text-gray-600 text-center">
                                    {{ $category->sort_order ?? 0 }}
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap">
                                <div class="flex flex-col gap-1">
                                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                        {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-gray-100 text-gray-800' }}">
                                        {{ $category->is_active ? 'فعال' : 'غیرفعال' }}
                                    </span>
                                    @if($category->children_count > 0)
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-purple-100 text-purple-800">
                                            {{ $category->children_count }} زیردسته
                                        </span>
                                    @endif
                                </div>
                            </td>
                            <td class="px-4 py-4 whitespace-nowrap text-sm font-medium">
                                <div class="flex gap-2 justify-end">
                                    <!-- View Button -->
                                    <a href="{{ route('categories.show', $category->id) }}"
                                       class="text-blue-600 hover:text-blue-900 bg-blue-50 hover:bg-blue-100 p-2 rounded-lg transition-colors"
                                       title="مشاهده">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                                        </svg>
                                    </a>

                                    <!-- Edit Button -->
                                    <a href="{{ route('categories.edit', $category->id) }}"
                                       class="text-yellow-600 hover:text-yellow-900 bg-yellow-50 hover:bg-yellow-100 p-2 rounded-lg transition-colors"
                                       title="ویرایش">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                                        </svg>
                                    </a>

                                    <!-- Toggle Status Button -->
                                    <form action="{{ route('categories.toggle-status', $category->id) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                                class="text-green-600 hover:text-green-900 bg-green-50 hover:bg-green-100 p-2 rounded-lg transition-colors"
                                                title="{{ $category->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}">
                                            @if($category->is_active)
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                                                </svg>
                                            @else
                                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                                </svg>
                                            @endif
                                        </button>
                                    </form>

                                    <!-- Delete Button -->
                                    <form action="{{ route('categories.destroy', $category->id) }}"
                                          method="POST" class="inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                                class="text-red-600 hover:text-red-900 bg-red-50 hover:bg-red-100 p-2 rounded-lg transition-colors"
                                                onclick="return confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟')"
                                                title="حذف">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                            </svg>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-4 py-12 text-center">
                                <div class="flex flex-col items-center justify-center text-gray-500">
                                    <svg class="w-16 h-16 mb-4 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                                    </svg>
                                    <p class="text-lg font-medium mb-2">هیچ دسته‌بندی یافت نشد</p>
                                    <p class="text-sm mb-4">می‌توانید اولین دسته‌بندی را ایجاد کنید</p>
                                    <a href="{{ route('categories.create') }}"
                                       class="bg-blue-500 hover:bg-blue-600 text-white px-4 py-2 rounded-lg transition-colors flex items-center gap-2">
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                        </svg>
                                        ایجاد دسته‌بندی جدید
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>

            <!-- Pagination -->
            @if($categories->hasPages())
                <div class="px-5 py-4 border-t border-gray-200">
                    <div class="flex flex-col sm:flex-row items-center justify-between gap-4">
                        <div class="text-sm text-gray-600">
                            نمایش
                            <span class="font-medium text-gray-800">{{ $categories->firstItem() }}</span>
                            تا
                            <span class="font-medium text-gray-800">{{ $categories->lastItem() }}</span>
                            از
                            <span class="font-medium text-gray-800">{{ $categories->total() }}</span>
                            نتیجه
                        </div>

                        <div class="flex items-center gap-1">
                            <!-- Previous Page -->
                            <a href="{{ $categories->previousPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ $categories->onFirstPage()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                                قبلی
                            </a>

                            <!-- Page Numbers -->
                            <div class="flex items-center gap-1 mx-2">
                                @php
                                    $current = $categories->currentPage();
                                    $last = $categories->lastPage();
                                    $start = max(1, $current - 2);
                                    $end = min($last, $current + 2);
                                @endphp

                                @if($start > 1)
                                    <a href="{{ $categories->url(1) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        1
                                    </a>
                                    @if($start > 2)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                @endif

                                @for($i = $start; $i <= $end; $i++)
                                    <a href="{{ $categories->url($i) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200 min-w-[40px] text-center
                                  {{ $i == $current
                                     ? 'bg-blue-500 border-blue-500 text-white shadow-lg shadow-blue-500/25'
                                     : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500' }}">
                                        {{ $i }}
                                    </a>
                                @endfor

                                @if($end < $last)
                                    @if($end < $last - 1)
                                        <span class="px-2 py-2 text-gray-400">...</span>
                                    @endif
                                    <a href="{{ $categories->url($last) }}"
                                       class="px-3 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                                  bg-white border-gray-300 text-gray-700
                                  hover:bg-gray-50 hover:border-blue-500">
                                        {{ $last }}
                                    </a>
                                @endif
                            </div>

                            <!-- Next Page -->
                            <a href="{{ $categories->nextPageUrl() ?: '#' }}"
                               class="flex items-center gap-2 px-4 py-2 text-sm font-medium rounded-lg border transition-all duration-200
                          {{ !$categories->hasMorePages()
                             ? 'bg-gray-100 border-gray-300 text-gray-400 cursor-not-allowed'
                             : 'bg-white border-gray-300 text-gray-700 hover:bg-gray-50 hover:border-blue-500 hover:text-blue-600' }}">
                                بعدی
                                <svg class="w-4 h-4 rotate-180" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                </svg>
                            </a>
                        </div>

                        <!-- Items Per Page -->
                        <div class="flex items-center gap-2 text-sm text-gray-600">
                            <span>نمایش در هر صفحه:</span>
                            <select class="text-sm border border-gray-300 rounded-lg px-3 py-1.5 bg-white text-gray-700 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent">
                                <option value="15" {{ request('per_page', 15) == 15 ? 'selected' : '' }}>15</option>
                                <option value="25" {{ request('per_page') == 25 ? 'selected' : '' }}>25</option>
                                <option value="50" {{ request('per_page') == 50 ? 'selected' : '' }}>50</option>
                                <option value="100" {{ request('per_page') == 100 ? 'selected' : '' }}>100</option>
                            </select>
                        </div>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Bulk Actions Modal -->
    <div id="bulk-actions-modal" class="fixed inset-0 bg-black bg-opacity-50 flex items-center justify-center z-50 hidden">
        <div class="bg-white rounded-xl shadow-2xl w-full max-w-md mx-4">
            <div class="p-6 border-b border-gray-200">
                <h3 class="text-lg font-semibold text-gray-800">عملیات گروهی</h3>
                <p class="text-sm text-gray-600 mt-1" id="selected-categories-count">بر روی 0 دسته‌بندی انتخاب شده</p>
            </div>

            <div class="p-6 space-y-4">
                <div class="space-y-3">
                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="activate" class="text-green-600 focus:ring-green-500">
                        <div>
                            <span class="font-medium text-gray-800">فعال کردن</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت دسته‌بندی‌ها به فعال</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="deactivate" class="text-orange-600 focus:ring-orange-500">
                        <div>
                            <span class="font-medium text-gray-800">غیرفعال کردن</span>
                            <p class="text-sm text-gray-600">تغییر وضعیت دسته‌بندی‌ها به غیرفعال</p>
                        </div>
                    </label>

                    <label class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg hover:bg-gray-50 cursor-pointer">
                        <input type="radio" name="bulk-action" value="delete" class="text-red-600 focus:ring-red-500">
                        <div>
                            <span class="font-medium text-gray-800">حذف</span>
                            <p class="text-sm text-gray-600">حذف دسته‌بندی‌های انتخاب شده</p>
                        </div>
                    </label>
                </div>
            </div>

            <div class="p-6 border-t border-gray-200 flex gap-3">
                <button type="button" id="cancel-bulk-action"
                        class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all">
                    انصراف
                </button>
                <button type="button" id="confirm-bulk-action"
                        class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all disabled:opacity-50 disabled:cursor-not-allowed"
                        disabled>
                    اجرای عملیات
                </button>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Bulk Actions Functionality
            const bulkActionsBtn = document.getElementById('bulk-actions-btn');
            const bulkActionsModal = document.getElementById('bulk-actions-modal');
            const bulkActionsInfo = document.getElementById('bulk-actions-info');
            const selectedCountSpan = document.getElementById('selected-count');
            const selectedCategoriesCount = document.getElementById('selected-categories-count');
            const clearSelectionBtn = document.getElementById('clear-selection');
            const selectAllHeader = document.getElementById('select-all-header');
            const selectAll = document.getElementById('select-all');
            const categoryCheckboxes = document.querySelectorAll('.category-checkbox');
            const cancelBulkAction = document.getElementById('cancel-bulk-action');
            const confirmBulkAction = document.getElementById('confirm-bulk-action');
            const bulkActionRadios = document.querySelectorAll('input[name="bulk-action"]');

            let selectedCategories = new Set();

            // Toggle filters section
            const filterToggle = document.getElementById('filter-toggle');
            const filtersSection = document.getElementById('filters-section');
            if (filterToggle && filtersSection) {
                filterToggle.addEventListener('click', function() {
                    filtersSection.classList.toggle('hidden');
                });
            }

            // Checkbox functionality
            function updateSelection() {
                selectedCategories.clear();
                categoryCheckboxes.forEach(checkbox => {
                    if (checkbox.checked) {
                        selectedCategories.add(checkbox.value);
                    }
                });

                const selectedCount = selectedCategories.size;
                selectedCountSpan.textContent = selectedCount;
                selectedCategoriesCount.textContent = `بر روی ${selectedCount} دسته‌بندی انتخاب شده`;

                // Enable/disable bulk actions button
                bulkActionsBtn.disabled = selectedCount === 0;

                // Show/hide bulk actions info
                if (selectedCount > 0) {
                    bulkActionsInfo.classList.remove('hidden');
                } else {
                    bulkActionsInfo.classList.add('hidden');
                }

                // Update select all checkboxes
                const allChecked = selectedCount === categoryCheckboxes.length;
                const someChecked = selectedCount > 0 && selectedCount < categoryCheckboxes.length;

                selectAll.checked = allChecked;
                selectAllHeader.checked = allChecked;

                if (someChecked) {
                    selectAll.indeterminate = true;
                    selectAllHeader.indeterminate = true;
                } else {
                    selectAll.indeterminate = false;
                    selectAllHeader.indeterminate = false;
                }
            }

            // Select all functionality
            selectAllHeader.addEventListener('change', function() {
                const isChecked = this.checked;
                categoryCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            selectAll.addEventListener('change', function() {
                const isChecked = this.checked;
                categoryCheckboxes.forEach(checkbox => {
                    checkbox.checked = isChecked;
                });
                updateSelection();
            });

            // Individual checkbox functionality
            categoryCheckboxes.forEach(checkbox => {
                checkbox.addEventListener('change', updateSelection);
            });

            // Clear selection
            clearSelectionBtn.addEventListener('click', function() {
                categoryCheckboxes.forEach(checkbox => {
                    checkbox.checked = false;
                });
                updateSelection();
            });

            // Bulk actions modal
            bulkActionsBtn.addEventListener('click', function() {
                if (!this.disabled) {
                    bulkActionsModal.classList.remove('hidden');
                }
            });

            cancelBulkAction.addEventListener('click', function() {
                bulkActionsModal.classList.add('hidden');
                // Reset form
                bulkActionRadios.forEach(radio => radio.checked = false);
                confirmBulkAction.disabled = true;
            });

            // Bulk action selection
            bulkActionRadios.forEach(radio => {
                radio.addEventListener('change', function() {
                    confirmBulkAction.disabled = false;
                });
            });

            // Confirm bulk action
            confirmBulkAction.addEventListener('click', function() {
                const selectedAction = document.querySelector('input[name="bulk-action"]:checked');
                if (!selectedAction) return;

                const categoryIds = Array.from(selectedCategories);

                switch(selectedAction.value) {
                    case 'activate':
                        bulkUpdateStatus(categoryIds, true);
                        break;
                    case 'deactivate':
                        bulkUpdateStatus(categoryIds, false);
                        break;
                    case 'delete':
                        bulkDelete(categoryIds);
                        break;
                }

                bulkActionsModal.classList.add('hidden');
            });



            // Initialize selection
            updateSelection();
        });
    </script>

    <style>
        .line-clamp-1 {
            overflow: hidden;
            display: -webkit-box;
            -webkit-box-orient: vertical;
            -webkit-line-clamp: 1;
        }
    </style>
@endsection

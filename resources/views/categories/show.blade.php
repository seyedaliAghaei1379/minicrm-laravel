@extends('layouts.sidebar')

@section('title', $category->name)
@section('page-title', $category->name)

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div class="flex items-center gap-4">
                @if($category->icon)
                    <div class="p-3 rounded-xl bg-blue-50 text-blue-600">
                        <i class="{{ $category->icon }} text-2xl"></i>
                    </div>
                @else
                    <div class="p-3 rounded-xl bg-blue-50 text-blue-600">
                        <svg class="w-8 h-8" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                @endif
                <div>
                    <h1 class="text-2xl font-bold text-gray-800">{{ $category->name }}</h1>
                    <div class="flex items-center gap-2 mt-1">
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $category->is_active ? 'فعال' : 'غیرفعال' }}
                        </span>
                        @if($category->parent)
                            <span class="text-gray-600 text-sm">زیرمجموعه: {{ $category->parent->name }}</span>
                        @else
                            <span class="text-gray-600 text-sm">دسته اصلی</span>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('categories.edit', $category->id) }}"
                   class="bg-yellow-500 hover:bg-yellow-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                    </svg>
                    ویرایش
                </a>
                <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="bg-red-500 hover:bg-red-600 text-white px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm"
                            onclick="return confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟')">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        حذف
                    </button>
                </form>
                <a href="{{ route('categories.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-4 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت
                </a>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
            <div class="bg-gradient-to-br from-blue-500 to-blue-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-blue-100 text-sm">محصولات این دسته</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $category->products_count }}</h3>
                    </div>
                    <div class="bg-blue-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-blue-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>تعداد محصولات در این دسته</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-green-500 to-green-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-green-100 text-sm">کل محصولات</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $category->total_products_count }}</h3>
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
                    <span>شامل محصولات زیردسته‌ها</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-purple-500 to-purple-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-purple-100 text-sm">زیردسته‌ها</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $category->children->count() }}</h3>
                    </div>
                    <div class="bg-purple-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11H5m14 0a2 2 0 012 2v6a2 2 0 01-2 2H5a2 2 0 01-2-2v-6a2 2 0 012-2m14 0V9a2 2 0 00-2-2M5 11V9a2 2 0 012-2m0 0V5a2 2 0 012-2h6a2 2 0 012 2v2M7 7h10"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-purple-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>تعداد زیردسته‌های این دسته</span>
                </div>
            </div>

            <div class="bg-gradient-to-br from-orange-500 to-orange-600 text-white p-5 rounded-xl shadow-lg">
                <div class="flex items-center justify-between">
                    <div>
                        <p class="text-orange-100 text-sm">سطح</p>
                        <h3 class="text-2xl font-bold mt-1">{{ $category->depth + 1 }}</h3>
                    </div>
                    <div class="bg-orange-400/30 p-3 rounded-lg">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l4-4 4 4m0 6l-4 4-4-4"></path>
                        </svg>
                    </div>
                </div>
                <div class="flex items-center mt-4 text-orange-100 text-sm">
                    <svg class="w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                    <span>عمق دسته‌بندی در ساختار درختی</span>
                </div>
            </div>
        </div>

        <!-- Main Content -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Left Column - Category Details -->
            <div class="lg:col-span-2 space-y-6">
                <!-- Category Information -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات دسته‌بندی</h3>
                    <div class="space-y-4">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">نام دسته‌بندی</label>
                                <p class="text-gray-900">{{ $category->name }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">نامک (Slug)</label>
                                <p class="text-gray-900">{{ $category->slug }}</p>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-1">توضیحات</label>
                            <p class="text-gray-900">{{ $category->description ?? 'بدون توضیحات' }}</p>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">دسته والد</label>
                                <p class="text-gray-900">
                                    @if($category->parent)
                                        <a href="{{ route('categories.show', $category->parent->id) }}" class="text-blue-600 hover:text-blue-800">
                                            {{ $category->parent->name }}
                                        </a>
                                    @else
                                        <span class="text-gray-500">بدون والد</span>
                                    @endif
                                </p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ترتیب نمایش</label>
                                <p class="text-gray-900">{{ $category->sort_order ?? 0 }}</p>
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-1">ایجاد شده توسط</label>
                                <p class="text-gray-900">{{ $category->creator->name ?? 'سیستم' }}</p>
                            </div>
                        </div>

                        @if($category->color || $category->icon)
                            <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                @if($category->color)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">رنگ</label>
                                        <div class="flex items-center gap-2">
                                            <div class="w-6 h-6 rounded-full border border-gray-300" style="background-color: {{ $category->color }}"></div>
                                            <span class="text-gray-900">{{ $category->color }}</span>
                                        </div>
                                    </div>
                                @endif
                                @if($category->icon)
                                    <div>
                                        <label class="block text-sm font-medium text-gray-700 mb-1">آیکون</label>
                                        <div class="flex items-center gap-2">
                                            <i class="{{ $category->icon }} text-xl text-gray-700"></i>
                                            <span class="text-gray-900">{{ $category->icon }}</span>
                                        </div>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Recent Products -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-800">آخرین محصولات</h3>
                        <a href="{{ route('products.index', ['category_id' => $category->id]) }}"
                           class="text-blue-600 hover:text-blue-800 text-sm font-medium flex items-center gap-1">
                            مشاهده همه
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                            </svg>
                        </a>
                    </div>

                    @if($category->products->count() > 0)
                        <div class="space-y-3">
                            @foreach($category->products as $product)
                                <div class="flex items-center justify-between p-3 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors">
                                    <div class="flex items-center gap-3">
                                        @if($product->image)
                                            <img src="{{ asset('storage/' . $product->image) }}"
                                                 alt="{{ $product->name }}"
                                                 class="w-10 h-10 rounded-lg object-cover">
                                        @else
                                            <div class="w-10 h-10 bg-gray-100 rounded-lg flex items-center justify-center">
                                                <svg class="w-5 h-5 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                                </svg>
                                            </div>
                                        @endif
                                        <div>
                                            <h4 class="font-medium text-gray-900">{{ $product->name }}</h4>
                                            <p class="text-sm text-gray-500">{{ $product->sku }}</p>
                                        </div>
                                    </div>
                                    <div class="flex items-center gap-4">
                                        <span class="text-sm font-medium text-gray-900">{{ number_format($product->price) }} تومان</span>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            {{ $product->stock_status == 'in_stock' ? 'bg-green-100 text-green-800' :
                                               ($product->stock_status == 'low_stock' ? 'bg-yellow-100 text-yellow-800' :
                                               'bg-red-100 text-red-800') }}">
                                            {{ $product->stock_status_text }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-8 text-gray-500">
                            <svg class="w-12 h-12 mx-auto text-gray-300 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                            </svg>
                            <p>هیچ محصولی در این دسته وجود ندارد</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Right Column - Hierarchy and Actions -->
            <div class="space-y-6">
                <!-- Category Hierarchy -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">سلسله مراتب</h3>
                    <div class="space-y-3">
                        <!-- Breadcrumb -->
                        <div class="bg-gray-50 rounded-lg p-3">
                            <p class="text-sm text-gray-600 mb-2">مسیر کامل:</p>
                            <div class="flex items-center flex-wrap gap-1 text-sm">
                                @foreach($category->getAncestors() as $ancestor)
                                    <a href="{{ route('categories.show', $ancestor->id) }}" class="text-blue-600 hover:text-blue-800">
                                        {{ $ancestor->name }}
                                    </a>
                                    <svg class="w-4 h-4 text-gray-400" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                    </svg>
                                @endforeach
                                <span class="text-gray-900 font-medium">{{ $category->name }}</span>
                            </div>
                        </div>

                        <!-- Subcategories -->
                        @if($category->children->count() > 0)
                            <div>
                                <p class="text-sm text-gray-600 mb-2">زیردسته‌ها:</p>
                                <div class="space-y-2">
                                    @foreach($category->children as $child)
                                        <a href="{{ route('categories.show', $child->id) }}"
                                           class="flex items-center justify-between p-2 border border-gray-200 rounded-lg hover:bg-gray-50 transition-colors group">
                                            <div class="flex items-center gap-2">
                                                @if($child->icon)
                                                    <i class="{{ $child->icon }} text-gray-500"></i>
                                                @endif
                                                <span class="text-gray-700 group-hover:text-blue-600">{{ $child->name }}</span>
                                            </div>
                                            <div class="flex items-center gap-2">
                                                <span class="text-xs text-gray-500 bg-gray-100 px-2 py-1 rounded">
                                                    {{ $child->products_count }} محصول
                                                </span>
                                                <svg class="w-4 h-4 text-gray-400 group-hover:text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                                                </svg>
                                            </div>
                                        </a>
                                    @endforeach
                                </div>
                            </div>
                        @else
                            <div class="text-center py-4 text-gray-500">
                                <p class="text-sm">این دسته زیردسته ندارد</p>
                            </div>
                        @endif
                    </div>
                </div>

                <!-- Quick Actions -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">عملیات سریع</h3>
                    <div class="space-y-3">
                        <a href="{{ route('products.create', ['category_id' => $category->id]) }}"
                           class="w-full bg-blue-500 hover:bg-blue-600 text-white py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                            </svg>
                            افزودن محصول جدید
                        </a>

                        @if($category->children->count() > 0)
                            <a href="{{ route('categories.create', ['parent_id' => $category->id]) }}"
                               class="w-full bg-green-500 hover:bg-green-600 text-white py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                افزودن زیردسته
                            </a>
                        @else
                            <a href="{{ route('categories.create', ['parent_id' => $category->id]) }}"
                               class="w-full bg-green-500 hover:bg-green-600 text-white py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
                                </svg>
                                افزودن زیردسته
                            </a>
                        @endif

                        <form action="{{ route('categories.toggle-status', $category->id) }}" method="POST" class="w-full">
                            @csrf
                            <button type="submit"
                                    class="w-full {{ $category->is_active ? 'bg-orange-500 hover:bg-orange-600' : 'bg-green-500 hover:bg-green-600' }} text-white py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 12h.01M12 12h.01M16 12h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                                {{ $category->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                            </button>
                        </form>
                    </div>
                </div>

                <!-- Category Stats -->
                <div class="bg-white rounded-xl shadow-lg p-6">
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">آمار</h3>
                    <div class="space-y-4">
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">تاریخ ایجاد:</span>
                            <span class="text-gray-900">{{ jdate($category->created_at)->format('Y/m/d H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">آخرین بروزرسانی:</span>
                            <span class="text-gray-900">{{ jdate($category->updated_at)->format('Y/m/d H:i') }}</span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">محصولات فعال:</span>
                            <span class="text-green-600 font-medium">
                                {{ $category->products->where('status', 'active')->count() }}
                            </span>
                        </div>
                        <div class="flex justify-between items-center">
                            <span class="text-gray-600">زیردسته‌های فعال:</span>
                            <span class="text-green-600 font-medium">
                                {{ $category->children->where('is_active', true)->count() }}
                            </span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        .category-path {
            direction: ltr;
        }
    </style>
@endsection

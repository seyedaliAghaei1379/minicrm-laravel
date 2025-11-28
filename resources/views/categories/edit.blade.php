@extends('layouts.sidebar')

@section('title', 'ویرایش دسته‌بندی - ' . $category->name)
@section('page-title', 'ویرایش دسته‌بندی')

@section('content')
    <div class="space-y-6">
        <!-- Header Section -->
        <div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">ویرایش دسته‌بندی</h1>
                <p class="text-gray-600 mt-1">ویرایش اطلاعات دسته‌بندی "{{ $category->name }}"</p>
            </div>

            <!-- Action Buttons -->
            <div class="flex gap-3 flex-wrap">
                <a href="{{ route('categories.index') }}"
                   class="bg-gray-200 hover:bg-gray-300 text-gray-700 px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"></path>
                    </svg>
                    بازگشت به لیست
                </a>

                <!-- View Category -->
                <a href="{{ route('categories.show', $category->id) }}"
                   class="bg-green-500 hover:bg-green-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                    </svg>
                    مشاهده
                </a>
            </div>
        </div>

        <!-- Category Info Card -->
        <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
            <!-- Basic Info -->
            <div class="bg-white rounded-xl shadow-lg p-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">اطلاعات پایه</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">تعداد محصولات:</span>
                        <span class="font-medium text-gray-800">{{ $category->products_count }} محصول</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">وضعیت:</span>
                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium {{ $category->is_active ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                            {{ $category->is_active ? 'فعال' : 'غیرفعال' }}
                        </span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">تاریخ ایجاد:</span>
                        <span class="font-medium text-gray-800">{{ jdate($category->created_at)->format('Y/m/d') }}</span>
                    </div>
                    @if($category->parent)
                        <div class="flex justify-between items-center">
                            <span class="text-sm text-gray-600">دسته والد:</span>
                            <span class="font-medium text-gray-800">{{ $category->parent->name }}</span>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Appearance Preview -->
            <div class="bg-white rounded-xl shadow-lg p-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">پیش‌نمایش ظاهر</h3>
                <div class="flex items-center gap-3 p-3 border border-gray-200 rounded-lg">
                    @if($category->icon)
                        <div class="flex-shrink-0 w-8 h-8 flex items-center justify-center rounded-lg {{ $category->color ? 'text-white' : 'text-blue-600 bg-blue-100' }}"
                             style="{{ $category->color ? "background-color: {$category->color}" : '' }}">
                            <i class="{{ $category->icon }} text-sm"></i>
                        </div>
                    @else
                        <div class="flex-shrink-0 w-8 h-8 bg-blue-100 rounded-lg flex items-center justify-center">
                            <svg class="w-4 h-4 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"></path>
                            </svg>
                        </div>
                    @endif
                    <div>
                        <div class="text-sm font-medium text-gray-900">{{ $category->name }}</div>
                        @if($category->description)
                            <div class="text-xs text-gray-500 mt-1">{{ Str::limit($category->description, 50) }}</div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white rounded-xl shadow-lg p-5">
                <h3 class="text-lg font-semibold text-gray-800 mb-4">عملیات سریع</h3>
                <div class="space-y-2">
                    <form action="{{ route('categories.toggle-status', $category->id) }}" method="POST" class="inline-block w-full">
                        @csrf
                        <button type="submit"
                                class="w-full flex items-center gap-2 px-3 py-2 text-sm rounded-lg transition-all {{ $category->is_active ? 'bg-orange-50 text-orange-700 hover:bg-orange-100' : 'bg-green-50 text-green-700 hover:bg-green-100' }}">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            {{ $category->is_active ? 'غیرفعال کردن' : 'فعال کردن' }}
                        </button>
                    </form>

                    @if($category->products_count == 0 && $category->children_count == 0)
                        <form action="{{ route('categories.destroy', $category->id) }}" method="POST" class="inline-block w-full"
                              onsubmit="return confirm('آیا از حذف این دسته‌بندی اطمینان دارید؟')">
                            @csrf
                            @method('DELETE')
                            <button type="submit"
                                    class="w-full flex items-center gap-2 px-3 py-2 text-sm bg-red-50 text-red-700 rounded-lg hover:bg-red-100 transition-all">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                </svg>
                                حذف دسته‌بندی
                            </button>
                        </form>
                    @else
                        <button disabled
                                class="w-full flex items-center gap-2 px-3 py-2 text-sm bg-gray-100 text-gray-400 rounded-lg cursor-not-allowed"
                                title="این دسته‌بندی دارای محصول یا زیردسته است">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                            </svg>
                            قابل حذف نیست
                        </button>
                    @endif
                </div>
            </div>
        </div>

        <!-- Form Section -->
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <form action="{{ route('categories.update', $category->id) }}" method="POST">
                @csrf
                @method('PUT')

                <div class="p-6 space-y-6">
                    <!-- Basic Information -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">اطلاعات پایه</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Name -->
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                                    نام دسته‌بندی
                                    <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       id="name"
                                       name="name"
                                       value="{{ old('name', $category->name) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="نام دسته‌بندی را وارد کنید"
                                       required>
                                @error('name')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Slug -->
                            <div>
                                <label for="slug" class="block text-sm font-medium text-gray-700 mb-2">
                                    نامک (Slug)
                                </label>
                                <input type="text"
                                       id="slug"
                                       name="slug"
                                       value="{{ old('slug', $category->slug) }}"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="به صورت خودکار ایجاد می‌شود">
                                @error('slug')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Parent Category -->
                            <div>
                                <label for="parent_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    دسته والد
                                </label>
                                <select id="parent_id"
                                        name="parent_id"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                                    <option value="">بدون والد (دسته اصلی)</option>
                                    @foreach($parentCategories as $parent)
                                        <option value="{{ $parent->id }}"
                                            {{ old('parent_id', $category->parent_id) == $parent->id ? 'selected' : '' }}
                                            {{ $parent->id == $category->id ? 'disabled' : '' }}>
                                            {{ $parent->name }}
                                            @if($parent->id == $category->id)
                                                (خود دسته)
                                            @endif
                                        </option>
                                    @endforeach
                                </select>
                                @error('parent_id')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Sort Order -->
                            <div>
                                <label for="sort_order" class="block text-sm font-medium text-gray-700 mb-2">
                                    ترتیب نمایش
                                </label>
                                <input type="number"
                                       id="sort_order"
                                       name="sort_order"
                                       value="{{ old('sort_order', $category->sort_order) }}"
                                       min="0"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                       placeholder="0">
                                @error('sort_order')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Appearance -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">ظاهر و نمایش</h3>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <!-- Icon -->
                            <div>
                                <label for="icon" class="block text-sm font-medium text-gray-700 mb-2">
                                    آیکون
                                </label>
                                <div class="flex gap-3">
                                    <input type="text"
                                           id="icon"
                                           name="icon"
                                           value="{{ old('icon', $category->icon) }}"
                                           class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                           placeholder="نام آیکون (مثلاً: fas fa-home)">
                                    @if($category->icon)
                                        <div class="flex-shrink-0 w-12 h-12 flex items-center justify-center rounded-lg {{ $category->color ? 'text-white' : 'text-blue-600 bg-blue-100' }}"
                                             style="{{ $category->color ? "background-color: {$category->color}" : '' }}">
                                            <i class="{{ $category->icon }} text-lg"></i>
                                        </div>
                                    @endif
                                </div>
                                @error('icon')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">می‌توانید از آیکون‌های Font Awesome استفاده کنید</p>
                            </div>

                            <!-- Color -->
                            <div>
                                <label for="color" class="block text-sm font-medium text-gray-700 mb-2">
                                    رنگ
                                </label>
                                <div class="flex gap-2">
                                    <input type="color"
                                           id="color_picker"
                                           value="{{ old('color', $category->color ?: '#3B82F6') }}"
                                           class="w-12 h-12 border border-gray-300 rounded-lg cursor-pointer">
                                    <input type="text"
                                           id="color"
                                           name="color"
                                           value="{{ old('color', $category->color) }}"
                                           class="flex-1 px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                           placeholder="کد هگز (مثلاً: #3B82F6)">
                                    @if($category->color)
                                        <div class="flex-shrink-0 w-12 h-12 rounded-lg border border-gray-300"
                                             style="background-color: {{ $category->color }}"></div>
                                    @endif
                                </div>
                                @error('color')
                                <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- Description -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">توضیحات</h3>

                        <div>
                            <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                                توضیحات دسته‌بندی
                            </label>
                            <textarea id="description"
                                      name="description"
                                      rows="4"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                      placeholder="توضیحات مربوط به این دسته‌بندی را وارد کنید">{{ old('description', $category->description) }}</textarea>
                            @error('description')
                            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <!-- Status -->
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800 mb-4 pb-2 border-b border-gray-200">وضعیت</h3>

                        <div class="flex items-center gap-4">
                            <label class="flex items-center gap-2 cursor-pointer">
                                <input type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $category->is_active) ? 'checked' : '' }}
                                       class="rounded border-gray-300 text-blue-600 focus:ring-blue-500">
                                <span class="text-sm font-medium text-gray-700">دسته‌بندی فعال باشد</span>
                            </label>
                        </div>
                        <p class="mt-1 text-xs text-gray-500">دسته‌بندی‌های غیرفعال در لیست محصولات نمایش داده نمی‌شوند</p>
                    </div>
                </div>

                <!-- Form Actions -->
                <div class="px-6 py-4 bg-gray-50 border-t border-gray-200 flex gap-3">
                    <a href="{{ route('categories.index') }}"
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </a>
                    <button type="submit"
                            class="flex-1 bg-blue-500 hover:bg-blue-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        بروزرسانی دسته‌بندی
                    </button>
                </div>
            </form>
        </div>

        <!-- Danger Zone -->
        @if($category->products_count == 0 && $category->children_count == 0)
            <div class="bg-red-50 border border-red-200 rounded-xl p-5">
                <div class="flex items-start gap-3">
                    <svg class="w-5 h-5 text-red-600 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-2.5L13.732 4c-.77-.833-1.964-.833-2.732 0L4.082 16.5c-.77.833.192 2.5 1.732 2.5z"></path>
                    </svg>
                    <div class="flex-1">
                        <h4 class="text-sm font-medium text-red-800">منطقه خطر</h4>
                        <p class="text-xs text-red-700 mt-1">این عمل غیرقابل بازگشت است. لطفاً با احتیاط ادامه دهید.</p>

                        <div class="mt-3">
                            <form action="{{ route('categories.destroy', $category->id) }}" method="POST"
                                  onsubmit="return confirm('آیا مطمئن هستید؟ این عمل غیرقابل بازگشت است.')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                        class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 rounded-lg text-sm font-medium transition-all flex items-center gap-2">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                                    </svg>
                                    حذف دائمی دسته‌بندی
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endif
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-generate slug from name
            const nameInput = document.getElementById('name');
            const slugInput = document.getElementById('slug');

            nameInput.addEventListener('blur', function() {
                if (!slugInput.value || slugInput.value === '{{ $category->slug }}') {
                    // Simple slug generation
                    const slug = this.value
                        .trim()
                        .toLowerCase()
                        .replace(/[^a-z0-9\u0600-\u06FF\s-]/g, '')
                        .replace(/[\s-]+/g, '-')
                        .replace(/^-+|-+$/g, '');

                    slugInput.value = slug;
                }
            });

            // Color picker integration
            const colorPicker = document.getElementById('color_picker');
            const colorInput = document.getElementById('color');

            // Set initial color picker value
            colorPicker.value = colorInput.value || '#3B82F6';

            // Update text input when color picker changes
            colorPicker.addEventListener('input', function() {
                colorInput.value = this.value;
            });

            // Update color picker when text input changes
            colorInput.addEventListener('input', function() {
                if (this.value.match(/^#[0-9A-F]{6}$/i)) {
                    colorPicker.value = this.value;
                }
            });

            // Form validation
            const form = document.querySelector('form');
            form.addEventListener('submit', function(e) {
                const name = nameInput.value.trim();

                if (!name) {
                    e.preventDefault();
                    alert('لطفاً نام دسته‌بندی را وارد کنید');
                    nameInput.focus();
                    return;
                }

                // Prevent selecting self as parent
                const parentSelect = document.getElementById('parent_id');
                const selectedOption = parentSelect.options[parentSelect.selectedIndex];
                if (selectedOption.disabled) {
                    e.preventDefault();
                    alert('نمی‌توانید این دسته را به عنوان والد انتخاب کنید.');
                    return;
                }
            });

            // Parent category validation
            const parentSelect = document.getElementById('parent_id');
            parentSelect.addEventListener('change', function() {
                const selectedOption = this.options[this.selectedIndex];
                if (selectedOption.disabled) {
                    this.value = '{{ $category->parent_id }}';
                    alert('نمی‌توانید این دسته را به عنوان والد انتخاب کنید.');
                }
            });
        });
    </script>

    <!-- Font Awesome for icons preview -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endsection

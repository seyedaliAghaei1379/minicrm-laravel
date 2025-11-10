@extends('layouts.sidebar')

@section('title', 'ایجاد نقش جدید')
@section('page-title', 'ایجاد نقش جدید')

@section('content')
<div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
    <form action="{{ route('roles.store') }}" method="POST">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">
            <!-- نام نقش (انگلیسی) -->
            <div>
                <label for="name" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                    نام نقش (انگلیسی) *
                </label>
                <input type="text" name="name" id="name" value="{{ old('name') }}"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                       placeholder="مثال: manager" required>
                @error('name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- نام نمایشی -->
            <div>
                <label for="display_name" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                    نام نمایشی *
                </label>
                <input type="text" name="display_name" id="display_name" value="{{ old('display_name') }}"
                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                       placeholder="مثال: مدیر" required>
                @error('display_name')
                    <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                @enderror
            </div>
        </div>

        <!-- توضیحات -->
        <div class="mb-6">
            <label for="description" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
                توضیحات
            </label>
            <textarea name="description" id="description" rows="3"
                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white"
                      placeholder="توضیحات مربوط به این نقش...">{{ old('description') }}</textarea>
            @error('description')
                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
            @enderror
        </div>

        <!-- دسترسی‌ها -->
        <div class="mb-6">
            <h3 class="text-lg font-semibold mb-4 text-gray-800 dark:text-white">
                <i class="fas fa-key text-blue-500"></i> دسترسی‌ها
            </h3>

            <div class="space-y-4">
                @foreach($permissions as $group => $groupPermissions)
                <div class="bg-gray-50 dark:bg-gray-700 rounded-lg p-4">
                    <div class="flex items-center mb-3">
                        <input type="checkbox" id="select-all-{{ $group }}" 
                               class="w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                               onchange="toggleGroup('{{ $group }}', this.checked)">
                        <label for="select-all-{{ $group }}" class="mr-2 font-semibold text-gray-700 dark:text-gray-300">
                            {{ __($group) }} (انتخاب همه)
                        </label>
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                        @foreach($groupPermissions as $permission)
                        <div class="flex items-center">
                            <input type="checkbox" name="permissions[]" value="{{ $permission->id }}" 
                                   id="permission-{{ $permission->id }}"
                                   class="permission-{{ $group }} w-4 h-4 text-blue-600 rounded focus:ring-blue-500"
                                   {{ in_array($permission->id, old('permissions', [])) ? 'checked' : '' }}>
                            <label for="permission-{{ $permission->id }}" class="mr-2 text-sm text-gray-600 dark:text-gray-400">
                                {{ $permission->display_name }}
                            </label>
                        </div>
                        @endforeach
                    </div>
                </div>
                @endforeach
            </div>
        </div>

        <!-- دکمه‌ها -->
        <div class="flex gap-3">
            <button type="submit" 
                    class="bg-blue-500 hover:bg-blue-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2">
                <i class="fas fa-save"></i>
                ذخیره نقش
            </button>
            <a href="{{ route('roles.index') }}" 
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2">
                <i class="fas fa-times"></i>
                انصراف
            </a>
        </div>
    </form>
</div>
@endsection

@push('scripts')
<script>
function toggleGroup(group, checked) {
    const checkboxes = document.querySelectorAll('.permission-' + group);
    checkboxes.forEach(checkbox => {
        checkbox.checked = checked;
    });
}
</script>
@endpush

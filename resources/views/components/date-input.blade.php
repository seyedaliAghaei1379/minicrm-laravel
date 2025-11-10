@props(['name', 'value' => '', 'required' => false, 'label' => null])

@php
    $id = $attributes->get('id', $name);
    // تبدیل تاریخ میلادی به شمسی برای نمایش
    $jalaliValue = '';
    if ($value) {
        try {
            $jalaliValue = \App\Helpers\DateHelper::toJalali($value);
        } catch (\Exception $e) {
            $jalaliValue = '';
        }
    }
@endphp

<div>
    @if($label)
        <label for="{{ $id }}" class="block text-sm font-medium mb-2 text-gray-700 dark:text-gray-300">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif
    
    <div class="relative">
        <input 
            type="text" 
            name="{{ $name }}" 
            id="{{ $id }}"
            value="{{ old($name, $jalaliValue) }}"
            placeholder="انتخاب تاریخ..."
            {{ $attributes->merge(['class' => 'persian-datepicker w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:border-gray-600 dark:text-white transition-all']) }}
            @if($required) required @endif
            autocomplete="off"
            readonly
        >
        <div class="absolute left-3 top-1/2 transform -translate-y-1/2 pointer-events-none">
            <i class="fas fa-calendar-alt text-gray-400"></i>
        </div>
    </div>
    
    @error($name)
        <p class="text-red-500 text-xs mt-1 flex items-center gap-1">
            <i class="fas fa-exclamation-circle"></i>
            {{ $message }}
        </p>
    @enderror
</div>

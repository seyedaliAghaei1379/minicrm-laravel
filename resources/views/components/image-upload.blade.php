@props(['name' => 'image', 'currentImage' => null, 'label' => 'تصویر محصول', 'required' => false])

<div class="space-y-3">
    @if($label)
        <label class="block text-sm font-medium text-gray-700">
            {{ $label }}
            @if($required)
                <span class="text-red-500">*</span>
            @endif
        </label>
    @endif

    <!-- Preview Current Image -->
    @if($currentImage)
        <div class="relative inline-block">
            <img src="{{ $currentImage }}" alt="Current Image" class="w-32 h-32 object-cover rounded-lg border-2 border-gray-300">
            <div class="absolute top-0 right-0 bg-blue-500 text-white text-xs px-2 py-1 rounded-bl-lg">
                تصویر فعلی
            </div>
        </div>
    @endif

    <!-- Upload New Image -->
    <div class="flex items-center justify-center w-full">
        <label for="{{ $name }}" class="flex flex-col items-center justify-center w-full h-48 border-2 border-gray-300 border-dashed rounded-lg cursor-pointer bg-gray-50 hover:bg-gray-100 transition-all">
            <div class="flex flex-col items-center justify-center pt-5 pb-6">
                <svg class="w-12 h-12 text-gray-400 mb-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 16a4 4 0 01-.88-7.903A5 5 0 1115.9 6L16 6a5 5 0 011 9.9M15 13l-3-3m0 0l-3 3m3-3v12"/>
                </svg>
                <p class="mb-2 text-sm text-gray-500">
                    <span class="font-semibold">کلیک کنید</span> یا تصویر را بکشید و رها کنید
                </p>
                <p class="text-xs text-gray-500">PNG, JPG, GIF (حداکثر 2MB)</p>
            </div>
            <input
                id="{{ $name }}"
                name="{{ $name }}"
                type="file"
                class="hidden"
                accept="image/*"
                @if($required && !$currentImage) required @endif
                onchange="previewImage(event, '{{ $name }}')"
            />
        </label>
    </div>

    <!-- Image Preview -->
    <div id="{{ $name }}-preview" class="hidden">
        <div class="relative inline-block">
            <img id="{{ $name }}-preview-img" src="" alt="Preview" class="w-32 h-32 object-cover rounded-lg border-2 border-green-500">
            <div class="absolute top-0 right-0 bg-green-500 text-white text-xs px-2 py-1 rounded-bl-lg">
                تصویر جدید
            </div>
            <button type="button" onclick="removeImage('{{ $name }}')" class="absolute -top-2 -left-2 bg-red-500 text-white rounded-full w-6 h-6 flex items-center justify-center hover:bg-red-600 transition-all shadow-md">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>
        </div>
    </div>

    @error($name)
    <p class="text-red-500 text-xs flex items-center gap-1">
        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
        {{ $message }}
    </p>
    @enderror
</div>

@push('scripts')
    <script>
        function previewImage(event, inputName) {
            const file = event.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    const preview = document.getElementById(inputName + '-preview');
                    const previewImg = document.getElementById(inputName + '-preview-img');
                    previewImg.src = e.target.result;
                    preview.classList.remove('hidden');
                }
                reader.readAsDataURL(file);
            }
        }

        function removeImage(inputName) {
            const input = document.getElementById(inputName);
            const preview = document.getElementById(inputName + '-preview');
            input.value = '';
            preview.classList.add('hidden');
        }
    </script>
@endpush

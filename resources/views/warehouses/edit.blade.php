@extends('layouts.sidebar')

@section('title', 'ویرایش انبار - ' . $warehouse->name)
@section('page-title', 'ویرایش انبار')

@section('content')
    <div class="max-w-4xl mx-auto">
        <div class="bg-white rounded-xl shadow-lg overflow-hidden">
            <!-- Header -->
            <div class="bg-gradient-to-r from-yellow-500 to-yellow-600 px-6 py-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <div class="bg-white/20 p-2 rounded-lg">
                            <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"></path>
                            </svg>
                        </div>
                        <div>
                            <h1 class="text-xl font-bold text-white">ویرایش انبار</h1>
                            <p class="text-yellow-100 text-sm">اطلاعات انبار {{ $warehouse->name }} را ویرایش کنید</p>
                        </div>
                    </div>
                    <a href="{{ route('warehouses.show', $warehouse) }}"
                       class="bg-white/20 hover:bg-white/30 text-white px-4 py-2 rounded-lg transition-all flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </a>
                </div>
            </div>

            <!-- Form -->
            <form action="{{ route('warehouses.update', $warehouse) }}" method="POST" class="p-6 space-y-6">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- نام انبار -->
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            نام انبار *
                        </label>
                        <input type="text"
                               id="name"
                               name="name"
                               value="{{ old('name', $warehouse->name) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="نام انبار را وارد کنید"
                               required>
                        @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- کد انبار -->
                    <div>
                        <label for="code" class="block text-sm font-medium text-gray-700 mb-2">
                            کد انبار *
                        </label>
                        <input type="text"
                               id="code"
                               name="code"
                               value="{{ old('code', $warehouse->code) }}"
                               class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                               placeholder="کد یکتا برای انبار"
                               required>
                        @error('code')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- آدرس -->
                <div>
                    <label for="address" class="block text-sm font-medium text-gray-700 mb-2">
                        آدرس انبار
                    </label>
                    <textarea id="address"
                              name="address"
                              rows="3"
                              class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                              placeholder="آدرس کامل انبار">{{ old('address', $warehouse->address) }}</textarea>
                    @error('address')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <!-- مدیر انبار -->
                    <div>
                        <label for="manager_id" class="block text-sm font-medium text-gray-700 mb-2">
                            مدیر انبار
                        </label>
                        <select id="manager_id"
                                name="manager_id"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all">
                            <option value="">انتخاب مدیر</option>
                            @foreach(\App\Models\User::where('status', 'active')->get() as $user)
                                <option value="{{ $user->id }}" {{ old('manager_id', $warehouse->manager_id) == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} - {{ $user->email }}
                                </option>
                            @endforeach
                        </select>
                        @error('manager_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    <!-- وضعیت -->
                    <div>
                        <label for="status" class="block text-sm font-medium text-gray-700 mb-2">
                            وضعیت *
                        </label>
                        <select id="status"
                                name="status"
                                class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-transparent transition-all"
                                required>
                            <option value="">انتخاب وضعیت</option>
                            <option value="active" {{ old('status', $warehouse->status) == 'active' ? 'selected' : '' }}>فعال</option>
                            <option value="inactive" {{ old('status', $warehouse->status) == 'inactive' ? 'selected' : '' }}>غیرفعال</option>
                        </select>
                        @error('status')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                        @enderror
                    </div>
                </div>

                <!-- Action Buttons -->
                <div class="flex gap-4 pt-6 border-t border-gray-200">
                    <a href="{{ route('warehouses.show', $warehouse) }}"
                       class="flex-1 bg-gray-200 hover:bg-gray-300 text-gray-700 font-medium py-3 px-6 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                        </svg>
                        انصراف
                    </a>
                    <button type="submit"
                            class="flex-1 bg-yellow-500 hover:bg-yellow-600 text-white font-medium py-3 px-6 rounded-lg transition-all flex items-center justify-center gap-2 shadow-lg hover:shadow-xl">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"></path>
                        </svg>
                        بروزرسانی انبار
                    </button>
                </div>
            </form>
        </div>

        <!-- Warehouse Info -->
        <div class="mt-6 grid grid-cols-1 md:grid-cols-2 gap-6">
            <!-- Quick Stats -->
            <div class="bg-white rounded-xl shadow-lg p-6">
                <h3 class="font-semibold text-gray-800 mb-4">آمار سریع</h3>
                <div class="space-y-3">
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">تعداد محصولات:</span>
                        <span class="font-medium text-gray-800">{{ $warehouse->current_inventory_count }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">کل واحدها:</span>
                        <span class="font-medium text-gray-800">{{ number_format($warehouse->getTotalUnits()) }}</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">ارزش موجودی:</span>
                        <span class="font-medium text-gray-800">{{ number_format($warehouse->getTotalInventoryValue()) }} تومان</span>
                    </div>
                    <div class="flex justify-between items-center">
                        <span class="text-sm text-gray-600">تاریخ ایجاد:</span>
                        <span class="font-medium text-gray-800">{{ $warehouse->created_at->format('Y/m/d') }}</span>
                    </div>
                </div>
            </div>

            <!-- Danger Zone -->
            <div class="bg-white rounded-xl shadow-lg p-6 border border-red-200">
                <h3 class="font-semibold text-red-800 mb-4">منطقه خطر</h3>
                <p class="text-sm text-red-600 mb-4">
                    حذف انبار عملیات غیرقابل بازگشتی است. لطفاً با دقت اقدام کنید.
                </p>
                <form action="{{ route('warehouses.destroy', $warehouse) }}" method="POST"
                      onsubmit="return confirm('آیا از حذف این انبار اطمینان دارید؟ این عمل غیرقابل بازگشت است.')">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="w-full bg-red-500 hover:bg-red-600 text-white font-medium py-2.5 px-4 rounded-lg transition-all flex items-center justify-center gap-2">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"></path>
                        </svg>
                        حذف انبار
                    </button>
                </form>
            </div>
        </div>
    </div>
@endsection

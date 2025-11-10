@extends('layouts.sidebar')
@section('title', 'ویرایش تامین‌کننده: ' . $supplier->name)
@section('page-title', 'ویرایش تامین‌کننده: ' . $supplier->name)
@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <!-- هدر و دکمه بازگشت -->
        <div class="flex justify-between items-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-gray-200">
                ویرایش تامین‌کننده: {{ $supplier->name }}
            </h2>
            <a href="{{ route('suppliers.index') }}"
               class="bg-gray-500 hover:bg-gray-600 text-white px-6 py-2.5 rounded-lg transition-all flex items-center gap-2 shadow-md hover:shadow-lg">
                بازگشت
            </a>
        </div>

        <!-- کارت اصلی -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg overflow-hidden">
            <div class="p-6 md:p-8 space-y-6">
                <!-- اطلاعات تامین‌کننده -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-6 rounded-xl shadow-md">
                    <div class="flex justify-between items-start">
                        <div>
                            <h3 class="text-xl font-bold text-blue-800 dark:text-blue-300">{{ $supplier->name }}</h3>
                            @if($supplier->company_name)
                                <p class="text-blue-600 dark:text-blue-400 mt-1">{{ $supplier->company_name }}</p>
                            @endif
                            <p class="text-sm text-blue-600 dark:text-blue-400 mt-2">
                                {{ $supplier->products_count }} محصول
                            </p>
                        </div>
                        <span class="bg-{{ $supplier->status_color }}-100 text-{{ $supplier->status_color }}-800 px-3 py-1.5 rounded-full text-sm font-medium shadow-sm dark:bg-{{ $supplier->status_color }}-900 dark:text-{{ $supplier->status_color }}-300">
                        {{ $supplier->status_text }}
                    </span>
                    </div>
                </div>

                <!-- فرم ویرایش -->
                <form action="{{ route('suppliers.update', $supplier->id) }}" method="POST">
                    @csrf
                    @method('PUT')

                    <!-- اطلاعات اصلی -->
                    <div class="bg-gradient-to-br from-blue-50 to-blue-100 dark:from-blue-900/20 dark:to-blue-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-blue-800 dark:text-blue-300 mb-5 pb-3 border-b border-blue-200 dark:border-blue-700 flex items-center gap-2">
                            اطلاعات اصلی
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    نام تامین‌کننده <span class="text-red-500">*</span>
                                </label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('name') border-red-500 @enderror"
                                       id="name" name="name" value="{{ old('name', $supplier->name) }}" required>
                                @error('name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="company_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    نام شرکت
                                </label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('company_name') border-red-500 @enderror"
                                       id="company_name" name="company_name" value="{{ old('company_name', $supplier->company_name) }}">
                                @error('company_name')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات تماس -->
                    <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 dark:from-indigo-900/20 dark:to-indigo-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-indigo-800 dark:text-indigo-300 mb-5 pb-3 border-b border-indigo-200 dark:border-indigo-700 flex items-center gap-2">
                            اطلاعات تماس
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    ایمیل
                                </label>
                                <input type="email"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('email') border-red-500 @enderror"
                                       id="email" name="email" value="{{ old('email', $supplier->email) }}">
                                @error('email')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="phone" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    تلفن
                                </label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('phone') border-red-500 @enderror"
                                       id="phone" name="phone" value="{{ old('phone', $supplier->phone) }}">
                                @error('phone')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="contact_person" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    شخص رابط
                                </label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('contact_person') border-red-500 @enderror"
                                       id="contact_person" name="contact_person" value="{{ old('contact_person', $supplier->contact_person) }}">
                                @error('contact_person')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="website" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">
                                    وبسایت
                                </label>
                                <input type="url"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('website') border-red-500 @enderror"
                                       id="website" name="website" value="{{ old('website', $supplier->website) }}">
                                @error('website')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- آدرس -->
                    <div class="bg-gradient-to-br from-purple-50 to-purple-100 dark:from-purple-900/20 dark:to-purple-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-purple-800 dark:text-purple-300 mb-5 pb-3 border-b border-purple-200 dark:border-purple-700 flex items-center gap-2">
                            آدرس
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div class="md:col-span-2">
                                <label for="address" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">آدرس کامل</label>
                                <textarea name="address"
                                          class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('address') border-red-500 @enderror"
                                          rows="3"
                                          placeholder="آدرس کامل...">{{ old('address', $supplier->address) }}</textarea>
                                @error('address')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="city" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">شهر</label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('city') border-red-500 @enderror"
                                       id="city" name="city" value="{{ old('city', $supplier->city) }}">
                                @error('city')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="country" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">کشور</label>
                                <select name="country"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('country') border-red-500 @enderror">
                                    <option value="">انتخاب کشور</option>
                                    @foreach($countries as $country)
                                        <option value="{{ $country }}" {{ old('country', $supplier->country) == $country ? 'selected' : '' }}>
                                            {{ $country }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('country')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="postal_code" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">کد پستی</label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('postal_code') border-red-500 @enderror"
                                       id="postal_code" name="postal_code" value="{{ old('postal_code', $supplier->postal_code) }}">
                                @error('postal_code')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- اطلاعات مالی -->
                    <div class="bg-gradient-to-br from-green-50 to-green-100 dark:from-green-900/20 dark:to-green-800/20 p-6 rounded-xl shadow-md">
                        <h3 class="text-lg font-semibold text-green-800 dark:text-green-300 mb-5 pb-3 border-b border-green-200 dark:border-green-700 flex items-center gap-2">
                            اطلاعات مالی
                        </h3>
                        <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
                            <div>
                                <label for="tax_number" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">شماره مالیاتی</label>
                                <input type="text"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('tax_number') border-red-500 @enderror"
                                       id="tax_number" name="tax_number" value="{{ old('tax_number', $supplier->tax_number) }}">
                                @error('tax_number')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="payment_terms" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">شرایط پرداخت</label>
                                <select name="payment_terms"
                                        class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('payment_terms') border-red-500 @enderror">
                                    <option value="">انتخاب شرایط پرداخت</option>
                                    @foreach($paymentTerms as $term)
                                        <option value="{{ $term }}" {{ old('payment_terms', $supplier->payment_terms) == $term ? 'selected' : '' }}>
                                            {{ $term }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('payment_terms')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label for="balance" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">مانده حساب (تومان)</label>
                                <input type="number" step="0.01"
                                       class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('balance') border-red-500 @enderror"
                                       id="balance" name="balance" value="{{ old('balance', $supplier->balance) }}">
                                @error('balance')
                                <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <!-- توضیحات و وضعیت -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label for="notes" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">توضیحات</label>
                            <textarea name="notes"
                                      class="w-full px-4 py-2.5 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 dark:bg-gray-700 dark:border-gray-600 dark:text-white @error('notes') border-red-500 @enderror"
                                      rows="4"
                                      placeholder="توضیحات مربوط به تامین‌کننده...">{{ old('notes', $supplier->notes) }}</textarea>
                            @error('notes')
                            <p class="text-red-500 text-xs mt-1">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex items-center justify-center md:justify-start">
                            <div class="flex items-center">
                                <input type="checkbox"
                                       id="is_active"
                                       name="is_active"
                                       value="1"
                                       {{ old('is_active', $supplier->is_active) ? 'checked' : '' }}
                                       class="w-5 h-5 text-blue-600 bg-gray-100 border-gray-300 rounded focus:ring-blue-500 dark:focus:ring-blue-600 dark:ring-offset-gray-800 focus:ring-2 dark:bg-gray-700 dark:border-gray-600">
                                <label for="is_active" class="mr-3 text-sm font-medium text-gray-900 dark:text-gray-300">
                                    تامین‌کننده فعال است
                                </label>
                            </div>
                        </div>
                    </div>

                    <!-- دکمه‌های اقدام -->
                    <div class="flex justify-end gap-3 pt-6 border-t border-gray-200 dark:border-gray-700">
                        <a href="{{ route('suppliers.index') }}"
                           class="bg-gray-500 hover:bg-gray-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg">
                            انصراف
                        </a>
                        <button type="submit"
                                class="bg-blue-500 hover:bg-blue-600 text-white font-bold py-2.5 px-6 rounded-lg transition-all shadow-md hover:shadow-lg flex items-center gap-2">
                            بروزرسانی تامین‌کننده
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection

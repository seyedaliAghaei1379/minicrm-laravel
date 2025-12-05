@extends('layouts.sidebar')
@section('title', 'قیمت‌گذاری هوشمند')
@section('page-title', 'قیمت‌گذاری هوشمند')

@section('head')
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
@endsection

@section('content')
    <div x-data="smartPricing()" x-init="init()" x-cloak>
        <!-- هدر اصلی -->
        <div class="glass-card p-6 mb-8 animate-fade-in-up">
            <div class="flex flex-col lg:flex-row justify-between items-start lg:items-center gap-6">
                <div class="flex items-center gap-4">
                    <div class="w-16 h-16 rounded-2xl bg-gradient-to-bl from-blue-500 to-purple-600 flex items-center justify-center">
                        <i class="fas fa-brain text-white text-2xl"></i>
                    </div>
                    <div>
                        <h1 class="text-2xl lg:text-3xl font-bold text-gray-800">قیمت‌گذاری هوشمند</h1>
                        <p class="text-gray-600 mt-2 text-sm lg:text-base">محاسبه قیمت بهینه بر اساس هزینه‌های واقعی و آمار فروش</p>
                    </div>
                </div>
                <div class="bg-blue-50 border border-blue-200 rounded-xl p-4 flex items-center gap-3 mt-4 lg:mt-0">
                    <i class="fas fa-info-circle text-blue-500 text-lg"></i>
                    <div>
                        <div class="font-semibold text-blue-800">پشتیبانی از تمامی محصولات</div>
                        <div class="text-sm text-blue-600">محصولات تولیدی و خریداری شده</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- مراحل پیشرفت -->
        <div class="glass-card p-6 mb-8">
            <div class="progress-container">
                <div class="w-full h-2 bg-gray-200 rounded-full overflow-hidden">
                    <div class="h-full bg-gradient-to-r from-blue-500 to-purple-600 transition-all duration-500"
                         :style="`width: ${((currentStep - 1) / (steps.length - 1)) * 100}%`"></div>
                </div>

                <div class="flex justify-between mt-4">
                    <template x-for="(step, index) in steps" :key="index">
                        <div class="flex flex-col items-center">
                            <div class="w-10 h-10 rounded-full flex items-center justify-center mb-2 transition-all duration-300"
                                 :class="{
                                    'bg-gradient-to-br from-blue-500 to-purple-600 text-white shadow-lg': currentStep === index + 1,
                                    'bg-gradient-to-br from-green-500 to-emerald-600 text-white shadow-lg': currentStep > index + 1,
                                    'bg-gray-100 text-gray-400 border border-gray-300': currentStep < index + 1
                                 }">
                                <i x-show="currentStep > index + 1" class="fas fa-check text-sm"></i>
                                <span x-show="currentStep <= index + 1" x-text="index + 1" class="font-bold"></span>
                            </div>
                            <span class="text-xs font-medium"
                                  :class="{
                                    'text-gray-900': currentStep >= index + 1,
                                    'text-gray-400': currentStep < index + 1
                                  }"
                                  x-text="step"></span>
                        </div>
                    </template>
                </div>
            </div>
        </div>

        <!-- محتوای مراحل -->
        <div class="bg-white rounded-2xl shadow-lg border border-gray-200 overflow-hidden">
            <!-- مرحله 1: انتخاب محصول -->
            <div x-show="currentStep === 1" class="p-6 animate-fade-in-up">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-blue-100 flex items-center justify-center">
                        <i class="fas fa-box text-blue-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">انتخاب محصول</h3>
                        <p class="text-gray-600 text-sm mt-1">نوع محصول و اطلاعات اولیه را مشخص کنید</p>
                    </div>
                </div>

                <!-- انتخاب نوع محصول -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">نوع محصول</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <!-- محصول تولیدی -->
                        <div @click="productType = 'produced'; selectedProduct = null"
                             class="bg-white rounded-xl border-2 p-6 cursor-pointer transition-all duration-300 hover:shadow-lg"
                             :class="{'border-blue-500 bg-blue-50': productType === 'produced', 'border-gray-200': productType !== 'produced'}">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-blue-100 to-blue-200 flex items-center justify-center mb-4">
                                    <i class="fas fa-industry text-blue-600 text-3xl"></i>
                                </div>
                                <h5 class="font-bold text-gray-800 text-lg mb-2">محصول تولیدی</h5>
                                <p class="text-gray-600 text-sm mb-4">محصولاتی که در کارگاه/کارخانه تولید می‌شوند</p>
                                <div class="flex flex-col gap-2 text-xs text-gray-500">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-check text-green-500"></i>
                                        <span>محاسبه هزینه‌های تولید</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-check text-green-500"></i>
                                        <span>شامل هزینه مواد اولیه</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- محصول خریداری شده -->
                        <div @click="productType = 'purchased'; selectedProduct = null"
                             class="bg-white rounded-xl border-2 p-6 cursor-pointer transition-all duration-300 hover:shadow-lg"
                             :class="{'border-green-500 bg-green-50': productType === 'purchased', 'border-gray-200': productType !== 'purchased'}">
                            <div class="flex flex-col items-center text-center">
                                <div class="w-20 h-20 rounded-full bg-gradient-to-br from-green-100 to-green-200 flex items-center justify-center mb-4">
                                    <i class="fas fa-shopping-cart text-green-600 text-3xl"></i>
                                </div>
                                <h5 class="font-bold text-gray-800 text-lg mb-2">محصول خریداری شده</h5>
                                <p class="text-gray-600 text-sm mb-4">محصولاتی که از تأمین‌کنندگان خریداری می‌شوند</p>
                                <div class="flex flex-col gap-2 text-xs text-gray-500">
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-check text-green-500"></i>
                                        <span>محاسبه هزینه خرید و حمل</span>
                                    </div>
                                    <div class="flex items-center gap-2">
                                        <i class="fas fa-check text-green-500"></i>
                                        <span>شامل هزینه‌های گمرکی</span>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- روش انتخاب محصول -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">روش انتخاب محصول</h4>

                    <div class="flex flex-wrap gap-3 mb-6">
                        <button @click="productSelectionMethod = 'existing'"
                                class="px-5 py-3 rounded-lg border-2 flex items-center gap-2 transition-all duration-300"
                                :class="{'bg-gradient-to-r from-blue-500 to-purple-600 text-white border-blue-500': productSelectionMethod === 'existing', 'border-gray-300 text-gray-700 hover:border-blue-300': productSelectionMethod !== 'existing'}">
                            <i class="fas fa-database"></i>
                            <span>انتخاب از لیست موجود</span>
                        </button>

                        <button @click="productSelectionMethod = 'manual'"
                                class="px-5 py-3 rounded-lg border-2 flex items-center gap-2 transition-all duration-300"
                                :class="{'bg-gradient-to-r from-blue-500 to-purple-600 text-white border-blue-500': productSelectionMethod === 'manual', 'border-gray-300 text-gray-700 hover:border-blue-300': productSelectionMethod !== 'manual'}">
                            <i class="fas fa-edit"></i>
                            <span>وارد کردن دستی</span>
                        </button>
                    </div>

                    <!-- جستجوی محصولات موجود -->
                    <div x-show="productSelectionMethod === 'existing'" class="mb-6">
                        <div class="mb-4">
                            <label class="block text-sm font-medium text-gray-700 mb-2">جستجوی محصول</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="searchQuery"
                                       @input.debounce.300ms="searchProducts()"
                                       placeholder="نام محصول، کد یا بارکد را جستجو کنید..."
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <i x-show="loadingProducts" class="fas fa-spinner fa-spin text-blue-500"></i>
                                    <i x-show="!loadingProducts" class="fas fa-search text-gray-400"></i>
                                </div>
                            </div>
                        </div>

                        <!-- نتایج جستجو -->
                        <div x-show="searchResults.length > 0" class="border border-gray-200 rounded-lg max-h-64 overflow-y-auto">
                            <template x-for="product in searchResults" :key="product.id">
                                <div @click="selectProduct(product)"
                                     class="p-4 border-b border-gray-100 hover:bg-blue-50 cursor-pointer transition-colors duration-200">
                                    <div class="flex items-center justify-between">
                                        <div class="flex items-center gap-3">
                                            <div class="w-10 h-10 rounded-lg bg-gray-100 flex items-center justify-center">
                                                <i class="fas fa-box text-gray-600"></i>
                                            </div>
                                            <div>
                                                <div class="font-semibold text-gray-800" x-text="product.name"></div>
                                                <div class="flex items-center gap-3 text-xs text-gray-500 mt-1">
                                                    <span class="flex items-center gap-1">
                                                        <i class="fas fa-barcode"></i>
                                                        <span x-text="product.barcode || 'ندارد'"></span>
                                                    </span>
                                                    <span class="flex items-center gap-1">
                                                        <i class="fas fa-cube"></i>
                                                        <span x-text="product.unit || 'عدد'"></span>
                                                    </span>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="text-left">
                                            <div class="text-xs text-gray-500 mb-1">موجودی</div>
                                            <div class="font-bold"
                                                 :class="product.total_stock > 0 ? 'text-green-600' : 'text-red-600'"
                                                 x-text="formatNumber(product.total_stock)">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </template>
                        </div>

                        <div x-show="searchQuery && searchResults.length === 0 && !loadingProducts"
                             class="text-center py-8 text-gray-500">
                            <i class="fas fa-search fa-2x mb-3 opacity-50"></i>
                            <p>محصولی با این مشخصات یافت نشد</p>
                        </div>
                    </div>

                    <!-- فرم ورود دستی -->
                    <div x-show="productSelectionMethod === 'manual'" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-red-500">*</span>
                                    نام محصول
                                </label>
                                <div class="relative">
                                    <input type="text"
                                           x-model="manualProduct.name"
                                           placeholder="مثال: گوشی موبایل سامسونگ"
                                           class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300">
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                        <i class="fas fa-tag text-gray-400"></i>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">واحد شمارش</label>
                                <div class="relative">
                                    <select x-model="manualProduct.unit"
                                            class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 appearance-none">
                                        <option value="عدد">عدد</option>
                                        <option value="کیلوگرم">کیلوگرم</option>
                                        <option value="متر">متر</option>
                                        <option value="بسته">بسته</option>
                                        <option value="کارتن">کارتن</option>
                                        <option value="لیتر">لیتر</option>
                                        <option value="گرم">گرم</option>
                                    </select>
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                        <i class="fas fa-balance-scale text-gray-400"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-red-500">*</span>
                                    <span  x-text="productType === 'produced' ? 'قیمت مواد اولیه' : 'قیمت خرید'"></span>
                                </label>
                                <div class="relative">
                                    <input type="text"
                                           x-model="manualProduct.base_price"
                                           @input="formatPriceInput($event, 'manualProduct.base_price')"
                                           placeholder="مثال: 5,000,000"
                                           class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                        <span class="text-gray-500">تومان</span>
                                    </div>
                                </div>
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-gray-700 mb-2">
                                    <span class="text-red-500">*</span>
                                    تعداد
                                </label>
                                <div class="relative">
                                    <input type="number"
                                           x-model="manualProduct.quantity"
                                           min="1"
                                           placeholder="مثال: 100"
                                           class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                    <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                        <span class="text-gray-500" x-text="manualProduct.unit"></span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">توضیحات (اختیاری)</label>
                            <textarea x-model="manualProduct.description"
                                      placeholder="توضیحات اضافی درباره محصول..."
                                      rows="3"
                                      class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 resize-none"></textarea>
                        </div>
                    </div>
                </div>

                <!-- خلاصه محصول انتخاب شده -->
                <div x-show="selectedProduct || (productSelectionMethod === 'manual' && manualProduct.name)"
                     class="mb-8 p-5 bg-gradient-to-l from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white border border-blue-200 flex items-center justify-center">
                                <i class="fas text-xl"
                                   :class="productType === 'produced' ? 'fa-industry text-blue-500' : 'fa-shopping-cart text-green-500'"></i>
                            </div>
                            <div>
                                <div class="flex items-center gap-3 mb-2">
                                    <h4 class="font-bold text-gray-800 text-lg"
                                        x-text="selectedProduct ? selectedProduct.name : manualProduct.name"></h4>
                                    <span class="px-3 py-1 rounded-full text-xs font-medium"
                                          :class="productType === 'produced' ? 'bg-blue-100 text-blue-800' : 'bg-green-100 text-green-800'">
                                        <span x-text="productType === 'produced' ? 'تولیدی' : 'خریداری شده'"></span>
                                    </span>
                                </div>
                                <div class="flex items-center gap-4 text-sm text-gray-600">
                                    <span class="flex items-center gap-2">
                                        <i class="fas fa-cube"></i>
                                        <span x-text="selectedProduct ? (selectedProduct.unit || 'عدد') : manualProduct.unit"></span>
                                    </span>
                                    <span x-show="selectedProduct" class="flex items-center gap-2">
                                        <i class="fas fa-box"></i>
                                        <span x-text="formatNumber(selectedProduct.total_stock)"></span> موجودی
                                    </span>
                                    <span x-show="!selectedProduct && manualProduct.quantity" class="flex items-center gap-2">
                                        <i class="fas fa-hashtag"></i>
                                        <span x-text="formatNumber(manualProduct.quantity)"></span>
                                        <span x-text="manualProduct.unit"></span>
                                    </span>
                                </div>
                            </div>
                        </div>
                        <button @click="clearProductSelection()"
                                class="text-red-500 hover:text-red-700 hover:bg-red-50 p-2 rounded-lg transition-colors duration-300">
                            <i class="fas fa-times text-xl"></i>
                        </button>
                    </div>
                </div>

                <!-- دکمه ادامه -->
                <div class="flex justify-end pt-6 border-t border-gray-200">
                    <button @click="nextStep(2)"
                            :disabled="!isProductSelected()"
                            class="px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg font-medium flex items-center gap-2 hover:shadow-lg transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        <span>مرحله بعد</span>
                        <i class="fas fa-arrow-left"></i>
                    </button>
                </div>
            </div>

            <!-- مرحله 2: آمار و اطلاعات -->
            <div x-show="currentStep === 2" class="p-6 animate-fade-in-up">
                <div class="flex items-center justify-between mb-8">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-green-100 flex items-center justify-center">
                            <i class="fas fa-chart-line text-green-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">آمار و اطلاعات</h3>
                            <p class="text-gray-600 text-sm mt-1">اطلاعات تکمیلی محصول را وارد کنید</p>
                        </div>
                    </div>
                    <div x-show="loadingStats" class="w-6 h-6 border-2 border-blue-500 border-t-transparent rounded-full animate-spin"></div>
                </div>

                <!-- آمار فروش -->
                <div class="mb-8">
                    <div class="flex items-center justify-between mb-6">
                        <h4 class="text-lg font-semibold text-gray-800">آمار فروش ۳۰ روز گذشته</h4>
                        <label class="flex items-center gap-3 cursor-pointer">
                            <div class="relative">
                                <input type="checkbox"
                                       x-model="useSalesStats"
                                       class="sr-only">
                                <div class="w-12 h-6 bg-gray-200 rounded-full transition-colors duration-300"
                                     :class="{'bg-green-500': useSalesStats}"></div>
                                <div class="absolute left-1 top-1 bg-white w-4 h-4 rounded-full transition-transform duration-300"
                                     :class="{'transform translate-x-6': useSalesStats}"></div>
                            </div>
                            <span class="text-sm font-medium text-gray-700"
                                  x-text="useSalesStats ? 'فعال' : 'غیرفعال'"></span>
                        </label>
                    </div>

                    <div x-show="useSalesStats" class="space-y-6">
                        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                            <!-- میانگین فروش روزانه -->
                            <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm text-gray-600 mb-1">میانگین فروش روزانه</div>
                                        <input type="number"
                                               x-model="salesStats.daily_avg"
                                               min="0"
                                               step="0.01"
                                               placeholder="0"
                                               class="text-xl font-bold text-gray-800 w-full border-0 focus:outline-none focus:ring-0 p-0 bg-transparent">
                                    </div>
                                    <div class="w-10 h-10 rounded-full bg-blue-100 flex items-center justify-center">
                                        <i class="fas fa-chart-line text-blue-500"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- میانگین قیمت فروش -->
                            <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm text-gray-600 mb-1">میانگین قیمت فروش</div>
                                        <input type="text"
                                               x-model="salesStats.avg_price"
                                               @input="formatPriceInput($event, 'salesStats.avg_price')"
                                               placeholder="0"
                                               class="text-xl font-bold text-gray-800 w-full border-0 focus:outline-none focus:ring-0 p-0 bg-transparent text-left">
                                    </div>
                                    <div class="w-10 h-10 rounded-full bg-green-100 flex items-center justify-center">
                                        <i class="fas fa-tag text-green-500"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- موجودی فعلی -->
                            <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm text-gray-600 mb-1">موجودی فعلی</div>
                                        <input type="number"
                                               x-model="salesStats.current_stock"
                                               min="0"
                                               step="1"
                                               placeholder="0"
                                               class="text-xl font-bold text-gray-800 w-full border-0 focus:outline-none focus:ring-0 p-0 bg-transparent">
                                    </div>
                                    <div class="w-10 h-10 rounded-full bg-purple-100 flex items-center justify-center">
                                        <i class="fas fa-boxes text-purple-500"></i>
                                    </div>
                                </div>
                            </div>

                            <!-- روز کافی موجودی -->
                            <div class="bg-white rounded-xl border border-gray-200 p-4 shadow-sm hover:shadow-md transition-shadow duration-300">
                                <div class="flex items-center justify-between">
                                    <div>
                                        <div class="text-sm text-gray-600 mb-1">روز کافی موجودی</div>
                                        <div class="text-xl font-bold"
                                             :class="calculateDaysStock() > 30 ? 'text-green-600' :
                                                    calculateDaysStock() > 15 ? 'text-yellow-600' :
                                                    calculateDaysStock() > 7 ? 'text-orange-600' : 'text-red-600'">
                                            <span x-text="calculateDaysStock()"></span> روز
                                        </div>
                                    </div>
                                    <div class="w-10 h-10 rounded-full flex items-center justify-center"
                                         :class="calculateDaysStock() > 30 ? 'bg-green-100' :
                                                calculateDaysStock() > 15 ? 'bg-yellow-100' :
                                                calculateDaysStock() > 7 ? 'bg-orange-100' : 'bg-red-100'">
                                        <i class="fas fa-clock"
                                           :class="calculateDaysStock() > 30 ? 'text-green-600' :
                                                  calculateDaysStock() > 15 ? 'text-yellow-600' :
                                                  calculateDaysStock() > 7 ? 'text-orange-600' : 'text-red-600'"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- هزینه‌های پایه -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">هزینه‌های پایه</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span>
                                <span x-text="productType === 'produced' ? 'قیمت مواد اولیه' : 'قیمت خرید هر واحد'"></span>
                            </label>
                            <div class="relative">
                                <input type="text"
                                       x-model="baseCosts.material_cost"
                                       @input="formatPriceInput($event, 'baseCosts.material_cost')"
                                       placeholder="مثال: 2,500,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">
                                <span class="text-red-500">*</span>
                                تعداد محصول
                            </label>
                            <div class="relative">
                                <input type="number"
                                       x-model="baseCosts.quantity"
                                       min="1"
                                       placeholder="مثال: 100"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500"
                                          x-text="selectedProduct ? (selectedProduct.unit || 'عدد') : manualProduct.unit"></span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های ناوبری -->
                <div class="flex justify-between pt-6 border-t border-gray-200">
                    <button @click="prevStep(1)"
                            class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-medium flex items-center gap-2 hover:border-blue-300 hover:text-blue-600 transition-all duration-300">
                        <i class="fas fa-arrow-right"></i>
                        <span>مرحله قبل</span>
                    </button>
                    <button @click="nextStep(3)"
                            class="px-6 py-3 bg-gradient-to-r from-blue-500 to-purple-600 text-white rounded-lg font-medium flex items-center gap-2 hover:shadow-lg transition-all duration-300">
                        <span>مرحله بعد</span>
                        <i class="fas fa-arrow-left"></i>
                    </button>
                </div>
            </div>

            <!-- مرحله 3: هزینه‌های اضافی -->
            <div x-show="currentStep === 3" class="p-6 animate-fade-in-up">
                <div class="flex items-center gap-4 mb-8">
                    <div class="w-12 h-12 rounded-xl bg-yellow-100 flex items-center justify-center">
                        <i class="fas fa-calculator text-yellow-600 text-xl"></i>
                    </div>
                    <div>
                        <h3 class="text-xl font-bold text-gray-800">هزینه‌های اضافی</h3>
                        <p class="text-gray-600 text-sm mt-1" x-text="productType === 'produced' ?
                            'هزینه‌های تولید و عملیاتی را وارد کنید' :
                            'هزینه‌های خرید، حمل و سایر هزینه‌ها را وارد کنید'"></p>
                    </div>
                </div>

                <!-- هزینه‌های متغیر -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">هزینه‌های متغیر (هر واحد)</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- بسته‌بندی -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">بسته‌بندی</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="variableCosts.packaging"
                                       @input="formatPriceInput($event, 'variableCosts.packaging')"
                                       placeholder="مثال: 5,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- حمل و نقل -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">حمل و نقل</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="variableCosts.transport"
                                       @input="formatPriceInput($event, 'variableCosts.transport')"
                                       placeholder="مثال: 10,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- کارمزد فروش -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">کارمزد فروش</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="variableCosts.commission"
                                       @input="formatPriceInput($event, 'variableCosts.commission')"
                                       placeholder="مثال: 2,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- سایر هزینه‌ها -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">سایر هزینه‌ها</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="variableCosts.other"
                                       @input="formatPriceInput($event, 'variableCosts.other')"
                                       placeholder="مثال: 1,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- هزینه‌های ثابت (تولیدی) -->
                <div x-show="productType === 'produced'" class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">هزینه‌های ثابت تولید</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- هزینه کارگر -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">هزینه کارگر (ماهانه)</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="fixedCosts.labor_monthly"
                                       @input="formatPriceInput($event, 'fixedCosts.labor_monthly')"
                                       placeholder="مثال: 10,000,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- تعداد کارگر -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">تعداد کارگر</label>
                            <input type="number"
                                   x-model="fixedCosts.worker_count"
                                   min="0"
                                   placeholder="مثال: 2"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300">
                        </div>

                        <!-- مدت تولید -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">مدت تولید (روز)</label>
                            <input type="number"
                                   x-model="fixedCosts.production_days"
                                   min="1"
                                   placeholder="مثال: 10"
                                   class="w-full px-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300">
                        </div>

                        <!-- استهلاک -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">استهلاک تجهیزات</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="fixedCosts.depreciation"
                                       @input="formatPriceInput($event, 'fixedCosts.depreciation')"
                                       placeholder="مثال: 1,000,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- هزینه‌های خرید -->
                <div x-show="productType === 'purchased'" class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">هزینه‌های خرید</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- هزینه گمرکی -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">هزینه گمرکی</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="purchaseCosts.customs"
                                       @input="formatPriceInput($event, 'purchaseCosts.customs')"
                                       placeholder="مثال: 500,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- هزینه بیمه -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">هزینه بیمه</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="purchaseCosts.insurance"
                                       @input="formatPriceInput($event, 'purchaseCosts.insurance')"
                                       placeholder="مثال: 200,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- کارمزد بانکی -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">کارمزد بانکی</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="purchaseCosts.bank_fee"
                                       @input="formatPriceInput($event, 'purchaseCosts.bank_fee')"
                                       placeholder="مثال: 100,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>

                        <!-- هزینه‌های اداری -->
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">هزینه‌های اداری</label>
                            <div class="relative">
                                <input type="text"
                                       x-model="purchaseCosts.admin"
                                       @input="formatPriceInput($event, 'purchaseCosts.admin')"
                                       placeholder="مثال: 300,000"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">تومان</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- بازاریابی و سود -->
                <div class="mb-8">
                    <h4 class="text-lg font-semibold text-gray-800 mb-4">بازاریابی و سود</h4>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">درصد بازاریابی</label>
                            <div class="relative">
                                <input type="number"
                                       x-model="marketing.marketing_percent"
                                       min="0"
                                       max="100"
                                       step="0.1"
                                       placeholder="مثال: 5"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">%</span>
                                </div>
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 mb-2">درصد سود مورد انتظار</label>
                            <div class="relative">
                                <input type="number"
                                       x-model="marketing.profit_percent"
                                       min="0"
                                       max="100"
                                       step="0.1"
                                       placeholder="مثال: 20"
                                       class="w-full pr-12 pl-4 py-3 border border-gray-300 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-blue-500 transition-all duration-300 text-left">
                                <div class="absolute left-3 top-1/2 transform -translate-y-1/2">
                                    <span class="text-gray-500">%</span>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- پیش‌نمایش هزینه‌ها -->
                <div class="mb-8 p-5 bg-gradient-to-l from-blue-50 to-indigo-50 rounded-xl border border-blue-200">
                    <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                        <i class="fas fa-eye text-blue-500"></i>
                        پیش‌نمایش هزینه‌ها
                    </h4>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4 mb-4">
                        <div class="bg-white rounded-xl border border-gray-200 p-4">
                            <div class="text-sm text-gray-600 mb-2">
                                <span x-text="productType === 'produced' ? 'هزینه کل مواد اولیه' : 'هزینه کل خرید'"></span>
                            </div>
                            <div class="text-xl font-bold text-blue-600" x-text="formatCurrency(calculateMaterialCost())"></div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-200 p-4">
                            <div class="text-sm text-gray-600 mb-2">هزینه متغیر کل</div>
                            <div class="text-xl font-bold text-purple-600" x-text="formatCurrency(calculateVariableCost())"></div>
                        </div>
                        <div class="bg-white rounded-xl border border-gray-200 p-4">
                            <div class="text-sm text-gray-600 mb-2">هزینه ثابت کل</div>
                            <div class="text-xl font-bold text-green-600" x-text="formatCurrency(calculateFixedCost())"></div>
                        </div>
                    </div>
                    <div class="pt-4 border-t border-blue-200">
                        <div class="flex justify-between items-center">
                            <div class="text-lg font-bold text-gray-800">جمع کل هزینه</div>
                            <div class="text-2xl font-bold text-emerald-600" x-text="formatCurrency(calculateTotalCost())"></div>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های ناوبری -->
                <div class="flex justify-between pt-6 border-t border-gray-200">
                    <button @click="prevStep(2)"
                            class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-medium flex items-center gap-2 hover:border-blue-300 hover:text-blue-600 transition-all duration-300">
                        <i class="fas fa-arrow-right"></i>
                        <span>مرحله قبل</span>
                    </button>
                    <button @click="calculatePrices()"
                            :disabled="loadingCalculation"
                            class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg font-medium flex items-center gap-2 hover:shadow-lg transition-all duration-300 disabled:opacity-50 disabled:cursor-not-allowed">
                        <i x-show="loadingCalculation" class="fas fa-spinner fa-spin"></i>
                        <i x-show="!loadingCalculation" class="fas fa-calculator"></i>
                        <span x-text="loadingCalculation ? 'در حال محاسبه...' : 'محاسبه قیمت'"></span>
                    </button>
                </div>
            </div>

            <!-- مرحله 4: نتایج -->
            <div x-show="currentStep === 4" class="p-6 animate-fade-in-up">
                <div class="flex flex-col md:flex-row md:items-center justify-between mb-8 gap-4">
                    <div class="flex items-center gap-4">
                        <div class="w-12 h-12 rounded-xl bg-purple-100 flex items-center justify-center">
                            <i class="fas fa-chart-pie text-purple-600 text-xl"></i>
                        </div>
                        <div>
                            <h3 class="text-xl font-bold text-gray-800">نتایج محاسبات</h3>
                            <p class="text-gray-600 text-sm mt-1">قیمت‌های پیشنهادی و تحلیل هزینه‌ها</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap gap-2">
                        <button onclick="window.print()"
                                class="px-4 py-2 bg-blue-500 hover:bg-blue-600 text-white rounded-lg transition-colors duration-300 flex items-center gap-2">
                            <i class="fas fa-print"></i>
                            <span>پرینت</span>
                        </button>
                        <button @click="saveCalculation()"
                                class="px-4 py-2 bg-purple-500 hover:bg-purple-600 text-white rounded-lg transition-colors duration-300 flex items-center gap-2">
                            <i class="fas fa-save"></i>
                            <span>ذخیره</span>
                        </button>
                    </div>
                </div>

                <!-- نتایج محاسبات -->
                <div x-show="calculationResults" class="space-y-8">
                    <!-- کارت‌های قیمت پیشنهادی -->
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
                        <!-- حداقل -->
                        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="text-center">
                                <div class="text-lg font-bold mb-2 text-gray-800">حداقل</div>
                                <div class="text-2xl font-bold text-red-600 mb-3"
                                     x-text="formatCurrency(calculationResults.calculated_prices.minimum.final_price)">
                                </div>
                                <div class="text-sm text-gray-600 mb-3 space-y-1">
                                    <div class="flex justify-between">
                                        <span>سود خالص:</span>
                                        <span class="font-bold"
                                              x-text="formatCurrency(calculationResults.calculated_prices.minimum.profit.net_per_unit)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>درصد سود:</span>
                                        <span class="font-bold"
                                              x-text="calculationResults.calculated_prices.minimum.profit.margin_percent + '%'"></span>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">پایین‌ترین قیمت ممکن</div>
                            </div>
                        </div>

                        <!-- رقابتی -->
                        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="text-center">
                                <div class="text-lg font-bold mb-2 text-gray-800">رقابتی</div>
                                <div class="text-2xl font-bold text-yellow-600 mb-3"
                                     x-text="formatCurrency(calculationResults.calculated_prices.competitive.final_price)">
                                </div>
                                <div class="text-sm text-gray-600 mb-3 space-y-1">
                                    <div class="flex justify-between">
                                        <span>سود خالص:</span>
                                        <span class="font-bold"
                                              x-text="formatCurrency(calculationResults.calculated_prices.competitive.profit.net_per_unit)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>درصد سود:</span>
                                        <span class="font-bold"
                                              x-text="calculationResults.calculated_prices.competitive.profit.margin_percent + '%'"></span>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">قیمت رقابتی بازار</div>
                            </div>
                        </div>

                        <!-- بهینه -->
                        <div class="bg-white rounded-xl border-2 border-green-500 p-6 shadow-lg relative overflow-hidden">
                            <div class="absolute -top-2 -right-8 bg-green-500 text-white px-10 py-1 text-xs font-bold transform rotate-45">
                                پیشنهاد برتر
                            </div>
                            <div class="text-center">
                                <div class="text-lg font-bold mb-2 text-gray-800">بهینه</div>
                                <div class="text-2xl font-bold text-green-600 mb-3"
                                     x-text="formatCurrency(calculationResults.calculated_prices.optimal.final_price)">
                                </div>
                                <div class="text-sm text-gray-600 mb-3 space-y-1">
                                    <div class="flex justify-between">
                                        <span>سود خالص:</span>
                                        <span class="font-bold"
                                              x-text="formatCurrency(calculationResults.calculated_prices.optimal.profit.net_per_unit)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>درصد سود:</span>
                                        <span class="font-bold"
                                              x-text="calculationResults.calculated_prices.optimal.profit.margin_percent + '%'"></span>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">بهترین تعادل سود و فروش</div>
                            </div>
                        </div>

                        <!-- پریمیوم -->
                        <div class="bg-white rounded-xl border border-gray-200 p-6 shadow-sm hover:shadow-md transition-shadow duration-300">
                            <div class="text-center">
                                <div class="text-lg font-bold mb-2 text-gray-800">پریمیوم</div>
                                <div class="text-2xl font-bold text-purple-600 mb-3"
                                     x-text="formatCurrency(calculationResults.calculated_prices.premium.final_price)">
                                </div>
                                <div class="text-sm text-gray-600 mb-3 space-y-1">
                                    <div class="flex justify-between">
                                        <span>سود خالص:</span>
                                        <span class="font-bold"
                                              x-text="formatCurrency(calculationResults.calculated_prices.premium.profit.net_per_unit)"></span>
                                    </div>
                                    <div class="flex justify-between">
                                        <span>درصد سود:</span>
                                        <span class="font-bold"
                                              x-text="calculationResults.calculated_prices.premium.profit.margin_percent + '%'"></span>
                                    </div>
                                </div>
                                <div class="text-xs text-gray-500">قیمت پریمیوم با حداکثر سود</div>
                            </div>
                        </div>
                    </div>

                    <!-- تحلیل هزینه‌ها -->
                    <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-chart-pie text-blue-500"></i>
                            تحلیل هزینه‌ها (هر واحد)
                        </h4>
                        <div class="overflow-x-auto">
                            <table class="w-full border-collapse">
                                <thead>
                                <tr class="bg-gradient-to-r from-blue-500 to-purple-600 text-white">
                                    <th class="py-3 px-4 text-right rounded-r-lg">عنوان</th>
                                    <th class="py-3 px-4 text-left">مبلغ</th>
                                    <th class="py-3 px-4 text-left rounded-l-lg">درصد</th>
                                </tr>
                                </thead>
                                <tbody>
                                <template x-for="(cost, key) in calculationResults.cost_breakdown" :key="key">
                                    <tr x-show="key !== 'total_cost_per_unit'" class="border-b border-gray-100 hover:bg-gray-50">
                                        <td class="py-3 px-4 text-right font-medium" x-text="getCostLabel(key)"></td>
                                        <td class="py-3 px-4 text-left font-bold" x-text="formatCurrency(cost)"></td>
                                        <td class="py-3 px-4 text-left text-gray-600">
                                            <span x-text="((cost / calculationResults.cost_breakdown.total_cost_per_unit) * 100).toFixed(1) + '%'"></span>
                                        </td>
                                    </tr>
                                </template>
                                <tr class="bg-gray-50">
                                    <td class="py-3 px-4 text-right font-bold">قیمت تمام شده هر واحد</td>
                                    <td class="py-3 px-4 text-left font-bold text-blue-600"
                                        x-text="formatCurrency(calculationResults.cost_breakdown.total_cost_per_unit)"></td>
                                    <td class="py-3 px-4 text-left font-bold">100%</td>
                                </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- خلاصه کلی -->
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        <!-- خلاصه مالی -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <i class="fas fa-chart-line text-green-500"></i>
                                خلاصه مالی
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600">فروش کل:</span>
                                    <span class="font-bold text-green-600"
                                          x-text="formatCurrency(calculationResults.order_summary.total_revenue)"></span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600">هزینه کل:</span>
                                    <span class="font-bold text-blue-600"
                                          x-text="formatCurrency(calculationResults.order_summary.total_cost)"></span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600">سود ناخالص:</span>
                                    <span class="font-bold text-purple-600"
                                          x-text="formatCurrency(calculationResults.order_summary.total_profit)"></span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-600">درصد سود کل:</span>
                                    <span class="font-bold text-emerald-600"
                                          x-text="((calculationResults.order_summary.total_profit / calculationResults.order_summary.total_cost) * 100).toFixed(1) + '%'"></span>
                                </div>
                            </div>
                        </div>

                        <!-- اطلاعات محصول -->
                        <div class="bg-white rounded-2xl shadow-sm border border-gray-200 p-6">
                            <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                                <i class="fas fa-info-circle text-blue-500"></i>
                                اطلاعات محصول
                            </h4>
                            <div class="space-y-3">
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600">نام محصول:</span>
                                    <span class="font-bold" x-text="calculationResults.product_info.name"></span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600">نوع:</span>
                                    <span class="font-bold"
                                          x-text="calculationResults.product_info.type === 'produced' ? 'تولیدی' : 'خریداری شده'"></span>
                                </div>
                                <div class="flex justify-between items-center py-2 border-b border-gray-100">
                                    <span class="text-gray-600">تعداد:</span>
                                    <span class="font-bold" x-text="formatNumber(calculationResults.product_info.quantity)"></span>
                                </div>
                                <div class="flex justify-between items-center py-2">
                                    <span class="text-gray-600">قیمت تمام شده:</span>
                                    <span class="font-bold text-blue-600"
                                          x-text="formatCurrency(calculationResults.cost_breakdown.total_cost_per_unit)"></span>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- توصیه‌های هوشمند -->
                    <div class="bg-gradient-to-l from-yellow-50 to-orange-50 border border-yellow-200 rounded-2xl p-6">
                        <h4 class="font-bold text-gray-800 mb-4 flex items-center gap-2">
                            <i class="fas fa-lightbulb text-yellow-500"></i>
                            توصیه‌های هوشمند
                        </h4>
                        <div class="space-y-4">
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-yellow-100 flex items-center justify-center flex-shrink-0 mt-1">
                                    <i class="fas fa-chart-line text-yellow-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800 mb-1">
                                        قیمت پیشنهادی: <span class="text-green-600" x-text="calculationResults.calculated_prices.optimal.label"></span>
                                    </div>
                                    <p class="text-sm text-gray-600">
                                        قیمت <span class="font-bold" x-text="formatCurrency(calculationResults.calculated_prices.optimal.final_price)"></span>
                                        بهترین تعادل بین سودآوری و رقابت‌پذیری را ارائه می‌دهد.
                                    </p>
                                </div>
                            </div>
                            <div class="flex items-start gap-3">
                                <div class="w-8 h-8 rounded-full bg-blue-100 flex items-center justify-center flex-shrink-0 mt-1">
                                    <i class="fas fa-percentage text-blue-600"></i>
                                </div>
                                <div>
                                    <div class="font-medium text-gray-800 mb-1">نکات مدیریتی</div>
                                    <ul class="text-sm text-gray-600 list-disc pr-4 space-y-1">
                                        <li>برای افزایش سود، بر کاهش هزینه‌های
                                            <span class="font-bold" x-text="getHighestCostArea().name"></span>
                                            تمرکز کنید
                                        </li>
                                        <li>قیمت رقابتی بازار:
                                            <span class="font-bold" x-text="formatCurrency(calculationResults.calculated_prices.competitive.final_price)"></span>
                                        </li>
                                        <li>حداقل قیمت قابل قبول:
                                            <span class="font-bold" x-text="formatCurrency(calculationResults.calculated_prices.minimum.final_price)"></span>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- دکمه‌های پایانی -->
                <div class="flex justify-between pt-6 border-t border-gray-200">
                    <button @click="prevStep(3)"
                            class="px-6 py-3 border-2 border-gray-300 text-gray-700 rounded-lg font-medium flex items-center gap-2 hover:border-blue-300 hover:text-blue-600 transition-all duration-300">
                        <i class="fas fa-arrow-right"></i>
                        <span>مرحله قبل</span>
                    </button>
                    <div class="flex gap-3">
                        <button @click="saveAndNew()"
                                class="px-6 py-3 bg-gradient-to-r from-green-500 to-emerald-600 text-white rounded-lg font-medium flex items-center gap-2 hover:shadow-lg transition-all duration-300">
                            <i class="fas fa-save"></i>
                            <span>ذخیره و جدید</span>
                        </button>
                        <button @click="resetForm()"
                                class="px-6 py-3 bg-gradient-to-r from-red-500 to-rose-600 text-white rounded-lg font-medium flex items-center gap-2 hover:shadow-lg transition-all duration-300">
                            <i class="fas fa-redo"></i>
                            <span>محاسبه جدید</span>
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <style>
        /* استایل‌های پرینت */
        @media print {
            .no-print {
                display: none !important;
            }

            body {
                background: white !important;
                color: black !important;
            }

            .bg-white, .glass-card, .price-card {
                background: white !important;
                border: 1px solid #ddd !important;
                box-shadow: none !important;
                color: black !important;
            }

            .text-gradient, .bg-gradient-to-r, .bg-gradient-to-l {
                background: none !important;
                color: black !important;
            }

            .border {
                border-color: #ddd !important;
            }

            .text-blue-600, .text-green-600, .text-red-600, .text-purple-600, .text-yellow-600 {
                color: black !important;
                font-weight: bold !important;
            }
        }
    </style>

    <script>
        function smartPricing() {
            return {
                // Data
                currentStep: 1,
                steps: ['انتخاب محصول', 'اطلاعات محصول', 'هزینه‌ها', 'نتایج'],
                productType: 'produced',
                productSelectionMethod: 'existing',

                // Search
                searchQuery: '',
                searchResults: [],
                loadingProducts: false,

                // Manual product
                manualProduct: {
                    name: '',
                    unit: 'عدد',
                    base_price: '',
                    quantity: '1',
                    description: ''
                },

                // Selected product
                selectedProduct: null,

                // Sales statistics
                useSalesStats: false,
                salesStats: {
                    daily_avg: '',
                    avg_price: '',
                    current_stock: ''
                },

                // Costs
                baseCosts: {
                    material_cost: '',
                    quantity: '1'
                },

                variableCosts: {
                    packaging: '',
                    transport: '',
                    commission: '',
                    other: ''
                },

                fixedCosts: {
                    labor_monthly: '',
                    worker_count: '1',
                    production_days: '10',
                    depreciation: ''
                },

                purchaseCosts: {
                    customs: '',
                    insurance: '',
                    bank_fee: '',
                    admin: ''
                },

                marketing: {
                    marketing_percent: '5',
                    profit_percent: '20'
                },

                // Results
                calculationResults: null,
                loadingCalculation: false,
                loadingStats: false,

                // Methods
                init() {
                    // Initialize any default values
                },

                formatNumber(num) {
                    if (!num && num !== 0) return '0';
                    return new Intl.NumberFormat('fa-IR').format(num);
                },

                formatCurrency(amount) {
                    if (!amount && amount !== 0) return '0 تومان';
                    return this.formatNumber(Math.round(amount)) + ' تومان';
                },

                formatPriceInput(event, propertyPath) {
                    const value = event.target.value.replace(/[^\d]/g, '');
                    if (value) {
                        const formatted = parseInt(value).toLocaleString('en-US');
                        this.setNestedProperty(propertyPath, formatted);
                    } else {
                        this.setNestedProperty(propertyPath, '');
                    }
                },

                setNestedProperty(path, value) {
                    const keys = path.split('.');
                    let obj = this;
                    for (let i = 0; i < keys.length - 1; i++) {
                        obj = obj[keys[i]];
                    }
                    obj[keys[keys.length - 1]] = value;
                },

                async searchProducts() {
                    if (this.searchQuery.length < 2) {
                        this.searchResults = [];
                        return;
                    }

                    this.loadingProducts = true;
                    try {
                        // Simulate API call
                        await new Promise(resolve => setTimeout(resolve, 800));

                        // Mock data for demonstration
                        this.searchResults = [
                            {
                                id: 1,
                                name: 'گوشی موبایل سامسونگ',
                                barcode: '8801641234567',
                                unit: 'عدد',
                                total_stock: 50,
                                price: '8500000'
                            },
                            {
                                id: 2,
                                name: 'لپ تاپ دل',
                                barcode: '8801641234568',
                                unit: 'عدد',
                                total_stock: 25,
                                price: '15000000'
                            },
                            {
                                id: 3,
                                name: 'هدفون بلوتوث',
                                barcode: '8801641234569',
                                unit: 'عدد',
                                total_stock: 100,
                                price: '1200000'
                            }
                        ];
                    } catch (error) {
                        console.error('Error searching products:', error);
                        alert('خطا در جستجوی محصولات');
                    } finally {
                        this.loadingProducts = false;
                    }
                },

                selectProduct(product) {
                    this.selectedProduct = product;
                    this.productSelectionMethod = 'existing';

                    // Set base costs from product
                    if (product.price) {
                        this.baseCosts.material_cost = this.formatNumber(product.price);
                    }
                    if (product.unit) {
                        this.manualProduct.unit = product.unit;
                    }

                    // Load product stats
                    this.loadProductStats(product.id);
                },

                clearProductSelection() {
                    this.selectedProduct = null;
                    this.manualProduct = {
                        name: '',
                        unit: 'عدد',
                        base_price: '',
                        quantity: '1',
                        description: ''
                    };
                    this.baseCosts = {
                        material_cost: '',
                        quantity: '1'
                    };
                },

                async loadProductStats(productId) {
                    this.loadingStats = true;
                    try {
                        // Simulate API call
                        await new Promise(resolve => setTimeout(resolve, 1000));

                        // Mock data
                        this.salesStats = {
                            daily_avg: '2.5',
                            avg_price: '9500000',
                            current_stock: '50'
                        };
                        this.useSalesStats = true;
                    } catch (error) {
                        console.error('Error loading product stats:', error);
                    } finally {
                        this.loadingStats = false;
                    }
                },

                calculateDaysStock() {
                    if (!this.useSalesStats || !this.salesStats.daily_avg || !this.salesStats.current_stock) {
                        return 0;
                    }

                    const dailyAvg = parseFloat(this.salesStats.daily_avg) || 0;
                    const currentStock = parseFloat(this.salesStats.current_stock) || 0;

                    if (dailyAvg <= 0) return 999;

                    return Math.floor(currentStock / dailyAvg);
                },

                isProductSelected() {
                    if (this.productSelectionMethod === 'existing') {
                        return this.selectedProduct !== null;
                    } else {
                        return this.manualProduct.name.trim() !== '' &&
                            this.manualProduct.base_price.trim() !== '';
                    }
                },

                parseCurrency(value) {
                    if (!value) return 0;
                    return parseFloat(value.replace(/,/g, '')) || 0;
                },

                calculateMaterialCost() {
                    const materialCost = this.parseCurrency(this.baseCosts.material_cost);
                    const quantity = parseInt(this.baseCosts.quantity) || 1;
                    return materialCost * quantity;
                },

                calculateVariableCost() {
                    const packaging = this.parseCurrency(this.variableCosts.packaging);
                    const transport = this.parseCurrency(this.variableCosts.transport);
                    const commission = this.parseCurrency(this.variableCosts.commission);
                    const other = this.parseCurrency(this.variableCosts.other);
                    const quantity = parseInt(this.baseCosts.quantity) || 1;

                    return (packaging + transport + commission + other) * quantity;
                },

                calculateFixedCost() {
                    let totalFixedCost = 0;

                    if (this.productType === 'produced') {
                        const laborMonthly = this.parseCurrency(this.fixedCosts.labor_monthly);
                        const workerCount = parseInt(this.fixedCosts.worker_count) || 0;
                        const productionDays = parseInt(this.fixedCosts.production_days) || 0;
                        const depreciation = this.parseCurrency(this.fixedCosts.depreciation);

                        const laborCost = (laborMonthly * workerCount / 30) * productionDays;
                        totalFixedCost = laborCost + depreciation;
                    } else {
                        const customs = this.parseCurrency(this.purchaseCosts.customs);
                        const insurance = this.parseCurrency(this.purchaseCosts.insurance);
                        const bankFee = this.parseCurrency(this.purchaseCosts.bank_fee);
                        const admin = this.parseCurrency(this.purchaseCosts.admin);

                        totalFixedCost = customs + insurance + bankFee + admin;
                    }

                    return totalFixedCost;
                },

                calculateTotalCost() {
                    return this.calculateMaterialCost() + this.calculateVariableCost() + this.calculateFixedCost();
                },

                nextStep(step) {
                    if (step === 2 && !this.isProductSelected()) {
                        alert('لطفا ابتدا محصول را انتخاب یا اطلاعات آن را وارد کنید');
                        return;
                    }

                    if (step === 3 && (!this.baseCosts.material_cost || !this.baseCosts.quantity)) {
                        alert('لطفا هزینه مواد اولیه/خرید و تعداد را وارد کنید');
                        return;
                    }

                    this.currentStep = step;
                },

                prevStep(step) {
                    this.currentStep = step;
                },

                async calculatePrices() {
                    const calculationData = {
                        product_type: this.productType,
                        product_info: {
                            name: this.selectedProduct ? this.selectedProduct.name : this.manualProduct.name,
                            unit: this.selectedProduct ? this.selectedProduct.unit || 'عدد' : this.manualProduct.unit,
                            quantity: parseInt(this.baseCosts.quantity) || 1,
                            type: this.productType
                        },
                        costs: {
                            material_cost: this.parseCurrency(this.baseCosts.material_cost),
                            variable_costs: {
                                packaging: this.parseCurrency(this.variableCosts.packaging),
                                transport: this.parseCurrency(this.variableCosts.transport),
                                commission: this.parseCurrency(this.variableCosts.commission),
                                other: this.parseCurrency(this.variableCosts.other)
                            },
                            fixed_costs: this.productType === 'produced' ? {
                                labor_monthly: this.parseCurrency(this.fixedCosts.labor_monthly),
                                worker_count: parseInt(this.fixedCosts.worker_count) || 0,
                                production_days: parseInt(this.fixedCosts.production_days) || 0,
                                depreciation: this.parseCurrency(this.fixedCosts.depreciation)
                            } : {
                                customs: this.parseCurrency(this.purchaseCosts.customs),
                                insurance: this.parseCurrency(this.purchaseCosts.insurance),
                                bank_fee: this.parseCurrency(this.purchaseCosts.bank_fee),
                                admin: this.parseCurrency(this.purchaseCosts.admin)
                            }
                        },
                        marketing: {
                            marketing_percent: parseFloat(this.marketing.marketing_percent) || 0,
                            profit_percent: parseFloat(this.marketing.profit_percent) || 0
                        }
                    };

                    this.loadingCalculation = true;

                    try {
                        // Simulate calculation
                        await new Promise(resolve => setTimeout(resolve, 1500));

                        const totalCost = this.calculateTotalCost();
                        const quantity = parseInt(this.baseCosts.quantity) || 1;
                        const totalCostPerUnit = totalCost / quantity;
                        const profitPercent = parseFloat(this.marketing.profit_percent) || 20;

                        this.calculationResults = {
                            product_info: calculationData.product_info,
                            product_type: this.productType,
                            cost_breakdown: {
                                material_cost: this.parseCurrency(this.baseCosts.material_cost),
                                variable_costs: (this.parseCurrency(this.variableCosts.packaging) +
                                    this.parseCurrency(this.variableCosts.transport) +
                                    this.parseCurrency(this.variableCosts.commission) +
                                    this.parseCurrency(this.variableCosts.other)),
                                fixed_costs: totalCostPerUnit - this.parseCurrency(this.baseCosts.material_cost) -
                                    (this.parseCurrency(this.variableCosts.packaging) +
                                        this.parseCurrency(this.variableCosts.transport) +
                                        this.parseCurrency(this.variableCosts.commission) +
                                        this.parseCurrency(this.variableCosts.other)),
                                total_cost_per_unit: totalCostPerUnit
                            },
                            calculated_prices: {
                                minimum: {
                                    label: 'حداقل',
                                    final_price: Math.round(totalCostPerUnit * 1.05),
                                    profit: {
                                        net_per_unit: Math.round(totalCostPerUnit * 0.05),
                                        margin_percent: 5
                                    }
                                },
                                competitive: {
                                    label: 'رقابتی',
                                    final_price: Math.round(totalCostPerUnit * (1 + (profitPercent - 5) / 100)),
                                    profit: {
                                        net_per_unit: Math.round(totalCostPerUnit * ((profitPercent - 5) / 100)),
                                        margin_percent: profitPercent - 5
                                    }
                                },
                                optimal: {
                                    label: 'بهینه',
                                    final_price: Math.round(totalCostPerUnit * (1 + profitPercent / 100)),
                                    profit: {
                                        net_per_unit: Math.round(totalCostPerUnit * (profitPercent / 100)),
                                        margin_percent: profitPercent
                                    }
                                },
                                premium: {
                                    label: 'پریمیوم',
                                    final_price: Math.round(totalCostPerUnit * (1 + (profitPercent + 10) / 100)),
                                    profit: {
                                        net_per_unit: Math.round(totalCostPerUnit * ((profitPercent + 10) / 100)),
                                        margin_percent: profitPercent + 10
                                    }
                                }
                            },
                            order_summary: {
                                total_revenue: Math.round(totalCostPerUnit * (1 + profitPercent / 100) * quantity),
                                total_cost: totalCost,
                                total_profit: Math.round(totalCostPerUnit * (profitPercent / 100) * quantity)
                            }
                        };

                        this.currentStep = 4;
                    } catch (error) {
                        console.error('Error calculating prices:', error);
                        alert('خطا در محاسبه قیمت‌ها');
                    } finally {
                        this.loadingCalculation = false;
                    }
                },

                getCostLabel(key) {
                    const labels = {
                        material_cost: 'هزینه مواد اولیه/خرید',
                        variable_costs: 'هزینه‌های متغیر',
                        fixed_costs: 'هزینه‌های ثابت'
                    };
                    return labels[key] || key;
                },

                getHighestCostArea() {
                    if (!this.calculationResults) return { name: 'مواد اولیه/خرید', value: 0 };

                    const costs = this.calculationResults.cost_breakdown;
                    let highest = { name: 'مواد اولیه/خرید', value: costs.material_cost };

                    if (costs.variable_costs > highest.value) {
                        highest = { name: 'هزینه‌های متغیر', value: costs.variable_costs };
                    }
                    if (costs.fixed_costs > highest.value) {
                        highest = { name: 'هزینه‌های ثابت', value: costs.fixed_costs };
                    }

                    return highest;
                },

                async saveCalculation() {
                    try {
                        // Simulate saving
                        await new Promise(resolve => setTimeout(resolve, 1000));
                        alert('محاسبات با موفقیت ذخیره شد');
                    } catch (error) {
                        console.error('Error saving calculation:', error);
                        alert('خطا در ذخیره‌سازی');
                    }
                },

                saveAndNew() {
                    this.saveCalculation();
                    this.resetForm();
                },

                resetForm() {
                    if (confirm('آیا می‌خواهید فرم را بازنشانی کنید؟')) {
                        this.currentStep = 1;
                        this.selectedProduct = null;
                        this.calculationResults = null;
                        this.searchQuery = '';
                        this.searchResults = [];
                        this.useSalesStats = false;

                        // Reset all forms
                        this.manualProduct = {
                            name: '',
                            unit: 'عدد',
                            base_price: '',
                            quantity: '1',
                            description: ''
                        };

                        this.salesStats = {
                            daily_avg: '',
                            avg_price: '',
                            current_stock: ''
                        };

                        this.baseCosts = {
                            material_cost: '',
                            quantity: '1'
                        };

                        this.variableCosts = {
                            packaging: '',
                            transport: '',
                            commission: '',
                            other: ''
                        };

                        this.fixedCosts = {
                            labor_monthly: '',
                            worker_count: '1',
                            production_days: '10',
                            depreciation: ''
                        };

                        this.purchaseCosts = {
                            customs: '',
                            insurance: '',
                            bank_fee: '',
                            admin: ''
                        };

                        this.marketing = {
                            marketing_percent: '5',
                            profit_percent: '20'
                        };
                    }
                }
            };
        }
    </script>
    <style>
        input{
            padding: 12px 54px !important;
        }
    </style>
@endsection

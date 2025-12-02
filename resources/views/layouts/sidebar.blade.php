<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <!-- و این را اضافه کنید: -->
{{--    <script src="https://cdn.jsdelivr.net/npm/vue@2/dist/vue.js"></script>--}}

    <title>{{ config('app.name', 'MiniCRM') }} - @yield('title', 'داشبورد')</title>

    <!-- Fonts -->
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    <!-- Tailwind CSS -->
    <script src="{{ asset('scripts/tailwindcss.js') }}"></script>
    <!-- Vite -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('styles')

    <!-- Persian DatePicker CSS -->
    <link rel="stylesheet" href="{{ asset('css/persian-datepicker.min.css') }}">

    <style>
        /* استایل‌های سفارشی برای سایدبار و موبایل */
        .sidebar-transition {
            transition: all 0.3s ease;
        }

        .sidebar-overlay {
            transition: opacity 0.3s ease;
        }

        @media (max-width: 1023px) {
            #sidebar {
                transform: translateX(100%);
            }

            #sidebar.mobile-open {
                transform: translateX(0);
            }

            #main-content {
                margin-right: 0 !important;
            }
        }

        /* انیمیشن ورود Toast */
        @keyframes toast-slide {
            from { opacity: 0; transform: translateX(-30px); }
            to { opacity: 1; transform: translateX(0); }
        }
        .animate-toast-slide {
            animation: toast-slide 0.4s ease forwards;
        }

        /* استایل‌های منوی تودرتو */
        .submenu {
            max-height: 0;
            overflow: hidden;
            transition: max-height 0.3s ease;
        }

        .submenu.open {
            max-height: 500px;
        }

        .menu-item.has-submenu > a::after {
            content: '';
            width: 0.5rem;
            height: 0.5rem;
            border-right: 2px solid currentColor;
            border-bottom: 2px solid currentColor;
            transform: rotate(45deg);
            transition: transform 0.3s ease;
            margin-right: auto;
            margin-left: 0.5rem;
        }

        .menu-item.has-submenu.open > a::after {
            transform: rotate(-135deg);
        }

        .submenu-item {
            padding-right: 2.5rem;
            font-size: 0.875rem;
        }

        .active-submenu {
            background-color: rgba(255, 255, 255, 0.1);
            border-right: 3px solid white;
        }
    </style>
</head>
<body class="font-sans antialiased bg-gradient-to-br from-zinc-100 to-gray-200">
<div class="flex h-screen overflow-hidden">
    <!-- Toast Container -->
    <div id="toast-container" class="fixed top-5 left-5 z-50 space-y-3"></div>

    <!-- Mobile Overlay -->
    <div id="sidebar-overlay" class="sidebar-overlay no-print fixed inset-0 bg-black/30 z-30 hidden" onclick="closeSidebar()"></div>

    <!-- Sidebar -->
    <aside id="sidebar" class="sidebar-transition fixed right-0 top-0 z-40 h-screen w-64 bg-gradient-to-b from-blue-500 to-blue-600 shadow-lg overflow-y-auto">
        <!-- Logo -->
        <div class="flex items-center justify-between p-5 border-b border-blue-400/30">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 bg-white rounded-lg flex items-center justify-center shadow-sm">
                    <svg class="w-6 h-6 text-blue-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 7h8m0 0v8m0-8l-8 8-4-4-6 6"></path>
                    </svg>
                </div>
                <div>
                    <h1 class="text-white font-bold text-lg">MiniCRM</h1>
                    <p class="text-blue-100 text-xs">سیستم مدیریت</p>
                </div>
            </div>
            <button id="sidebar-toggle" class="lg:hidden text-white hover:bg-blue-700 p-2 rounded-lg" onclick="closeSidebar()">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>

        <!-- User Info -->
        <div class="p-4 border-b border-blue-400/30">
            <div class="flex items-center gap-3 bg-blue-700/20 rounded-lg p-3">
                <div class="w-10 h-10 bg-blue-400 rounded-full flex items-center justify-center">
                    <svg class="w-6 h-6 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    </svg>
                </div>
                <div class="flex-1">
                    <p class="text-white font-medium text-sm">{{ Auth::user()->name }}</p>
                    <p class="text-blue-100 text-xs">{{ Auth::user()->email }}</p>
                </div>
            </div>
        </div>

        <!-- Navigation -->
        <nav class="flex-1 p-4 space-y-1">
            <!-- Dashboard -->
            @if(Auth::user()->hasPermission('view dashboard'))
                <a href="{{ route('dashboard') }}" onclick="closeSidebarOnMobile()"
                   class="flex items-center gap-3 px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm {{ request()->routeIs('dashboard') ? 'bg-blue-700' : '' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path>
                    </svg>
                    <span>داشبورد</span>
                </a>
            @endif

            <!-- CRM Section -->
            @if(Auth::user()->hasAnyPermission(['view customers', 'view orders', 'view proformas']))
                <div class="space-y-1">
                    <p class="px-4 pt-4 text-xs font-semibold text-blue-200 uppercase tracking-wider">مدیریت CRM</p>

                    @if(Auth::user()->hasPermission('view customers'))
                        <div class="menu-item has-submenu {{ request()->routeIs('customers.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <span>مشتریان</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('customers.*') ? 'open' : '' }}">
                                <a href="{{ route('customers.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('customers.index') ? 'active-submenu' : '' }}">
                                    <span>لیست مشتریان</span>
                                </a>
                                <a href="{{ route('customers.create') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('customers.create') ? 'active-submenu' : '' }}">
                                    <span>مشتری جدید</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(Auth::user()->hasPermission('view orders'))
                        <div class="menu-item has-submenu {{ request()->routeIs('orders.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                    </svg>
                                    <span>سفارشات</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('orders.*') ? 'open' : '' }}">
                                <a href="{{ route('orders.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('orders.index') ? 'active-submenu' : '' }}">
                                    <span>لیست سفارشات</span>
                                </a>
                                <a href="{{ route('orders.create') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('orders.create') ? 'active-submenu' : '' }}">
                                    <span>سفارش جدید</span>
                                </a>
                                <a href="{{ route('warehouse.orders') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('warehouse.orders') ? 'active-submenu' : '' }}">
                                    <span>سفارشات انبار</span>
                                </a>
                            </div>
                        </div>

                        <div class="menu-item has-submenu {{ request()->routeIs('proforma-invoices.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                                    </svg>
                                    <span>پیش‌فاکتورها</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('proforma-invoices.*') ? 'open' : '' }}">
                                <a href="{{ route('proforma-invoices.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('proforma-invoices.index') ? 'active-submenu' : '' }}">
                                    <span>لیست پیش‌فاکتورها</span>
                                </a>
                                <a href="{{ route('proforma-invoices.create') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('proforma-invoices.create') ? 'active-submenu' : '' }}">
                                    <span>پیش‌فاکتور جدید</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Products & Inventory -->
            @if(Auth::user()->hasAnyPermission(['view products', 'view inventories', 'view suppliers', 'view categories']))
                <div class="space-y-1">
                    <p class="px-4 pt-4 text-xs font-semibold text-blue-200 uppercase tracking-wider">محصولات و انبار</p>

                    @if(Auth::user()->hasPermission('view products'))
                        <div class="menu-item has-submenu {{ request()->routeIs('products.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"></path>
                                    </svg>
                                    <span>محصولات</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('products.*') ? 'open' : '' }}">
                                <a href="{{ route('products.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('products.index') ? 'active-submenu' : '' }}">
                                    <span>لیست محصولات</span>
                                </a>
                                <a href="{{ route('products.create') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('products.create') ? 'active-submenu' : '' }}">
                                    <span>محصول جدید</span>
                                </a>
                                <a href="{{ route('products.low-stock') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('products.low-stock') ? 'active-submenu' : '' }}">
                                    <span>موجودی کم</span>
                                </a>
                                <a href="{{ route('products.trashed') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('products.trashed') ? 'active-submenu' : '' }}">
                                    <span>محصولات حذف شده</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(Auth::user()->hasPermission('view categories') || true)
                        <div class="menu-item has-submenu {{ request()->routeIs('categories.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 7h.01M7 3h5c.512 0 1.024.195 1.414.586l7 7a2 2 0 010 2.828l-7 7a2 2 0 01-2.828 0l-7-7A1.994 1.994 0 013 12V7a4 4 0 014-4z"></path>
                                    </svg>
                                    <span>دسته‌بندی‌ها</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('categories.*') ? 'open' : '' }}">
                                <a href="{{ route('categories.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('categories.index') ? 'active-submenu' : '' }}">
                                    <span>لیست دسته‌بندی‌ها</span>
                                </a>
                                <a href="{{ route('categories.create') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('categories.create') ? 'active-submenu' : '' }}">
                                    <span>دسته‌بندی جدید</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(Auth::user()->hasPermission('view inventories'))
                        <div class="menu-item has-submenu {{ request()->routeIs('warehouses.*') || request()->routeIs('warehouse-transactions.*') || request()->routeIs('inventories-batches.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 14v3m4-3v3m4-3v3M3 21h18M3 10h18M3 7l9-4 9 4M4 10h16v11H4V10z"></path>
                                    </svg>
                                    <span>مدیریت انبار</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('warehouses.*') || request()->routeIs('warehouse-transactions.*') || request()->routeIs('inventories-batches.*') ? 'open' : '' }}">
                                <a href="{{ route('warehouses.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('warehouses.index') ? 'active-submenu' : '' }}">
                                    <span>انبارها</span>
                                </a>
                                <a href="{{ route('warehouse.dashboard') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('warehouse.dashboard') ? 'active-submenu' : '' }}">
                                    <span>داشبورد انبار</span>
                                </a>
                                <a href="{{ route('warehouse-transactions.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('warehouse-transactions.index') ? 'active-submenu' : '' }}">
                                    <span>تراکنش‌های انبار</span>
                                </a>
                                <a href="{{ route('inventories-batches.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('inventories-batches.index') ? 'active-submenu' : '' }}">
                                    <span>بچ‌های موجودی</span>
                                </a>
                                <a href="{{ route('inventories-batches.expiring') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('inventories-batches.expiring') ? 'active-submenu' : '' }}">
                                    <span>بچ‌های در حال انقضا</span>
                                </a>
                                <a href="{{ route('inventories-batches.low-stock') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('inventories-batches.low-stock') ? 'active-submenu' : '' }}">
                                    <span>موجودی کم</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(Auth::user()->hasPermission('view suppliers'))
                        <a href="{{ route('suppliers.index') }}" onclick="closeSidebarOnMobile()"
                           class="flex items-center gap-3 px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm {{ request()->routeIs('suppliers.*') ? 'bg-blue-700' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17a2 2 0 11-4 0 2 2 0 014 0zM19 17a2 2 0 11-4 0 2 2 0 014 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16V6a1 1 0 00-1-1H4a1 1 0 00-1 1v10a1 1 0 001 1h1m8-1a1 1 0 01-1 1H9m4-1V8a1 1 0 011-1h6.586a1 1 0 01.707.293l3.414 3.414a1 1 0 01.293.707V16a1 1 0 01-1 1h-1m-6-1a1 1 0 001 1h1M5 17a2 2 0 104 0m-4 0a2 2 0 114 0m6 0a2 2 0 104 0m-4 0a2 2 0 114 0"></path>
                            </svg>
                            <span>تأمین‌کنندگان</span>
                        </a>
                    @endif
                </div>
            @endif

            <!-- Financial -->
            <!-- Financial -->
            @if(Auth::user()->hasAnyPermission(['view expenses', 'view reports', 'view payments', 'view installments']))
                <div class="space-y-1">
                    <p class="px-4 pt-4 text-xs font-semibold text-blue-200 uppercase tracking-wider">مالی و گزارشات</p>

                    @if(Auth::user()->hasPermission('view expenses'))
                        <a href="{{ route('expenses.index') }}" onclick="closeSidebarOnMobile()"
                           class="flex items-center gap-3 px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm {{ request()->routeIs('expenses.*') ? 'bg-blue-700' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 9V7a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2m2 4h10a2 2 0 002-2v-6a2 2 0 00-2-2H9a2 2 0 00-2 2v6a2 2 0 002 2zm7-5a2 2 0 11-4 0 2 2 0 014 0z"></path>
                            </svg>
                            <span>هزینه‌ها</span>
                        </a>
                    @endif

                    <!-- 🆕 Payments -->
                    @if(Auth::user()->hasPermission('view payments'))
                        <div class="menu-item has-submenu {{ request()->routeIs('payments.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                    </svg>
                                    <span>پرداخت‌ها</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('payments.*') ? 'open' : '' }}">
                                <a href="{{ route('payments.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('payments.index') ? 'active-submenu' : '' }}">
                                    <span>لیست پرداخت‌ها</span>
                                </a>
                                <a href="{{ route('payments.create') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('payments.create') ? 'active-submenu' : '' }}">
                                    <span>پرداخت جدید</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    <!-- 🆕 Installments -->
                    @if(Auth::user()->hasPermission('view installments'))
                        <div class="menu-item has-submenu {{ request()->routeIs('installments.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01"></path>
                                    </svg>
                                    <span>اقساط</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('installments.*') ? 'open' : '' }}">
                                <a href="{{ route('installments.index') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('installments.index') ? 'active-submenu' : '' }}">
                                    <span>لیست اقساط</span>
                                </a>
                                <a href="{{ route('installments.create') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('installments.create') ? 'active-submenu' : '' }}">
                                    <span>قسط جدید</span>
                                </a>
                            </div>
                        </div>
                    @endif

                    @if(Auth::user()->hasPermission('view reports'))
                        <div class="menu-item has-submenu {{ request()->routeIs('reports.*') ? 'open' : '' }}">
                            <a href="javascript:void(0)" class="flex items-center justify-between px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm" onclick="toggleSubmenu(this.parentNode)">
                                <div class="flex items-center gap-3">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                                    </svg>
                                    <span>گزارشات</span>
                                </div>
                            </a>
                            <div class="submenu {{ request()->routeIs('reports.*') ? 'open' : '' }}">
                                <a href="{{ route('reports.sales') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.sales') ? 'active-submenu' : '' }}">
                                    <span>گزارش فروش</span>
                                </a>
                                <a href="{{ route('reports.inventories') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.inventories') ? 'active-submenu' : '' }}">
                                    <span>گزارش موجودی</span>
                                </a>
                                <a href="{{ route('reports.profit-loss') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.profit-loss') ? 'active-submenu' : '' }}">
                                    <span>سود و زیان</span>
                                </a>
                                <a href="{{ route('reports.customers') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.customers') ? 'active-submenu' : '' }}">
                                    <span>گزارش مشتریان</span>
                                </a>
                                <a href="{{ route('reports.payments') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.payments') ? 'active-submenu' : '' }}">
                                    <span>گزارش پرداخت‌ها</span>
                                </a>
                                <a href="{{ route('reports.expiring-batches') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.expiring-batches') ? 'active-submenu' : '' }}">
                                    <span>بچ‌های منقضی</span>
                                </a>
                                <a href="{{ route('reports.low-stock') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.low-stock') ? 'active-submenu' : '' }}">
                                    <span>موجودی کم</span>
                                </a>
                                <a href="{{ route('reports.product-movement') }}" onclick="closeSidebarOnMobile()"
                                   class="submenu-item flex items-center gap-3 py-2 text-white hover:bg-blue-700/40 rounded-lg transition-all {{ request()->routeIs('reports.product-movement') ? 'active-submenu' : '' }}">
                                    <span>حرکت محصولات</span>
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            @endif

            <!-- Settings -->
            @if(Auth::user()->hasAnyPermission(['view users', 'view roles']))
                <div class="space-y-1">
                    <p class="px-4 pt-4 text-xs font-semibold text-blue-200 uppercase tracking-wider">تنظیمات</p>

                    @if(Auth::user()->hasPermission('view users'))
                        <a href="{{ route('users.index') }}" onclick="closeSidebarOnMobile()"
                           class="flex items-center gap-3 px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm {{ request()->routeIs('users.*') ? 'bg-blue-700' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                            </svg>
                            <span>کاربران</span>
                        </a>
                    @endif

                    @if(Auth::user()->hasPermission('view roles'))
                        <a href="{{ route('roles.index') }}" onclick="closeSidebarOnMobile()"
                           class="flex items-center gap-3 px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm {{ request()->routeIs('roles.*') ? 'bg-blue-700' : '' }}">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path>
                            </svg>
                            <span>نقش‌ها و دسترسی‌ها</span>
                        </a>
                    @endif
                </div>
            @endif

            <!-- Notifications -->
            <a href="{{ route('notifications.index') }}" onclick="closeSidebarOnMobile()"
               class="flex items-center gap-3 px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm {{ request()->routeIs('notifications.*') ? 'bg-blue-700' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-5 5v-5zM4.93 4.93l9.07 9.07-9.07 9.07L4.93 4.93z"></path>
                </svg>
                <span>اعلان‌ها</span>
            </a>

            <!-- Profile -->
            <a href="{{ route('profile.edit') }}" onclick="closeSidebarOnMobile()"
               class="flex items-center gap-3 px-4 py-2.5 text-white hover:bg-blue-700/40 rounded-lg transition-all text-sm {{ request()->routeIs('profile.*') ? 'bg-blue-700' : '' }}">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                </svg>
                <span>پروفایل</span>
            </a>

            <!-- Logout -->
            <form method="POST" action="{{ route('logout') }}" class="mt-6 pt-4 border-t border-blue-400/30">
                @csrf
                <button type="submit"
                        class="w-full flex items-center gap-3 px-4 py-2.5 text-white hover:bg-red-600/40 rounded-lg transition-all text-sm">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 16l4-4m0 0l-4-4m4 4H7m6 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h4a3 3 0 013 3v1"></path>
                    </svg>
                    <span>خروج</span>
                </button>
            </form>
        </nav>
    </aside>

    <!-- Main Content -->
    <div id="main-content" class="flex-1 flex flex-col lg:mr-64 sidebar-transition">
        <!-- Top Bar -->
        <header class="bg-white shadow-sm h-16 flex items-center justify-between px-5 border-b border-zinc-200">
            <div class="flex items-center gap-4">
                <button id="sidebar-toggle-mobile" class="lg:hidden text-gray-600 hover:bg-gray-100 p-2 rounded-lg" onclick="toggleSidebar()">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"></path>
                    </svg>
                </button>
                <h2 class="text-lg font-semibold text-gray-800">
                    @yield('page-title', 'داشبورد')
                </h2>
            </div>

            <div class="flex items-center gap-3">
                <!-- Current Date -->
                <div class="hidden md:flex items-center gap-2 text-sm text-gray-600 bg-gray-100 px-3 py-1.5 rounded-lg">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                    </svg>
                    <span id="current-date">{{ \App\Helpers\DateHelper::now('l j F Y') }}</span>
                </div>
            </div>
        </header>

        <!-- Page Content -->
        <main class="flex-1 overflow-y-auto p-2 md:p-5 max-w-[100vw]">
            <!-- Alerts -->
            @if(session('success'))
                <div class="mb-4 bg-green-50 border-r-4 border-green-500 text-green-700 p-3 rounded-lg shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm">{{ session('success') }}</p>
                    </div>
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-50 border-r-4 border-red-500 text-red-700 p-3 rounded-lg shadow-sm">
                    <div class="flex items-center gap-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.707 7.293a1 1 0 00-1.414 1.414L8.586 10l-1.293 1.293a1 1 0 101.414 1.414L10 11.414l1.293 1.293a1 1 0 001.414-1.414L11.414 10l1.293-1.293a1 1 0 00-1.414-1.414L10 8.586 8.707 7.293z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="text-sm">{{ session('error') }}</p>
                    </div>
                </div>
            @endif

            @if($errors->any())
                <div class="mb-4 bg-red-50 border-r-4 border-red-500 text-red-700 p-3 rounded-lg shadow-sm">
                    <div class="flex items-center gap-2 mb-2">
                        <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                            <path fill-rule="evenodd" d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z" clip-rule="evenodd"></path>
                        </svg>
                        <p class="font-semibold text-sm">خطاهای زیر رخ داده است:</p>
                    </div>
                    <ul class="list-disc list-inside mr-6 text-sm">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <!-- Main Content -->
            @yield('content')
        </main>
    </div>
</div>

<!-- Scripts -->
<script src="{{ asset('js/jquery-3.6.0.min.js') }}"></script>
<script src="{{ asset('js/persian-date.min.js') }}"></script>
<script src="{{ asset('js/persian-datepicker.min.js') }}"></script>
<script src="{{ asset('js/cdn.min.js') }}" defer></script>

<script>
    // Sidebar Functions
    function toggleSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.toggle('mobile-open');
        overlay.classList.toggle('hidden');
    }

    function closeSidebar() {
        const sidebar = document.getElementById('sidebar');
        const overlay = document.getElementById('sidebar-overlay');
        sidebar.classList.remove('mobile-open');
        overlay.classList.add('hidden');
    }

    function closeSidebarOnMobile() {
        if (window.innerWidth < 1024) closeSidebar();
    }

    // Toggle Submenu
    function toggleSubmenu(menuItem) {
        menuItem.classList.toggle('open');
        const submenu = menuItem.querySelector('.submenu');
        if (submenu) {
            if (menuItem.classList.contains('open')) {
                submenu.classList.add('open');
            } else {
                submenu.classList.remove('open');
            }
        }
    }

    // Auto-open submenus for active routes
    document.addEventListener('DOMContentLoaded', function() {
        // Open submenus that contain active items
        const activeSubmenuItems = document.querySelectorAll('.active-submenu');
        activeSubmenuItems.forEach(item => {
            let parent = item.closest('.menu-item.has-submenu');
            if (parent) {
                parent.classList.add('open');
                const submenu = parent.querySelector('.submenu');
                if (submenu) {
                    submenu.classList.add('open');
                }
            }
        });
    });

    // Initialize Persian DatePicker
    $(document).ready(function() {
        $('.persian-datepicker').persianDatepicker({
            format: 'YYYY/MM/DD',
            initialValue: false,
            autoClose: true,
            calendar: { persian: { locale: 'fa' } },
            navigator: { enabled: true, scroll: { enabled: true } },
            toolbox: {
                enabled: true,
                calendarSwitch: { enabled: false },
                todayButton: { enabled: true, text: { fa: 'امروز' } },
                submitButton: { enabled: true, text: { fa: 'تایید' } }
            }
        });
    });

    // Auto-hide alerts
    setTimeout(() => {
        document.querySelectorAll('.alert-auto-hide').forEach(alert => {
            alert.style.transition = 'opacity 0.5s';
            alert.style.opacity = '0';
            setTimeout(() => alert.remove(), 500);
        });
    }, 5000);
</script>

<script>
    /**
     * نمایش Toast — نوع: success / error / warning / info
     */
    function showToast(message, type = 'info') {
        const container = document.getElementById('toast-container');

        // رنگ و آیکون بر اساس نوع پیام
        const styles = {
            success: { bg: 'bg-green-500', icon: '✅' },
            error: { bg: 'bg-red-500', icon: '❌' },
            warning: { bg: 'bg-yellow-500', icon: '⚠️' },
            info: { bg: 'bg-blue-500', icon: 'ℹ️' },
        };

        const toast = document.createElement('div');
        toast.className = `${styles[type].bg} text-white px-4 py-2 rounded-lg shadow-lg flex items-center gap-3 animate-toast-slide rtl`;
        toast.innerHTML = `<span class="text-lg">${styles[type].icon}</span><span class="text-sm font-medium">${message}</span>`;

        container.appendChild(toast);

        // حذف تدریجی Toast بعد از 4 ثانیه
        setTimeout(() => {
            toast.style.transition = 'opacity 0.6s, transform 0.6s';
            toast.style.opacity = '0';
            toast.style.transform = 'translateX(-30px)';
            setTimeout(() => toast.remove(), 600);
        }, 4000);
    }

    // نمایش خودکار براساس session‌های لاراول
    @if(session('success'))
    showToast("{{ session('success') }}", 'success');
    @endif

    @if(session('error'))
    showToast("{{ session('error') }}", 'error');
    @endif

    @if(session('warning'))
    showToast("{{ session('warning') }}", 'warning');
    @endif

    @if(session('info'))
    showToast("{{ session('info') }}", 'info');
    @endif

    @if($errors->any())
    showToast("{{ implode('، ', $errors->all()) }}", 'error');
    @endif
</script>


@stack('scripts')
</body>
</html>

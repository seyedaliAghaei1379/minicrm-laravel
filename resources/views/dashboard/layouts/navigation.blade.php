<nav dir="rtl" class="bg-white dark:bg-gray-800 border-b border-gray-100 dark:border-gray-700">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex justify-between h-16">

            <!-- منوی سمت راست -->
            <div class="flex items-center space-x-4 rtl:space-x-reverse">

                <a href="{{ route('dashboard') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    داشبورد
                </a>

                <a href="{{ route('products.index') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    محصولات
                </a>

                <a href="{{ route('orders.index') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    سفارشات
                </a>

                <a href="{{ route('customers.index') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    مشتریان
                </a>

                <a href="{{ route('suppliers.index') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    تامین‌کنندگان
                </a>

                <a href="{{ route('expenses.index') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    هزینه‌ها
                </a>

                <a href="{{ route('inventories.index') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    انبار
                </a>

                <a href="{{ route('users.index') }}"
                   class="text-gray-900 dark:text-gray-100 px-3 py-2 rounded-md text-sm font-medium hover:bg-gray-200 dark:hover:bg-gray-700">
                    کاربران
                </a>
            </div>

            <!-- منوی سمت چپ -->
            <div class="flex items-center">
                <!-- نام کاربر و خروج -->
                @auth
                    <span class="text-gray-700 dark:text-gray-300 text-sm me-4">
                        {{ Auth::user()->name }}
                    </span>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="text-red-500 hover:text-red-700 text-sm font-medium">
                            خروج
                        </button>
                    </form>
                @endauth
            </div>

        </div>
    </div>
</nav>

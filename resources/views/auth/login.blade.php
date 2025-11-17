{{-- resources/views/auth/login.blade.php --}}
<x-guest-layout>
    <style>
        html, body {
            height: 100%;
            margin: 0;
            overflow: hidden;
        }




    </style>



    {{-- محتوای صفحه لاگین --}}
    <div dir="rtl" class="relative z-10 w-full max-w-md mx-auto px-6 py-8 bg-white/5 backdrop-blur-sm rounded-xl border border-white/20 text-white shadow-lg">

        <h1 class="text-3xl font-bold mb-2 text-center drop-shadow-lg">ورود به MiniCRM</h1>
        <p class="text-sm text-white/80 mb-6 text-center">برای دسترسی به داشبورد خود، اطلاعات ورودتان را وارد کنید</p>

        <!-- Session Status -->
        <x-auth-session-status class="mb-4 text-center text-green-300" :status="session('status')" />

        <form method="POST" action="{{ route('login') }}" class="space-y-5 ">
            @csrf

            <!-- آدرس ایمیل -->
            <div>
                <x-input-label for="email" :value="__('ایمیل')" class="text-white" />
                <x-text-input id="email"
                              class="block mt-1 w-full rounded-md bg-white/15 border-white/30 text-white placeholder-white/40 focus:ring-orange-300"
                              type="email" name="email" :value="old('email')" required autofocus autocomplete="username" />
                <x-input-error :messages="$errors->get('email')" class="mt-2 text-red-300" />
            </div>

            <!-- رمز عبور -->
            <div>
                <x-input-label for="password" :value="__('رمز عبور')" class="text-white" />
                <x-text-input id="password"
                              class="block mt-1 w-full rounded-md bg-white/15 border-white/30 text-white placeholder-white/40 focus:ring-orange-300"
                              type="password" name="password" required autocomplete="current-password" />
                <x-input-error :messages="$errors->get('password')" class="mt-2 text-red-300" />
            </div>

            <!-- مرا به خاطر بسپار -->
            <div class="flex items-center justify-between">
                <label for="remember_me" class="inline-flex items-center text-sm text-white/85">
                    <input id="remember_me" type="checkbox"
                           class="rounded border-gray-400 text-orange-500 focus:ring-orange-500"
                           name="remember">
                    <span class="mr-2">مرا به خاطر بسپار</span>
                </label>
            </div>

            <!-- دکمه ورود -->
            <div class="flex justify-center">
                <x-primary-button class="mt-4 w-full justify-center text-center py-2 bg-white/20 hover:bg-white/30 border border-white/30 rounded-full text-white font-semibold transition">
                    {{ __('ورود') }}
                </x-primary-button>
            </div>
        </form>
    </div>

    {{-- فوتر --}}
    <footer class="absolute bottom-4 w-full text-center text-xs text-white/70 select-none">
        © MiniCRM {{ date('Y') }}
    </footer>
</x-guest-layout>

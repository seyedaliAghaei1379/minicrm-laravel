{{-- resources/views/welcome.blade.php --}}
    <!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>صفحه اصلی MiniCRM</title>
    <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">

    <!-- Tailwind CSS -->
    <script src="{{ asset('scripts/tailwindcss.js') }}"></script>

    <style>
        html, body {
            height: 100%;
            margin: 0;
            overflow: hidden; /* بدون اسکرول */
        }

        .animated-bg {
            position: absolute;
            inset: 0;
            background: linear-gradient(-45deg, #ff750f, #8c051c, #191400, #ffa94d);
            background-size: 400% 400%;
            background-position: 0% 50%;
            z-index: -1;
            filter: brightness(1.05);
        }
    </style>
</head>

<body class="flex flex-col items-center justify-center text-center text-white font-sans relative">

{{-- پس‌زمینه متحرک زیبا --}}
<div class="animated-bg"></div>

{{-- محتوای صفحه --}}
<main class="relative z-10">
    <h1 class="text-4xl font-bold mb-2 drop-shadow-lg">MiniCRM</h1>
    <p class="text-sm text-white/90 mb-8">مدیریت هوشمند کسب‌وکار و انبار بر پایه FIFO</p>

    @if (Route::has('login'))
        <div class="flex justify-center space-x-4 rtl:space-x-reverse">
            @auth
                <a href="{{ url('/dashboard') }}"
                   class="px-8 py-2 rounded-full bg-white/10 border border-white/30 text-white hover:bg-white/20 transition">
                    ورود به داشبورد
                </a>
            @else
                <a href="{{ route('login') }}"
                   class="px-8 py-2 rounded-full bg-white/10 border border-white/30 text-white hover:bg-white/20 transition">
                    ورود به حساب کاربری
                </a>
            @endauth
        </div>
    @endif
</main>

{{-- فوتر مینیمال --}}
<footer class="absolute bottom-4 text-xs text-white/70 select-none">
    © MiniCRM {{ date('Y') }}
</footer>
</body>
</html>

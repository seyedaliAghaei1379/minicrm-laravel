<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <link rel="stylesheet" href="{{ asset('css/fonts.css') }}">
        <script src="{{ asset('scripts/tailwindcss.js') }}"></script>

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
        <style>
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
    <body class="">
    {{-- پس‌زمینه انیمیشنی --}}
    <div class="animated-bg"></div>
        <div class="min-h-screen flex flex-col justify-center items-center ">
                {{ $slot }}
        </div>
    </body>
</html>

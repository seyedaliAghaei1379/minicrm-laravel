<!DOCTYPE html>
{{--<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">--}}
<html  lang="{{ str_replace('_', '-', app()->getLocale()) }}" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>{{ config('app.name', 'Laravel') }}</title>

    <!-- Scripts -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="font-sans antialiased">
<div class="min-h-screen bg-gray-100 dark:bg-gray-900">
    @include('dashboard.layouts.navigation')

    <!-- Page Heading -->
    @isset($header)
        <header class="bg-white dark:bg-gray-800 shadow">
            <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                {{ $header }}
            </div>
        </header>
    @endisset

    <!-- Page Content -->
    <main>
        {{ $slot }}
        @if(session('success'))
            <div class="mb-4 bg-green-50 border-r-4 border-green-500 text-green-700 p-3 rounded-lg shadow-sm alert-auto-hide">
                <!-- محتوای alert -->
            </div>
        @endif

        @if(session('error'))
            <div class="mb-4 bg-red-50 border-r-4 border-red-500 text-red-700 p-3 rounded-lg shadow-sm alert-auto-hide">
                <!-- محتوای alert -->
            </div>
        @endif

        @if($errors->any())
            <div class="mb-4 bg-red-50 border-r-4 border-red-500 text-red-700 p-3 rounded-lg shadow-sm alert-auto-hide">
                <!-- محتوای errors -->
            </div>
        @endif
    </main>
</div>
</body>
</html>

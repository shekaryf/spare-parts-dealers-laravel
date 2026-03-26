<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'نمایندگان قطعات یدکی') }} - @yield('title', 'خوش آمدید')</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>body, * { font-family: 'Vazirmatn', Tahoma, sans-serif !important; }</style>
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen flex items-center justify-center" dir="rtl">
    <div class="w-full max-w-md">
        <div class="text-center mb-6">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-blue-600">🔧 نمایندگان قطعات یدکی</a>
        </div>
        @yield('content')
    </div>
    @livewireScripts
    @stack('scripts')
</body>
</html>

<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ config('app.name', 'نمایندگان قطعات یدکی') }} - @yield('title', 'خانه')</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>body, * { font-family: 'Vazirmatn', Tahoma, sans-serif !important; }</style>
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen" dir="rtl">
    <nav class="bg-white shadow-md" dir="rtl">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <a href="{{ route('home') }}" class="text-xl font-bold text-blue-600 ml-4">
                        🔧 نمایندگان قطعات یدکی
                    </a>
                    <div class="hidden sm:mr-8 sm:flex sm:gap-4">
                        <a href="{{ route('home') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">خانه</a>
                        <a href="{{ route('dealers.map') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">نقشه نمایندگان</a>
                    </div>
                </div>
                <div class="flex items-center gap-4">
                    @auth
                        @if(auth()->user()->isAdmin())
                            <a href="{{ route('admin.dashboard') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">پنل مدیریت</a>
                        @elseif(auth()->user()->isDealer())
                            <a href="{{ route('dealer.dashboard') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">داشبورد</a>
                        @endif
                        <form method="POST" action="{{ route('logout') }}" class="inline">
                            @csrf
                            <button type="submit" class="px-3 py-2 text-sm font-medium text-red-600 hover:text-red-800">خروج</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="px-3 py-2 text-sm font-medium text-gray-700 hover:text-blue-600">ورود</a>
                        <a href="{{ route('dealer.register') }}" class="px-4 py-2 bg-blue-600 text-white text-sm font-medium rounded-lg hover:bg-blue-700">ثبت‌نام نمایندگی</a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative" role="alert">
                {{ session('success') }}
            </div>
        </div>
    @endif

    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 mt-4">
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded relative" role="alert">
                {{ session('error') }}
            </div>
        </div>
    @endif

    <main>
        @yield('content')
    </main>

    <footer class="bg-white border-t mt-12 py-6">
        <div class="max-w-7xl mx-auto px-4 text-center text-gray-500 text-sm">
            &copy; {{ date('Y') }} نمایندگان قطعات یدکی. تمامی حقوق محفوظ است.
        </div>
    </footer>

    @livewireScripts
    @stack('scripts')
</body>
</html>

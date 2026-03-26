<!DOCTYPE html>
<html lang="fa" dir="rtl">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>مدیریت - @yield('title', 'داشبورد')</title>
    <link href="https://cdn.jsdelivr.net/gh/rastikerdar/vazirmatn@v33.003/Vazirmatn-font-face.css" rel="stylesheet" type="text/css" />
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
    <style>body, * { font-family: 'Vazirmatn', Tahoma, sans-serif !important; }</style>
    @stack('styles')
</head>
<body class="bg-gray-100 min-h-screen" dir="rtl">
    <div class="flex">
        <!-- Sidebar -->
        <aside class="w-64 min-h-screen bg-gray-800 text-white" dir="rtl">
            <div class="p-4">
                <h2 class="text-lg font-bold">🔧 پنل مدیریت</h2>
            </div>
            <nav class="mt-4">
                <a href="{{ route('admin.dashboard') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.dashboard') ? 'bg-gray-700 text-white' : '' }}" dir="rtl">
                    📊 داشبورد
                </a>
                <a href="{{ route('admin.dealers') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white {{ request()->routeIs('admin.dealers') ? 'bg-gray-700 text-white' : '' }}" dir="rtl">
                    🏪 مدیریت نمایندگان
                </a>
                <hr class="border-gray-700 my-4">
                <a href="{{ route('home') }}" class="block px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white">
                    🌐 مشاهده سایت
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="w-full text-left block px-4 py-3 text-gray-300 hover:bg-gray-700 hover:text-white">
                        🚪 خروج
                    </button>
                </form>
            </nav>
        </aside>

        <!-- Main Content -->
        <div class="flex-1">
            <header class="bg-white shadow px-6 py-4">
                <h1 class="text-xl font-semibold text-gray-800">@yield('title', 'داشبورد')</h1>
            </header>

            @if(session('success'))
                <div class="mx-6 mt-4">
                    <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded relative">
                        {{ session('success') }}
                    </div>
                </div>
            @endif

            <main class="p-6">
                @yield('content')
            </main>
        </div>
    </div>

    @livewireScripts
    @stack('scripts')
</body>
</html>

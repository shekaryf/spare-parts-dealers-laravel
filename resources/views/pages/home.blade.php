@extends('layouts.app')
@section('title', 'خانه')

@section('content')
<div class="relative bg-blue-600 text-white">
    <div class="max-w-7xl mx-auto px-4 py-24 text-center">
        <h1 class="text-4xl md:text-5xl font-bold mb-4">نزدیک‌ترین نمایندگان قطعات یدکی را پیدا کنید</h1>
        <p class="text-xl mb-8 text-blue-100">نمایندگان مجاز قطعات یدکی را روی نقشه تعاملی مشاهده کنید. نزدیک‌ترین نماینده به موقعیت شما را فوراً پیدا کنید.</p>
        <div class="flex justify-center space-x-4">
            <a href="{{ route('dealers.map') }}" class="bg-white text-blue-600 px-8 py-3 rounded-lg font-semibold hover:bg-gray-100 transition ml-4">
                🗺️ نقشه نمایندگان
            </a>
            @guest
                <a href="{{ route('dealer.register') }}" class="border-2 border-white text-white px-8 py-3 rounded-lg font-semibold hover:bg-white hover:text-blue-600 transition">
                    🏪 ثبت‌نام نمایندگی
                </a>
            @endguest
        </div>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 py-16">
    <div class="grid md:grid-cols-3 gap-8">
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl mb-4">📍</div>
            <h3 class="text-xl font-semibold mb-2">نزدیک‌ترین نمایندگان</h3>
            <p class="text-gray-600">موقعیت شما به صورت خودکار شناسایی شده و نزدیک‌ترین نمایندگان قطعات یدکی نمایش داده می‌شوند.</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl mb-4">🗺️</div>
            <h3 class="text-xl font-semibold mb-2">نقشه تعاملی</h3>
            <p class="text-gray-600">نمایندگان را روی نقشه تعاملی تمام‌صفحه مبتنی بر OpenStreetMap مرور کنید.</p>
        </div>
        <div class="bg-white rounded-lg shadow-md p-6 text-center">
            <div class="text-4xl mb-4">✅</div>
            <h3 class="text-xl font-semibold mb-2">نمایندگان تأیید شده</h3>
            <p class="text-gray-600">تمامی نمایندگان قبل از نمایش روی نقشه توسط تیم مدیریت بررسی و تأیید می‌شوند.</p>
        </div>
    </div>

    <div class="text-center mt-12">
        <p class="text-gray-600 text-lg">
            در حال حاضر <span class="font-bold text-blue-600">{{ $approvedCount }}</span> نماینده تأیید شده روی نقشه وجود دارد.
        </p>
    </div>
</div>
@endsection

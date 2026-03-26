@extends('layouts.admin')
@section('title', 'داشبورد مدیریت')

@section('content')
<div class="grid md:grid-cols-4 gap-6 mb-8">
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-3xl font-bold text-blue-600">{{ $totalDealers }}</div>
        <div class="text-gray-600 mt-1">کل نمایندگان</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-3xl font-bold text-green-600">{{ $approvedDealers }}</div>
        <div class="text-gray-600 mt-1">تأیید شده</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-3xl font-bold text-yellow-600">{{ $pendingDealers }}</div>
        <div class="text-gray-600 mt-1">در انتظار تأیید</div>
    </div>
    <div class="bg-white rounded-lg shadow p-6">
        <div class="text-3xl font-bold text-red-600">{{ $rejectedDealers }}</div>
        <div class="text-gray-600 mt-1">رد شده</div>
    </div>
</div>

<div class="bg-white rounded-lg shadow p-6">
    <h2 class="text-lg font-semibold mb-4">دسترسی سریع</h2>
    <div class="flex space-x-4">
        <a href="{{ route('admin.dealers') }}" class="bg-blue-600 text-white px-4 py-2 rounded-lg hover:bg-blue-700 ml-4">
            مدیریت نمایندگان
        </a>
        <a href="{{ route('dealers.map') }}" class="bg-green-600 text-white px-4 py-2 rounded-lg hover:bg-green-700 ml-4">
            مشاهده نقشه عمومی
        </a>
    </div>
</div>
@endsection

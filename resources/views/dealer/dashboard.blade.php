@extends('layouts.app')
@section('title', 'داشبورد نمایندگی')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <h2 class="text-2xl font-bold mb-6">داشبورد نمایندگی</h2>

    @if($dealer)
        <div class="bg-white rounded-lg shadow-md p-6 mb-6">
            <div class="flex items-center justify-between mb-4">
                <h3 class="text-lg font-semibold">وضعیت حساب</h3>
                @if($dealer->status === 'approved')
                    <span class="px-3 py-1 bg-green-100 text-green-800 rounded-full text-sm font-medium">✅ تأیید شده</span>
                @elseif($dealer->status === 'pending')
                    <span class="px-3 py-1 bg-yellow-100 text-yellow-800 rounded-full text-sm font-medium">⏳ در انتظار تأیید</span>
                @else
                    <span class="px-3 py-1 bg-red-100 text-red-800 rounded-full text-sm font-medium">❌ رد شده</span>
                @endif
            </div>
            @if($dealer->status === 'pending')
                <p class="text-gray-600">حساب شما در حال بررسی است. پس از تأیید توسط مدیر، روی نقشه نمایش داده خواهید شد.</p>
            @elseif($dealer->status === 'rejected')
                <p class="text-gray-600">حساب شما تأیید نشد. لطفاً برای اطلاعات بیشتر با مدیر تماس بگیرید.</p>
            @endif
        </div>

        <div class="bg-white rounded-lg shadow-md p-6">
            <h3 class="text-lg font-semibold mb-4">ویرایش اطلاعات فروشگاه</h3>
            <livewire:dealer-profile-edit />
        </div>
    @else
        <div class="bg-yellow-100 border border-yellow-400 text-yellow-700 px-4 py-3 rounded">
            شما هنوز پروفایل نمایندگی خود را تنظیم نکرده‌اید. لطفاً با پشتیبانی تماس بگیرید.
        </div>
    @endif
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
@endpush

@extends('layouts.app')
@section('title', $dealer->shop_name . ' - جزئیات نمایندگی')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<style>
    #dealer-detail-map { height: 400px; width: 100%; border-radius: 0.5rem; }
</style>
@endpush

@section('content')
<div class="max-w-4xl mx-auto py-8 px-4">
    <a href="{{ route('dealers.map') }}" class="text-blue-600 hover:underline mb-4 inline-block">→ بازگشت به نقشه</a>

    <div class="bg-white rounded-lg shadow-md overflow-hidden">
        <div class="p-6">
            <div class="flex items-start gap-6">
                @if($dealer->logo)
                    <img src="{{ $dealer->logo_url }}" alt="{{ $dealer->shop_name }}"
                        class="w-24 h-24 rounded-lg object-cover">
                @else
                    <div class="w-24 h-24 bg-gray-200 rounded-lg flex items-center justify-center text-3xl">🏪</div>
                @endif
                <div class="flex-1">
                    <h1 class="text-2xl font-bold text-gray-900">{{ $dealer->shop_name }}</h1>
                    <p class="text-gray-600 mt-1">مالک: {{ $dealer->user->name }}</p>
                </div>
            </div>

            <div class="grid md:grid-cols-2 gap-6 mt-6">
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">اطلاعات تماس</h3>
                    <div class="space-y-2 text-gray-600">
                        <p>📞 <strong>تلفن:</strong> {{ $dealer->phone }}</p>
                        <p>📍 <strong>شهر:</strong> {{ $dealer->city }}، {{ $dealer->province }}</p>
                        <p>🏠 <strong>آدرس:</strong> {{ $dealer->address }}</p>
                    </div>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-800 mb-2">موقعیت روی نقشه</h3>
                    <div id="dealer-detail-map"></div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const lat = {{ $dealer->latitude }};
    const lng = {{ $dealer->longitude }};

    const map = L.map('dealer-detail-map').setView([lat, lng], 15);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
    }).addTo(map);

    L.marker([lat, lng])
        .addTo(map)
        .bindPopup('<strong>{{ $dealer->shop_name }}</strong><br>{{ $dealer->address }}')
        .openPopup();
});
</script>
@endpush

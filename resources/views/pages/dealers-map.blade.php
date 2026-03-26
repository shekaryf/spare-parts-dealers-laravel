@extends('layouts.app')
@section('title', 'نقشه نمایندگان')

@push('styles')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet.markercluster@1.5.3/dist/MarkerCluster.Default.css" />
<style>
    #dealers-map { height: calc(100vh - 200px); min-height: 500px; width: 100%; }
</style>
@endpush

@section('content')
<div class="max-w-full mx-auto">
    <!-- Search Bar -->
    <div class="bg-white shadow px-4 py-3">
        <div class="max-w-7xl mx-auto flex flex-wrap items-center gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" id="citySearch" placeholder="جستجو بر اساس شهر..."
                    class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl">
            </div>
            <button id="searchBtn" class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
                🔍 جستجو
            </button>
            <button id="locateBtn" class="bg-green-600 text-white px-6 py-2 rounded-lg hover:bg-green-700">
                📍 نزدیک من
            </button>
            <span id="dealerCount" class="text-sm text-gray-600"></span>
        </div>
    </div>

    <!-- Map -->
    <div id="dealers-map"></div>

    <!-- Nearest Dealers List -->
    <div class="max-w-7xl mx-auto px-4 py-6">
        <h3 class="text-lg font-semibold mb-4">📍 نزدیک‌ترین نمایندگان</h3>
        <div id="nearestList" class="grid md:grid-cols-5 gap-4">
            <p class="text-gray-500 col-span-5">روی دکمه «نزدیک من» کلیک کنید تا نمایندگان نزدیک شما نمایش داده شوند.</p>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet.markercluster@1.5.3/dist/leaflet.markercluster.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const map = L.map('dealers-map').setView([32.4279, 53.6880], 6);

    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
        attribution: '&copy; OpenStreetMap contributors',
        maxZoom: 19,
    }).addTo(map);

    const markers = L.markerClusterGroup();
    let userMarker = null;

    const userIcon = L.divIcon({
        html: '<div style="background:#3b82f6;width:16px;height:16px;border-radius:50%;border:3px solid white;box-shadow:0 0 6px rgba(0,0,0,0.3)"></div>',
        iconSize: [16, 16],
        className: ''
    });

    function loadDealers(lat = null, lng = null, radius = 50) {
        let url = '/api/dealers';
        if (lat && lng) {
            url = `/api/dealers/nearby?lat=${lat}&lng=${lng}&radius=${radius}`;
        }

        fetch(url)
            .then(res => res.json())
            .then(dealers => {
        markers.clearLayers();
                document.getElementById('dealerCount').textContent = `${dealers.length} نماینده یافت شد`;

                dealers.forEach((dealer, index) => {
                    const marker = L.marker([dealer.latitude, dealer.longitude]);
                    const distance = dealer.distance ? `<br><strong>${dealer.distance.toFixed(1)} کیلومتر فاصله</strong>` : '';
                    const isNearest = index < 5 && dealer.distance;

                    marker.bindPopup(`
                        <div style="min-width:200px">
                            <h3 style="font-weight:bold;font-size:16px;margin:0 0 8px">${dealer.shop_name}</h3>
                            <p style="margin:4px 0">📞 تلفن: ${dealer.phone}</p>
                            <p style="margin:4px 0">📍 شهر: ${dealer.city}</p>
                            <p style="margin:4px 0">آدرس: ${dealer.address}</p>
                            ${distance}
                            <br><a href="/dealers/${dealer.id}" style="color:#2563eb;text-decoration:underline">مشاهده جزئیات</a>
                        </div>
                    `);

                    if (isNearest) {
                        marker.setIcon(L.divIcon({
                            html: '<div style="background:#ef4444;width:14px;height:14px;border-radius:50%;border:2px solid white;box-shadow:0 0 6px rgba(0,0,0,0.3)"></div>',
                            iconSize: [14, 14],
                            className: ''
                        }));
                    }

                    markers.addLayer(marker);
                });

                map.addLayer(markers);

                // Update nearest list
                const nearestList = document.getElementById('nearestList');
                const top5 = dealers.slice(0, 5);
                if (top5.length > 0) {
                    nearestList.innerHTML = top5.map(d => `
                        <div class="bg-white rounded-lg shadow p-4">
                            <h4 class="font-semibold text-blue-600">${d.shop_name}</h4>
                            <p class="text-sm text-gray-600 mt-1">📞 تلفن: ${d.phone}</p>
                            <p class="text-sm text-gray-600">📍 شهر: ${d.city}</p>
                            ${d.distance ? `<p class="text-sm font-semibold text-green-600 mt-1">${d.distance.toFixed(1)} کیلومتر فاصله</p>` : ''}
                            <a href="/dealers/${d.id}" class="text-sm text-blue-600 hover:underline mt-2 block">مشاهده جزئیات ←</a>
                        </div>
                    `).join('');
                }
            });
    }

    // Locate user
    function locateUser() {
        if (!navigator.geolocation) {
            alert('مرورگر شما از موقعیت‌یابی پشتیبانی نمی‌کند.');
            return;
        }

        navigator.geolocation.getCurrentPosition(
            function (position) {
                const lat = position.coords.latitude;
                const lng = position.coords.longitude;

                if (userMarker) map.removeLayer(userMarker);
                userMarker = L.marker([lat, lng], { icon: userIcon })
                    .addTo(map)
                    .bindPopup('📍 موقعیت شما')
                    .openPopup();

                map.setView([lat, lng], 11);
                loadDealers(lat, lng, 100);
            },
            function () {
                alert('دریافت موقعیت شما امکان‌پذیر نیست. همه نمایندگان نمایش داده می‌شوند.');
                loadDealers();
            }
        );
    }

    // Search by city
    document.getElementById('searchBtn').addEventListener('click', function () {
        const city = document.getElementById('citySearch').value.trim();
        if (city) {
            fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(city)}`)
                .then(res => res.json())
                .then(results => {
                    if (results.length > 0) {
                        const lat = parseFloat(results[0].lat);
                        const lng = parseFloat(results[0].lon);
                        map.setView([lat, lng], 11);
                        loadDealers(lat, lng, 100);
                    } else {
                        alert('شهر مورد نظر یافت نشد.');
                    }
                });
        }
    });

    document.getElementById('citySearch').addEventListener('keypress', function(e) {
        if (e.key === 'Enter') document.getElementById('searchBtn').click();
    });

    document.getElementById('locateBtn').addEventListener('click', locateUser);

    // Auto-detect on load
    locateUser();
});
</script>
@endpush

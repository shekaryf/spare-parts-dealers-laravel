<div>
    <div id="map-picker" style="height: 300px; border-radius: 0.5rem;" wire:ignore></div>
    <div class="grid grid-cols-2 gap-4 mt-2">
        <div>
            <label class="text-sm text-gray-600">عرض جغرافیایی</label>
            <input type="text" wire:model.live="latitude" readonly
                class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-left" dir="ltr">
        </div>
        <div>
            <label class="text-sm text-gray-600">طول جغرافیایی</label>
            <input type="text" wire:model.live="longitude" readonly
                class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-left" dir="ltr">
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const initLat = @js($latitude) || 32.4279;
            const initLng = @js($longitude) || 53.6880;
            const zoom = @js($latitude) ? 14 : 6;

            const map = L.map('map-picker').setView([initLat, initLng], zoom);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap',
            }).addTo(map);

            let marker = null;
            if (@js($latitude)) {
                marker = L.marker([initLat, initLng], { draggable: true }).addTo(map);
            }

            map.on('click', function (e) {
                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng, { draggable: true }).addTo(map);
                }
                @this.set('latitude', e.latlng.lat.toFixed(7));
                @this.set('longitude', e.latlng.lng.toFixed(7));
            });
        });
    </script>
</div>

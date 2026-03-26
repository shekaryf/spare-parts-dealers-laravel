<div>
    <form wire:submit="register" class="bg-white rounded-lg shadow-md p-6">
        @if(session('success'))
            <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                {{ session('success') }}
            </div>
        @endif

        <div class="grid md:grid-cols-2 gap-4">
            <!-- Personal Info -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">نام و نام خانوادگی *</label>
                <input type="text" wire:model="name"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl">
                @error('name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">ایمیل *</label>
                <input type="email" wire:model="email"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-left" dir="ltr">
                @error('email') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">رمز عبور *</label>
                <input type="password" wire:model="password"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-left" dir="ltr">
                @error('password') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">تکرار رمز عبور *</label>
                <input type="password" wire:model="password_confirmation"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-left" dir="ltr">
            </div>

            <!-- Shop Info -->
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">نام فروشگاه *</label>
                <input type="text" wire:model="shop_name"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl">
                @error('shop_name') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">تلفن *</label>
                <input type="text" wire:model="phone"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-left" dir="ltr">
                @error('phone') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">استان *</label>
                <input type="text" wire:model="province"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl">
                @error('province') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">شهر *</label>
                <input type="text" wire:model="city"
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl">
                @error('city') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            </div>
        </div>

        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">آدرس *</label>
            <textarea wire:model="address" rows="2"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl"></textarea>
            @error('address') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
        </div>

        <!-- Logo Upload -->
        <div class="mt-4">
            <label class="block text-sm font-medium text-gray-700 mb-1">لوگوی فروشگاه</label>
            <input type="file" wire:model="logo"
                class="w-full px-3 py-2 border border-gray-300 rounded-lg">
            @error('logo') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            @if($logo)
                <img src="{{ $logo->temporaryUrl() }}" class="mt-2 w-20 h-20 rounded object-cover">
            @endif
        </div>

        <!-- Map Picker -->
        <div class="mt-6">
            <label class="block text-sm font-medium text-gray-700 mb-2">انتخاب موقعیت روی نقشه *</label>
            <p class="text-sm text-gray-500 mb-2">روی نقشه کلیک کنید تا موقعیت فروشگاه خود را مشخص کنید.</p>
            <div id="register-map" style="height: 400px; border-radius: 0.5rem;" wire:ignore></div>
            @error('latitude') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror
            @error('longitude') <span class="text-red-500 text-sm">{{ $message }}</span> @enderror

            <div class="grid grid-cols-2 gap-4 mt-2">
                <div>
                    <label class="text-sm text-gray-600">عرض جغرافیایی</label>
                    <input type="text" wire:model="latitude" readonly
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-left" dir="ltr">
                </div>
                <div>
                    <label class="text-sm text-gray-600">طول جغرافیایی</label>
                    <input type="text" wire:model="longitude" readonly
                        class="w-full px-3 py-2 border border-gray-200 rounded-lg bg-gray-50 text-sm text-left" dir="ltr">
                </div>
            </div>
        </div>

        <button type="submit" class="mt-6 w-full bg-blue-600 text-white py-3 px-4 rounded-lg hover:bg-blue-700 font-medium">
            ثبت‌نام نمایندگی
        </button>
    </form>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const map = L.map('register-map').setView([32.4279, 53.6880], 6);
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
            }).addTo(map);

            let marker = null;

            map.on('click', function (e) {
                const lat = e.latlng.lat.toFixed(7);
                const lng = e.latlng.lng.toFixed(7);

                if (marker) {
                    marker.setLatLng(e.latlng);
                } else {
                    marker = L.marker(e.latlng, { draggable: true }).addTo(map);
                    marker.on('dragend', function (event) {
                        const pos = event.target.getLatLng();
                        @this.set('latitude', pos.lat.toFixed(7));
                        @this.set('longitude', pos.lng.toFixed(7));
                    });
                }

                @this.set('latitude', lat);
                @this.set('longitude', lng);
            });
        });
    </script>
</div>

<div>
    <div class="mb-4 flex gap-4">
        <input type="text" wire:model="citySearch" wire:keydown.enter="searchByCity"
            placeholder="جستجو بر اساس شهر..."
            class="flex-1 px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl">
        <button wire:click="searchByCity"
            class="bg-blue-600 text-white px-6 py-2 rounded-lg hover:bg-blue-700">
            جستجو
        </button>
    </div>

    @if(count($dealers) > 0)
        <div class="grid md:grid-cols-3 gap-4">
            @foreach($dealers as $dealer)
                <div class="bg-white rounded-lg shadow p-4">
                    <h4 class="font-semibold">{{ $dealer['shop_name'] }}</h4>
                    <p class="text-sm text-gray-600">📞 تلفن: {{ $dealer['phone'] }}</p>
                    <p class="text-sm text-gray-600">📍 شهر: {{ $dealer['city'] }}</p>
                    <a href="/dealers/{{ $dealer['id'] }}" class="text-sm text-blue-600 hover:underline">مشاهده جزئیات</a>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div>
    @if(session('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
            {{ session('success') }}
        </div>
    @endif

    <!-- Filters -->
    <div class="bg-white rounded-lg shadow p-4 mb-4">
        <div class="flex flex-wrap gap-4">
            <div class="flex-1 min-w-[200px]">
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="جستجو بر اساس نام، فروشگاه، شهر، تلفن..."
                    class="w-full px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500 text-right" dir="rtl">
            </div>
            <div>
                <select wire:model.live="statusFilter"
                    class="px-3 py-2 border border-gray-300 rounded-lg focus:ring-blue-500 focus:border-blue-500">
                    <option value="">همه وضعیت‌ها</option>
                    <option value="pending">در انتظار تأیید</option>
                    <option value="approved">تأیید شده</option>
                    <option value="rejected">رد شده</option>
                </select>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="bg-white rounded-lg shadow overflow-x-auto">
        <table class="w-full text-left">
            <thead class="bg-gray-50 text-right">
                <tr>
                    <th class="px-4 py-3 text-sm font-semibold text-gray-600">نام فروشگاه</th>
                    <th class="px-4 py-3 text-sm font-semibold text-gray-600">مالک</th>
                    <th class="px-4 py-3 text-sm font-semibold text-gray-600">شهر</th>
                    <th class="px-4 py-3 text-sm font-semibold text-gray-600">تلفن</th>
                    <th class="px-4 py-3 text-sm font-semibold text-gray-600">وضعیت</th>
                    <th class="px-4 py-3 text-sm font-semibold text-gray-600">عملیات</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-gray-100">
                @forelse($dealers as $dealer)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                @if($dealer->logo)
                                    <img src="{{ asset('storage/logos/' . $dealer->logo) }}" class="w-10 h-10 rounded object-cover">
                                @else
                                    <div class="w-10 h-10 bg-gray-200 rounded flex items-center justify-center text-lg">🏪</div>
                                @endif
                                <span class="font-medium">{{ $dealer->shop_name }}</span>
                            </div>
                        </td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $dealer->user->name ?? 'نامشخص' }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $dealer->city }}</td>
                        <td class="px-4 py-3 text-sm text-gray-600">{{ $dealer->phone }}</td>
                        <td class="px-4 py-3">
                            @if($dealer->status === 'approved')
                                <span class="px-2 py-1 text-xs bg-green-100 text-green-800 rounded-full">تأیید شده</span>
                            @elseif($dealer->status === 'pending')
                                <span class="px-2 py-1 text-xs bg-yellow-100 text-yellow-800 rounded-full">در انتظار تأیید</span>
                            @else
                                <span class="px-2 py-1 text-xs bg-red-100 text-red-800 rounded-full">رد شده</span>
                            @endif
                        </td>
                        <td class="px-4 py-3">
                            <div class="flex space-x-2">
                                @if($dealer->status !== 'approved')
                                    <button wire:click="approve({{ $dealer->id }})"
                                        wire:confirm="آیا مطمئن هستید که می‌خواهید این نماینده را تأیید کنید؟"
                                        class="px-3 py-1 text-xs bg-green-600 text-white rounded hover:bg-green-700 ml-2">
                                        تأیید
                                    </button>
                                @endif
                                @if($dealer->status !== 'rejected')
                                    <button wire:click="reject({{ $dealer->id }})"
                                        wire:confirm="آیا مطمئن هستید که می‌خواهید این نماینده را رد کنید؟"
                                        class="px-3 py-1 text-xs bg-yellow-600 text-white rounded hover:bg-yellow-700 ml-2">
                                        رد
                                    </button>
                                @endif
                                <button wire:click="deleteDealer({{ $dealer->id }})"
                                    wire:confirm="آیا مطمئن هستید که می‌خواهید این نماینده را حذف کنید؟ این عمل قابل بازگشت نیست."
                                    class="px-3 py-1 text-xs bg-red-600 text-white rounded hover:bg-red-700">
                                    حذف
                                </button>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-8 text-center text-gray-500">نماینده‌ای یافت نشد.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    <div class="mt-4">
        {{ $dealers->links() }}
    </div>
</div>

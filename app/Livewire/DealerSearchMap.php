<?php

namespace App\Livewire;

use App\Models\Dealer;
use Livewire\Component;

class DealerSearchMap extends Component
{
    public string $citySearch = '';
    public array $dealers = [];
    public ?float $userLat = null;
    public ?float $userLng = null;

    public function searchByCity()
    {
        if (empty($this->citySearch)) {
            $this->dealers = [];
            return;
        }

        $this->dealers = Dealer::approved()
            ->where('city', 'like', "%{$this->citySearch}%")
            ->select(['id', 'shop_name', 'phone', 'city', 'address', 'latitude', 'longitude'])
            ->limit(50)
            ->get()
            ->toArray();
    }

    public function render()
    {
        return view('livewire.dealer-search-map');
    }
}

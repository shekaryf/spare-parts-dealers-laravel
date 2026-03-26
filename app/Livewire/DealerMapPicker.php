<?php

namespace App\Livewire;

use Livewire\Component;

class DealerMapPicker extends Component
{
    public ?float $latitude = null;
    public ?float $longitude = null;

    public function updatedLatitude($value)
    {
        $this->dispatch('location-updated', latitude: $this->latitude, longitude: $this->longitude);
    }

    public function updatedLongitude($value)
    {
        $this->dispatch('location-updated', latitude: $this->latitude, longitude: $this->longitude);
    }

    public function render()
    {
        return view('livewire.dealer-map-picker');
    }
}

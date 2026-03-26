<?php

namespace App\Livewire;

use Livewire\Component;
use Livewire\WithFileUploads;

class DealerProfileEdit extends Component
{
    use WithFileUploads;

    public string $shop_name = '';
    public string $phone = '';
    public string $province = '';
    public string $city = '';
    public string $address = '';
    public ?float $latitude = null;
    public ?float $longitude = null;
    public $logo = null;
    public ?string $currentLogo = null;

    public function mount()
    {
        $dealer = auth()->user()->dealer;

        if ($dealer) {
            $this->shop_name = $dealer->shop_name;
            $this->phone = $dealer->phone;
            $this->province = $dealer->province;
            $this->city = $dealer->city;
            $this->address = $dealer->address;
            $this->latitude = $dealer->latitude;
            $this->longitude = $dealer->longitude;
            $this->currentLogo = $dealer->logo;
        }
    }

    protected function rules(): array
    {
        return [
            'shop_name' => ['required', 'string', 'max:255'],
            'phone' => ['required', 'string', 'max:20'],
            'province' => ['required', 'string', 'max:255'],
            'city' => ['required', 'string', 'max:255'],
            'address' => ['required', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'logo' => ['nullable', 'image', 'mimes:jpeg,png,jpg,gif,svg', 'max:2048'],
        ];
    }

    protected function messages(): array
    {
        return [
            'shop_name.required' => 'وارد کردن نام فروشگاه الزامی است.',
            'phone.required' => 'وارد کردن شماره تلفن الزامی است.',
            'province.required' => 'وارد کردن استان الزامی است.',
            'city.required' => 'وارد کردن شهر الزامی است.',
            'address.required' => 'وارد کردن آدرس الزامی است.',
            'latitude.required' => 'لطفاً موقعیت فروشگاه را روی نقشه مشخص کنید.',
            'longitude.required' => 'لطفاً موقعیت فروشگاه را روی نقشه مشخص کنید.',
            'logo.image' => 'فایل انتخابی باید تصویر باشد.',
            'logo.max' => 'حجم لوگو نباید بیشتر از ۲ مگابایت باشد.',
        ];
    }

    public function update()
    {
        $this->validate();

        $dealer = auth()->user()->dealer;

        $data = [
            'shop_name' => $this->shop_name,
            'phone' => $this->phone,
            'province' => $this->province,
            'city' => $this->city,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
        ];

        if ($this->logo) {
            $logoPath = $this->logo->store('logos', 'public');
            $data['logo'] = basename($logoPath);
        }

        $dealer->update($data);

        session()->flash('success', 'پروفایل با موفقیت به‌روزرسانی شد.');
    }

    public function render()
    {
        return view('livewire.dealer-profile-edit');
    }
}

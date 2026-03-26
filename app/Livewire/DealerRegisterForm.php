<?php

namespace App\Livewire;

use App\Models\Dealer;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Livewire\Component;
use Livewire\WithFileUploads;

class DealerRegisterForm extends Component
{
    use WithFileUploads;

    public string $name = '';
    public string $email = '';
    public string $password = '';
    public string $password_confirmation = '';
    public string $shop_name = '';
    public string $phone = '';
    public string $province = '';
    public string $city = '';
    public string $address = '';
    public ?float $latitude = null;
    public ?float $longitude = null;
    public $logo = null;

    protected function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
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
            'name.required' => 'وارد کردن نام الزامی است.',
            'email.required' => 'وارد کردن ایمیل الزامی است.',
            'email.email' => 'لطفاً یک ایمیل معتبر وارد کنید.',
            'email.unique' => 'این ایمیل قبلاً ثبت شده است.',
            'password.required' => 'وارد کردن رمز عبور الزامی است.',
            'password.min' => 'رمز عبور باید حداقل ۸ کاراکتر باشد.',
            'password.confirmed' => 'تکرار رمز عبور مطابقت ندارد.',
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

    public function register()
    {
        $this->validate();

        $user = User::create([
            'name' => $this->name,
            'email' => $this->email,
            'password' => Hash::make($this->password),
            'role' => 'dealer',
        ]);

        $logoPath = null;
        if ($this->logo) {
            $logoPath = $this->logo->store('logos', 'public');
            $logoPath = basename($logoPath);
        }

        Dealer::create([
            'user_id' => $user->id,
            'shop_name' => $this->shop_name,
            'phone' => $this->phone,
            'province' => $this->province,
            'city' => $this->city,
            'address' => $this->address,
            'latitude' => $this->latitude,
            'longitude' => $this->longitude,
            'logo' => $logoPath,
            'status' => 'pending',
        ]);

        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            try {
                $user->assignRole('dealer');
            } catch (\Exception $e) {
                // Role may not exist yet
            }
        }

        auth()->login($user);

        return redirect()->route('dealer.dashboard')
            ->with('success', 'ثبت‌نام با موفقیت انجام شد! حساب شما در انتظار تأیید مدیر است.');
    }

    public function render()
    {
        return view('livewire.dealer-register-form');
    }
}

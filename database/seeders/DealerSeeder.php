<?php

namespace Database\Seeders;

use App\Models\Dealer;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DealerSeeder extends Seeder
{
    public function run(): void
    {
        $dealers = [
            [
                'name' => 'Ahmad Rezaei',
                'email' => 'ahmad@example.com',
                'shop_name' => 'Auto Parts Center',
                'phone' => '09123456789',
                'province' => 'Tehran',
                'city' => 'Tehran',
                'address' => 'Valiasr St, No. 125',
                'latitude' => 35.7219,
                'longitude' => 51.3347,
                'status' => 'approved',
            ],
            [
                'name' => 'Mohammad Karimi',
                'email' => 'mohammad@example.com',
                'shop_name' => 'Karimi Spare Parts',
                'phone' => '09129876543',
                'province' => 'Isfahan',
                'city' => 'Isfahan',
                'address' => 'Chahar Bagh Abbasi, No. 45',
                'latitude' => 32.6546,
                'longitude' => 51.6680,
                'status' => 'approved',
            ],
            [
                'name' => 'Ali Mohammadi',
                'email' => 'ali@example.com',
                'shop_name' => 'Mohammadi Auto Shop',
                'phone' => '09131234567',
                'province' => 'Fars',
                'city' => 'Shiraz',
                'address' => 'Zand Ave, No. 78',
                'latitude' => 29.5918,
                'longitude' => 52.5837,
                'status' => 'approved',
            ],
            [
                'name' => 'Hassan Hosseini',
                'email' => 'hassan@example.com',
                'shop_name' => 'Hosseini Parts',
                'phone' => '09147654321',
                'province' => 'Razavi Khorasan',
                'city' => 'Mashhad',
                'address' => 'Imam Reza Blvd, No. 200',
                'latitude' => 36.2605,
                'longitude' => 59.6168,
                'status' => 'approved',
            ],
            [
                'name' => 'Reza Jafari',
                'email' => 'reza@example.com',
                'shop_name' => 'Jafari Auto Parts',
                'phone' => '09111112222',
                'province' => 'East Azerbaijan',
                'city' => 'Tabriz',
                'address' => 'El Goli Road, No. 33',
                'latitude' => 38.0800,
                'longitude' => 46.2919,
                'status' => 'approved',
            ],
            [
                'name' => 'Mehdi Noori',
                'email' => 'mehdi@example.com',
                'shop_name' => 'Noori Spare Parts',
                'phone' => '09213334444',
                'province' => 'Tehran',
                'city' => 'Karaj',
                'address' => 'Gohardasht Ave, No. 12',
                'latitude' => 35.8401,
                'longitude' => 50.9391,
                'status' => 'pending',
            ],
            [
                'name' => 'Saeed Ahmadi',
                'email' => 'saeed@example.com',
                'shop_name' => 'Ahmadi Motor Parts',
                'phone' => '09155556666',
                'province' => 'Khuzestan',
                'city' => 'Ahvaz',
                'address' => 'Kianpars, Block 5',
                'latitude' => 31.3183,
                'longitude' => 48.6706,
                'status' => 'pending',
            ],
        ];

        foreach ($dealers as $dealerData) {
            $user = User::firstOrCreate(
                ['email' => $dealerData['email']],
                [
                    'name' => $dealerData['name'],
                    'password' => Hash::make('password'),
                    'role' => 'dealer',
                ]
            );

            Dealer::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'shop_name' => $dealerData['shop_name'],
                    'phone' => $dealerData['phone'],
                    'province' => $dealerData['province'],
                    'city' => $dealerData['city'],
                    'address' => $dealerData['address'],
                    'latitude' => $dealerData['latitude'],
                    'longitude' => $dealerData['longitude'],
                    'status' => $dealerData['status'],
                ]
            );

            if (class_exists(\Spatie\Permission\Models\Role::class)) {
                try {
                    $user->assignRole('dealer');
                } catch (\Exception $e) {
                    // Skip
                }
            }
        }
    }
}

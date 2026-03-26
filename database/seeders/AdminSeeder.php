<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            try {
                $admin->assignRole('admin');
            } catch (\Exception $e) {
                // Role may not exist
            }
        }
    }
}

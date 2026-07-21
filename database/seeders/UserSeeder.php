<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        if (!User::where('email', 'admin@rentalmobil.com')->exists()) {
            User::create([
                'name' => 'Admin',
                'email' => 'admin@rentalmobil.com',
                'password' => Hash::make('password'),
                'phone' => '08123456789',
                'address' => 'Jakarta, Indonesia',
                'role' => 'admin'
            ]);
        }

        // User biasa
        if (!User::where('email', 'user@rentalmobil.com')->exists()) {
            User::create([
                'name' => 'User',
                'email' => 'user@rentalmobil.com',
                'password' => Hash::make('password'),
                'phone' => '08123456780',
                'address' => 'Bandung, Indonesia',
                'role' => 'user'
            ]);
        }
    }
}
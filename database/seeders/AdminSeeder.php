<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // Cek apakah admin sudah ada, jika belum buat baru
        if (!User::where('email', 'admin@freelanceup.test')->exists()) {
            User::create([
                'name' => 'Administrator',
                'email' => 'admin@freelanceup.test',
                'password' => Hash::make('password123'), // Ganti dengan password aman
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }

        // Opsional: Buat admin kedua sebagai cadangan
        if (!User::where('email', 'reno@freelanceup.test')->exists()) {
            User::create([
                'name' => 'Reno Admin',
                'email' => 'reno@freelanceup.test',
                'password' => Hash::make('reno1234'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
        }
    }
}
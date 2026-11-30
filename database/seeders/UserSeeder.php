<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Akun Admin
        User::create([
            'name' => 'Admin PokeStore',
            'email' => 'admin@pokestore.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        // Akun User / Kolektor Lelang Contoh
        User::create([
            'name' => 'Kolektor Satria',
            'email' => 'kolektor@gmail.com',
            'password' => Hash::make('password123'),
            'role' => 'user',
        ]);
    }
}

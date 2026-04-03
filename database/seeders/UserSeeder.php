<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Taichan Keun',
            'role' => 'admin',
            'email' => 'admin@taichankeun.com',
            'phone' => '08131834213',
            'password' => Hash::make('password'),
        ]);

        User::create([
            'name' => 'User Test',
            'role' => 'user',
            'email' => 'user@taichankeun.com',
            'phone' => '08123456789',
            'address' => 'Jl. Contoh No. 123',
            'password' => Hash::make('password'),
        ]);
    }
}

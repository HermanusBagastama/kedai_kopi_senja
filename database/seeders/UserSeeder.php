<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat akun Manajer
        User::updateOrCreate(
            ['email' => 'manajer@senja.test'],
            [
                'name' => 'Manajer Senja',
                'password' => Hash::make('manajer123'),
                'role' => 'manajer',
            ]
        );

        // Membuat akun Kasir
        User::updateOrCreate(
            ['email' => 'kasir@senja.test'],
            [
                'name' => 'Kasir Senja',
                'password' => Hash::make('kasir123'),
                'role' => 'kasir',
            ]
        );
    }
}


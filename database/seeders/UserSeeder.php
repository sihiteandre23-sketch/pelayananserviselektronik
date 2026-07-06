<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['email' => 'admin@admin.com'],
            [
                'name'     => 'Admin Teknisi',
                'password' => Hash::make('123456'),
                'role'     => 'admin',
            ]
        );

        User::firstOrCreate(
            ['email' => 'pelanggan@gmail.com'],
            [
                'name'     => 'Budi Pelanggan',
                'password' => Hash::make('123456'),
                'role'     => 'pelanggan',
            ]
        );
    }
}

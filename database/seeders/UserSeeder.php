<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin',
                'password' => Hash::make('123456'),
                'role' => User::ROLE_ADMIN,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'petugas1@gmail.com'],
            [
                'name' => 'Petugas 1',
                'password' => Hash::make('123456'),
                'role' => User::ROLE_PETUGAS,
                'email_verified_at' => now(),
            ]
        );

        User::updateOrCreate(
            ['email' => 'peminjam1@gmail.com'],
            [
                'name' => 'Peminjam 1',
                'password' => Hash::make('12345678'),
                'role' => User::ROLE_USER,
                'email_verified_at' => now(),
            ]
        );
    }
}

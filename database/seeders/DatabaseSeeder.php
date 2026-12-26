<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'owner@sinbound.wiki'], // ganti ke email owner lo
            [
                'name' => 'Adly Raditya Hamdani',
                'password' => Hash::make('sigma123'),
                'is_admin' => true,
            ]
        );
    }
}
     // 1. Akun Admin
        User::updateOrCreate(
            ['email' => 'admin@sinbound.test'],
            [
                'name' => 'Admin Sinbound',
                'password' => Hash::make('admin12345'),
                'is_admin' => true,
            ]
        );

        // 2. Akun Pengunjung Biasa
        User::updateOrCreate(
            ['email' => 'pengunjung@sinbound.test'],
            [
                'name' => 'Pengunjung Wiki',
                'password' => Hash::make('user12345'),
                'is_admin' => false,
            ]
        );




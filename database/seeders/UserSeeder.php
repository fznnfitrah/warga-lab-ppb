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
            ['email' => 'koordinator@wargalab.test'],
            [
                'name' => 'Koordinator Lab',
                'password' => Hash::make('password'),
                'role' => 'koordinator',
                'nim' => null,
                'angkatan' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'panitia@wargalab.test'],
            [
                'name' => 'Panitia Seleksi',
                'password' => Hash::make('password'),
                'role' => 'panitia',
                'nim' => null,
                'angkatan' => null,
            ]
        );

        User::updateOrCreate(
            ['email' => 'calon@wargalab.test'],
            [
                'name' => 'Calon Asisten',
                'password' => Hash::make('password'),
                'role' => 'calon_asisten',
                'nim' => '240411100001',
                'angkatan' => 2024,
            ]
        );
    }
}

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
            'name'     => 'Staff Layanan',
            'email'    => 'layanan@piksel.com',
            'password' => Hash::make('password'),
            'role'     => 'layanan',
        ]);

        User::create([
            'name'     => 'Andi Teknisi',
            'email'    => 'teknisi@piksel.com',
            'password' => Hash::make('password'),
            'role'     => 'teknisi',
        ]);

        User::create([
            'name'     => 'Budi Teknisi',
            'email'    => 'teknisi2@piksel.com',
            'password' => Hash::make('password'),
            'role'     => 'teknisi',
        ]);
    }
}

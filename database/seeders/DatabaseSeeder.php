<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name'     => 'Staff Layanan',
            'email'    => 'layanan@servis.com',
            'password' => Hash::make('password'),
            'role'     => 'layanan',
        ]);

        User::create([
            'name'     => 'Teknisi',
            'email'    => 'teknisi@servis.com',
            'password' => Hash::make('password'),
            'role'     => 'teknisi',
        ]);

        $this->call([
            ServisHpSeeder::class,
        ]);
    }
}

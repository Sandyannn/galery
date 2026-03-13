<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Album;
use App\Models\Foto;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class GaleriSeeder extends Seeder
{
    public function run(): void
    {
        $admin = User::create([
            'name' => 'Admin Galeri',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'admin',
            'alamat' => 'Jl. Admin No. 1',
        ]);

        $user = User::create([
            'name' => 'Ryan Sandy',
            'username' => 'ryansandy',
            'email' => 'ryan@gmail.com',
            'password' => Hash::make('12345678'),
            'role' => 'user',
            'alamat' => 'Jl. User No. 1',
        ]);

    }
}
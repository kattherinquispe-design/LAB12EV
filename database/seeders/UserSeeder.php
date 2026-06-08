<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Administrador', 
            'email' => 'admin@admin.com',
            'password' => Hash::make('12345678'),
            'rol' => 'admin'
        ]);

        User::create([
            'name' => 'Usuario',
            'email' => 'user@user.com',
            'password' => Hash::make('12345678'),
            'rol' => 'usuario'
        ]);
    }
}

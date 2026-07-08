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
            'name' => 'Pustakawan',
            'email' => 'admin@kampus.ac.id',
            'password' => Hash::make('12345678'),
            'role' => 'pustakawan'
        ]);

        User::create([
            'name' => 'Anggota',
            'email' => 'client@kampus.ac.id',
            'password' => Hash::make('12345678'),
            'role' => 'anggota'
        ]);
    }
}
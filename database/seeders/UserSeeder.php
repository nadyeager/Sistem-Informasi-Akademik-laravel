<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // admin
          User::create([
            'name' => 'Administrator',
            'email' => 'admin@example.com',
            'password' => Hash::make('admin123'), // ganti dengan password aman
            'nim' => null, // admin tidak punya NIM
            'role' => 'admin',
        ]);

        // User/Mahasiswa default
        User::create([
            'name' => 'Nadya',
            'email' => 'nadya@example.com',
            'password' => Hash::make('nadya123'),
            'nim' => '21011001', // contoh NIM
            'role' => 'user',
        ]);
    }
}

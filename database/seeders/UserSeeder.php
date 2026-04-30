<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Membuat akun Admin
        User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'admin'
        ]);
    
        // Membuat akun User
        User::factory()->create([
            'name' => 'Radit',
            'email' => 'radit@gmail.com',
            'password' => Hash::make('123'),
            'role' => 'user'
        ]);
    }
}

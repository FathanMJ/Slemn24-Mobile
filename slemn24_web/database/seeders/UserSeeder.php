<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\M_User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create admin user
        M_User::create([
            'nama' => 'Admin Slemn24',
            'email' => 'admin@slemn24.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
        ]);

        // Create sample pelanggan
        M_User::create([
            'nama' => 'John Doe',
            'email' => 'john@example.com',
            'password' => Hash::make('password'),
            'role' => 'pelanggan',
        ]);
    }
}
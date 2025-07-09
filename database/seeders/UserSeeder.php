<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'nama' => 'Admin User',
            'email' => 'admin@example.com',
            'personal_number' => '00000001',
            'jabatan' => 'Administrator',
            'password' => bcrypt('password123!'),
            'role_id' => 1,
            'is_active' => true,
        ]);
        User::create([
            'nama' => 'CS 1',
            'email' => 'cs@example.com',
            'personal_number' => '00012345',
            'jabatan' => 'Customer Service',
            'password' => bcrypt('password123!'), 
            'role_id' => 2, 
            'is_active' => true,
        ]);
        User::create([
            'nama' => 'Checker 1',
            'email' => 'checker1@example.com',
            'personal_number' => '00012346',
            'jabatan' => 'Checker',
            'password' => bcrypt('password123!'),
            'role_id' => 3,
            'is_active' => true,
        ]);
        User::create([
            'nama' => 'Signer 1',
            'email' => 'signer1@example.com',
            'personal_number' => '00012347',
            'jabatan' => 'Signer',
            'password' => bcrypt('password123!'),
            'role_id' => 4,
            'is_active' => true,
        ]);
    }
}

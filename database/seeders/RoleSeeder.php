<?php

namespace Database\Seeders;

use App\Models\role;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         role::create([
            'nama_peran' => 'Administrator',
            'deskripsi' => 'Role for system administrators',
            'is_active' => true,
        ]);
        role::create([
            'nama_peran' => 'User',
            'deskripsi' => 'Role for regular users',
            'is_active' => true,
        ]);
        role::create([
            'nama_peran' => 'Checker',
            'deskripsi' => 'Role for users who check transactions',
            'is_active' => true,
        ]);
        role::create([
            'nama_peran' => 'Signer',
            'deskripsi' => 'Role for users who approve transactions',
            'is_active' => true,
        ]);
    }
}

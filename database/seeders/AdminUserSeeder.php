<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        // Admin
        User::updateOrCreate(
            ['email' => 'admin@gmail.com'],
            [
                'name' => 'Admin Perpustakaan',
                'email' => 'admin@gmail.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'is_approved' => true,
                'approval_status' => 'approved',
            ]
        );

        // Siswa
        User::updateOrCreate(
            ['email' => 'siswa@gmail.com'],
            [
                'name' => 'Budi Santoso',
                'email' => 'siswa@gmail.com',
                'nis' => '2024001',
                'kelas' => 'XII IPA 1',
                'password' => Hash::make('password123'),
                'role' => 'siswa',
                'is_approved' => true,
                'approval_status' => 'approved',
            ]
        );

        $this->command->info('✅ Admin: admin@gmail.com | password123');
        $this->command->info('✅ Siswa: siswa@gmail.com | password123');
    }
}
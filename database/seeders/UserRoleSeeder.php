<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Carbon\Carbon;

class UserRoleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Buat admin dengan email terverifikasi
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_ADMIN,
            'email_verified_at' => Carbon::now(), // ✅ Email sudah terverifikasi
        ]);
        
        // Buat user biasa dengan email terverifikasi
        User::create([
            'name' => 'Regular User',
            'email' => 'user@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_USER,
            'email_verified_at' => now(), // ✅ Email sudah terverifikasi (menggunakan helper now())
        ]);
        
        // Buat user tambahan tanpa verifikasi (optional)
        User::create([
            'name' => 'Unverified User',
            'email' => 'unverified@example.com',
            'password' => Hash::make('password'),
            'role' => User::ROLE_USER,
            'email_verified_at' => null, // ❌ Email belum terverifikasi
        ]);
    }
}

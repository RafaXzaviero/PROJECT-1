<?php

namespace Database\Seeders;

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        // GANTI kata sandi ini setelah login pertama / sebelum dipakai di produksi.
        User::updateOrCreate(
            ['email' => 'admin@bappeda.test'],
            [
                'name' => 'Admin PPID',
                'password' => Hash::make('Admin#PPID2026'),
                'role' => UserRole::SuperAdmin,
                'is_active' => true,
                'password_changed_at' => now(),
            ]
        );
    }
}

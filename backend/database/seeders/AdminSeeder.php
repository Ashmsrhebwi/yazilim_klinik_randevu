<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@clinic.com'],
            [
                'name' => 'Sistem Yöneticisi',
                'password' => 'Admin@123', // This will be hashed by the model's attribute setter
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );
    }
}

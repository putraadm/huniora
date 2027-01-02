<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'name' => 'Administrator',
            'email' => 'admin@huniora.com',
            'phone' => '081234567890',
            'password' => Hash::make('password123'),
            'is_active' => true,
            'email_verified_at' => now(),
            'last_login_at' => null,
        ]);
    }
}

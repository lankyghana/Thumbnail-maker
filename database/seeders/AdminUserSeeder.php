<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\CreditsWallet;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create a default admin user (use a secure password in production)
        $admin = User::create([
            'name' => 'Admin User',
            'email' => 'admin@thumbnailmaker.com',
            'password' => Hash::make('password123'),
            'is_admin' => true,
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create credits wallet for admin
        CreditsWallet::create([
            'user_id' => $admin->id,
            'credits_balance' => 1000,
            'total_earned' => 1000,
            'total_spent' => 0,
        ]);

        // Create a regular test user too
        $user = User::create([
            'name' => 'Test User',
            'email' => 'user@example.com',
            'password' => Hash::make('password123'),
            'is_admin' => false,
            'role' => 'user',
            'email_verified_at' => now(),
        ]);

        // Create credits wallet for test user
        CreditsWallet::create([
            'user_id' => $user->id,
            'credits_balance' => 50,
            'total_earned' => 50,
            'total_spent' => 0,
        ]);
    }
}

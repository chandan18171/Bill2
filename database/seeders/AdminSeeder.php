<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Import models at the top or use full path
        // Create the initial Admin user
        \App\Models\User::create([
            'name' => 'Admin', // User name
            'email' => 'admin@admin.com', // User email
            'password' => \Illuminate\Support\Facades\Hash::make('password'), // Encrypted password
            'role' => 'admin', // Admin role
            'is_active' => true, // Active status
        ]);

        // Create the default global settings
        \App\Models\Setting::create([
            'price_water' => 10, // Default water price
            'price_electricity' => 15, // Default electricity price
            'limit_water' => 100, // Default water limit
            'limit_electricity' => 200, // Default electricity limit
        ]);
    }
}

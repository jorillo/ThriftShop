<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        // 1. Create the Super Admin
        User::create([
            'name' => 'Super Admin',
            'email' => 'admin@thriftshop.com',
            'password' => Hash::make('password'), // Password is "password"
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 2. Create a Dummy Seller (for testing)
        User::create([
            'name' => 'Raia\'s Closet',
            'email' => 'seller@thriftshop.com',
            'password' => Hash::make('password'),
            'role' => 'seller',
            'status' => 'active',
            'shop_name' => 'Raia\'s Closet',
        ]);

        // 3. Create a Dummy Buyer
        User::create([
            'name' => 'John Doe',
            'email' => 'buyer@thriftshop.com',
            'password' => Hash::make('password'),
            'role' => 'buyer',
            'status' => 'active',
        ]);
    }
}
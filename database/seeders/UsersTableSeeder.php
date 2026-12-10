<?php

namespace Database\Seeders;

// database/seeders/UsersTableSeeder.php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class UsersTableSeeder extends Seeder
{
    public function run()
    {
        // Create an admin user (if not already existing)
        User::firstOrCreate([
            'email' => 'admin@example.com',
        ], [
            'name' => 'Admin User',
            'password' => Hash::make('adminpassword'),
            'role' => 'admin',
        ]);
    }
}


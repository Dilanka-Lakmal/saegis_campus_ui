<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'admin@saegis.ac.lk'], // Finds existing admin by email or creates new
            [
                'name' => 'Saegis Admin',
                'password' => Hash::make('Admin@1234'), // Encrypted password
                'is_admin' => true,
            ]
        );
    }
}
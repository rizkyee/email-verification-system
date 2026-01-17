<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;


class UserSeeder extends Seeder
{
    public function run(): void
    {
        User::firstOrCreate(
            ['username' => 'admin'],
            [
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
            ]
        );

        User::firstOrCreate(
            ['username' => 'admin1'],
            [
                'email' => 'admin1@example.com',
                'password' => Hash::make('admin1'),
            ]
        );
    }
}

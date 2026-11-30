<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::updateOrCreate(
            ['username' => 'admin'],
            [
                'nama'     => 'Admin UKS',
                'username' => 'admin',
                'password' => Hash::make('admin123'),
                'role'     => 'admin',
            ]
        );
        User::updateOrCreate(
            ['username' => 'user'],
            [
                'nama'     => 'User UKS',
                'username' => 'user',
                'password' => Hash::make('user123'),
                'role'     => 'user',
            ]
        );
    }
}
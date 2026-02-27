<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // ======================
        // ADMIN
        // ======================
        User::create([
            'name' => 'Administrator',
            'username' => 'admin',
            'password' => Hash::make('admin123'),
            'role' => 'admin'
        ]);

        // ======================
        // USER BIASA
        // ======================
        User::create([
            'name' => 'User RT',
            'username' => 'rt02',
            'password' => Hash::make('rt02123'),
            'role' => 'rt'
        ]);
    }
}
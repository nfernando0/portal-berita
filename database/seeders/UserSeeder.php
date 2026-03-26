<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $admin = User::create([
            'username' => 'admin',
            'email' => 'admin@mail.com',
            'role_id' => 1,
            'password' => Hash::make('password'),
            'is_admin' => true
        ]);
        $author = User::create([
            'username' => 'nfernando',
            'email' => 'nfernando@mail.com',
            'role_id' => 2,
            'password' => Hash::make('password'),
            'is_admin' => false
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Super Admin
        $superadmin = User::firstOrCreate(
            [
                'email' => 'admin@gmail.com'
            ],
            [
                'name' => 'Super Admin',
                // 'mobile' => '9999999999',
                'password' => Hash::make('12345678'),
            ]
        );

        $superadmin->assignRole('superadmin');


        // Admin
        $admin = User::firstOrCreate(
            [
                'email' => 'user@gmail.com'
            ],
            [
                'name' => 'Admin User',
                // 'mobile' => '8888888888',
                'password' => Hash::make('12345678'),
            ]
        );

        $admin->assignRole('admin');
    }
}
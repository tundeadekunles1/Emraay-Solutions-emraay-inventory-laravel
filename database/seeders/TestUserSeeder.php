<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class TestUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get roles (simplified to 3 roles for Battery Store)
        $superAdmin = Role::where('name', 'super_admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $cashier = Role::where('name', 'cashier')->first();

        // Create simple test users (no complex role mapping)
        $users = [
            [
                'name' => 'Super Admin',
                'email' => 'superadmin@batterystore.com',
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
            [
                'name' => 'Manager',
                'email' => 'manager@batterystore.com',
                'password' => Hash::make('password'),
                'is_active' => true,
            ],
            [
                'name' => 'Cashier',
                'email' => 'cashier@batterystore.com',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        ];

        foreach ($users as $userData) {
            User::updateOrCreate(
                ['email' => $userData['email']],
                $userData
            );
        }
    }
}
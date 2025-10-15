<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Role;
// use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Run RBAC seeders first
        $this->call([
            RoleSeeder::class,
            PermissionSeeder::class,
            RolePermissionSeeder::class,
        ]);

        // Create default admin user
        $adminUser = User::updateOrCreate(
            ['email' => 'admin@inventorypro.com'],
            [
                'name' => 'System Administrator',
                'email' => 'admin@inventorypro.com',
                'password' => Hash::make('password'),
                'is_active' => true,
            ]
        );

        // Assign super admin role to the admin user
        $superAdminRole = Role::where('name', 'super_admin')->first();
        if ($superAdminRole) {
            $adminUser->roles()->sync([$superAdminRole->id]);
        }

        // Create additional test users if needed
        User::factory()->create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'is_active' => true,
        ]);
    }
}

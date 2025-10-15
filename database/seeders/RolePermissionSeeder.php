<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\Permission;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Get all roles (simplified to 3 roles for Battery Store)
        $superAdmin = Role::where('name', 'super_admin')->first();
        $manager = Role::where('name', 'manager')->first();
        $cashier = Role::where('name', 'cashier')->first();

        // Get all permissions
        $permissions = Permission::all()->keyBy('name');

        // Super Admin - All permissions
        if ($superAdmin) {
            $superAdmin->permissions()->sync($permissions->pluck('id'));
        }

        // Manager - Products, stock, sales, reports (no user management)
        if ($manager) {
            $managerPermissions = $permissions->only([
                'view_dashboard',
                'view_products',
                'edit_products',
                'access_pos',
                'create_sales',
                'view_sales',
                'edit_sales',
                'view_reports',
                'export_data',
                'view_stock',
                'receive_stock',
                'view_revenue',
                'export_revenue'
            ]);
            $manager->permissions()->sync($managerPermissions->pluck('id'));
        }

        // Cashier - POS and basic product access (Battery Store Mode - No customers)
        if ($cashier) {
            $cashierPermissions = $permissions->only([
                'view_dashboard',
                'view_products',
                'access_pos',
                'create_sales',
                'view_sales',
                'view_stock'
            ]);
            $cashier->permissions()->sync($cashierPermissions->pluck('id'));
        }

    }
}
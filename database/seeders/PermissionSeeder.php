<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Permission;

class PermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $permissions = [
            // Dashboard permissions
            [
                'name' => 'view_dashboard',
                'display_name' => 'View Dashboard',
                'description' => 'Access to view dashboard and statistics',
                'module' => 'dashboard',
            ],
            
            // Product permissions
            [
                'name' => 'view_products',
                'display_name' => 'View Products',
                'description' => 'View product list and details',
                'module' => 'products',
            ],
            [
                'name' => 'create_products',
                'display_name' => 'Create Products',
                'description' => 'Create new products',
                'module' => 'products',
            ],
            [
                'name' => 'edit_products',
                'display_name' => 'Edit Products',
                'description' => 'Modify existing products',
                'module' => 'products',
            ],
            [
                'name' => 'delete_products',
                'display_name' => 'Delete Products',
                'description' => 'Remove products from system',
                'module' => 'products',
            ],
            
            // Category permissions
            [
                'name' => 'view_categories',
                'display_name' => 'View Categories',
                'description' => 'View category list and details',
                'module' => 'categories',
            ],
            [
                'name' => 'create_categories',
                'display_name' => 'Create Categories',
                'description' => 'Create new categories',
                'module' => 'categories',
            ],
            [
                'name' => 'edit_categories',
                'display_name' => 'Edit Categories',
                'description' => 'Modify existing categories',
                'module' => 'categories',
            ],
            [
                'name' => 'delete_categories',
                'display_name' => 'Delete Categories',
                'description' => 'Remove categories from system',
                'module' => 'categories',
            ],
            
            // Customer permissions
            [
                'name' => 'view_customers',
                'display_name' => 'View Customers',
                'description' => 'View customer list and details',
                'module' => 'customers',
            ],
            [
                'name' => 'create_customers',
                'display_name' => 'Create Customers',
                'description' => 'Create new customers',
                'module' => 'customers',
            ],
            [
                'name' => 'edit_customers',
                'display_name' => 'Edit Customers',
                'description' => 'Modify existing customers',
                'module' => 'customers',
            ],
            [
                'name' => 'delete_customers',
                'display_name' => 'Delete Customers',
                'description' => 'Remove customers from system',
                'module' => 'customers',
            ],
            
            // POS permissions
            [
                'name' => 'access_pos',
                'display_name' => 'Access POS',
                'description' => 'Access to Point of Sale system',
                'module' => 'pos',
            ],
            [
                'name' => 'create_sales',
                'display_name' => 'Create Sales',
                'description' => 'Create new sales transactions',
                'module' => 'pos',
            ],
            [
                'name' => 'void_sales',
                'display_name' => 'Void Sales',
                'description' => 'Cancel or void sales transactions',
                'module' => 'pos',
            ],
            
            // Sales permissions
            [
                'name' => 'view_sales',
                'display_name' => 'View Sales',
                'description' => 'View sales history and reports',
                'module' => 'sales',
            ],
            [
                'name' => 'edit_sales',
                'display_name' => 'Edit Sales',
                'description' => 'Modify existing sales records',
                'module' => 'sales',
            ],
            [
                'name' => 'delete_sales',
                'display_name' => 'Delete Sales',
                'description' => 'Remove sales records',
                'module' => 'sales',
            ],
            
            // Invoice permissions
            [
                'name' => 'view_invoices',
                'display_name' => 'View Invoices',
                'description' => 'View invoice list and details',
                'module' => 'invoices',
            ],
            [
                'name' => 'create_invoices',
                'display_name' => 'Create Invoices',
                'description' => 'Create new invoices',
                'module' => 'invoices',
            ],
            [
                'name' => 'edit_invoices',
                'display_name' => 'Edit Invoices',
                'description' => 'Modify existing invoices',
                'module' => 'invoices',
            ],
            [
                'name' => 'delete_invoices',
                'display_name' => 'Delete Invoices',
                'description' => 'Remove invoices from system',
                'module' => 'invoices',
            ],
            [
                'name' => 'send_invoices',
                'display_name' => 'Send Invoices',
                'description' => 'Send invoices to customers',
                'module' => 'invoices',
            ],
            [
                'name' => 'mark_paid',
                'display_name' => 'Mark as Paid',
                'description' => 'Mark invoices as paid',
                'module' => 'invoices',
            ],
            
            // User management permissions
            [
                'name' => 'view_users',
                'display_name' => 'View Users',
                'description' => 'View user list and details',
                'module' => 'users',
            ],
            [
                'name' => 'create_users',
                'display_name' => 'Create Users',
                'description' => 'Create new user accounts',
                'module' => 'users',
            ],
            [
                'name' => 'edit_users',
                'display_name' => 'Edit Users',
                'description' => 'Modify user accounts',
                'module' => 'users',
            ],
            [
                'name' => 'delete_users',
                'display_name' => 'Delete Users',
                'description' => 'Remove user accounts',
                'module' => 'users',
            ],
            
            // Role management permissions
            [
                'name' => 'manage_roles',
                'display_name' => 'Manage Roles',
                'description' => 'Create, edit, and delete user roles',
                'module' => 'roles',
            ],
            [
                'name' => 'assign_roles',
                'display_name' => 'Assign Roles',
                'description' => 'Assign roles to users',
                'module' => 'roles',
            ],
            
            // Stock Management permissions
            [
                'name' => 'view_stock',
                'display_name' => 'View Stock',
                'description' => 'View stock levels and inventory',
                'module' => 'stock',
            ],
            [
                'name' => 'receive_stock',
                'display_name' => 'Receive Stock',
                'description' => 'Receive new stock and create batches',
                'module' => 'stock',
            ],
            [
                'name' => 'manage_batches',
                'display_name' => 'Manage Batches',
                'description' => 'Manage product batches and inventory',
                'module' => 'stock',
            ],
            [
                'name' => 'update_suggested_prices',
                'display_name' => 'Update Suggested Prices',
                'description' => 'Update suggested selling prices',
                'module' => 'stock',
            ],
            
            // Revenue & Profit Management permissions
            [
                'name' => 'view_revenue',
                'display_name' => 'View Revenue',
                'description' => 'Access to revenue and profit dashboard',
                'module' => 'revenue',
            ],
            [
                'name' => 'export_revenue',
                'display_name' => 'Export Revenue Data',
                'description' => 'Export revenue and profit data',
                'module' => 'revenue',
            ],
            [
                'name' => 'manage_pricing',
                'display_name' => 'Manage Pricing',
                'description' => 'Manage product pricing and negotiations',
                'module' => 'revenue',
            ],
            
            // System permissions
            [
                'name' => 'view_reports',
                'display_name' => 'View Reports',
                'description' => 'Access to system reports and analytics',
                'module' => 'reports',
            ],
            [
                'name' => 'export_data',
                'display_name' => 'Export Data',
                'description' => 'Export data to various formats',
                'module' => 'reports',
            ],
            [
                'name' => 'system_settings',
                'display_name' => 'System Settings',
                'description' => 'Access to system configuration',
                'module' => 'settings',
            ],
        ];

        foreach ($permissions as $permissionData) {
            Permission::updateOrCreate(
                ['name' => $permissionData['name']],
                $permissionData
            );
        }
    }
}

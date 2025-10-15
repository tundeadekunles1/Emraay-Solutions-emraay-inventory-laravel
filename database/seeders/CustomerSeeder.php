<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'John Doe',
                'email' => 'john.doe@example.com',
                'phone' => '+2348012345678',
                'address' => '123 Main Street',
                'city' => 'Lagos',
                'state' => 'Lagos',
                'postal_code' => '100001',
                'country' => 'Nigeria',
                'customer_type' => 'retail',
                'credit_limit' => 50000.00,
                'balance' => 0.00,
                'is_active' => true,
                'notes' => 'Regular customer, prefers cash payments'
            ],
            [
                'name' => 'ABC Transport Company',
                'email' => 'info@abctransport.com',
                'phone' => '+2348098765432',
                'address' => '456 Industrial Avenue',
                'city' => 'Port Harcourt',
                'state' => 'Rivers',
                'postal_code' => '500001',
                'country' => 'Nigeria',
                'customer_type' => 'corporate',
                'credit_limit' => 500000.00,
                'balance' => 0.00,
                'is_active' => true,
                'notes' => 'Corporate client, bulk orders, 30-day payment terms'
            ],
            [
                'name' => 'Sarah Johnson',
                'email' => 'sarah.j@example.com',
                'phone' => '+2348076543210',
                'address' => '789 Oak Road',
                'city' => 'Abuja',
                'state' => 'FCT',
                'postal_code' => '900001',
                'country' => 'Nigeria',
                'customer_type' => 'retail',
                'credit_limit' => 25000.00,
                'balance' => 0.00,
                'is_active' => true,
                'notes' => 'New customer, interested in battery products'
            ],
            [
                'name' => 'XYZ Auto Parts',
                'email' => 'sales@xyzautoparts.com',
                'phone' => '+2348054321098',
                'address' => '321 Business District',
                'city' => 'Kano',
                'state' => 'Kano',
                'postal_code' => '700001',
                'country' => 'Nigeria',
                'customer_type' => 'wholesale',
                'credit_limit' => 200000.00,
                'balance' => 0.00,
                'is_active' => true,
                'notes' => 'Wholesale distributor, monthly orders'
            ]
        ];

        foreach ($customers as $customer) {
            \App\Models\Customer::create($customer);
        }
    }
}

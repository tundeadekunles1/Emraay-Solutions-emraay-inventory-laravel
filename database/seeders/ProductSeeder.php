<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // VISCA Batteries
            [
                'category_id' => 1, // Battery
                'name' => 'VISCA 100AH BATTERY',
                'description' => 'High capacity 100AH battery for heavy vehicles',
                'cost_price' => 65000.00,
                'suggested_price' => 80000.00,
                'stock_quantity' => 15,
                'min_stock_level' => 3,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'VISCA 80AH L Exe European Standard Batt',
                'description' => 'European standard 80AH battery with L terminal',
                'cost_price' => 68000.00,
                'suggested_price' => 85000.00,
                'stock_quantity' => 12,
                'min_stock_level' => 3,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'VISCA 75AH EXE European Standard Battery',
                'description' => 'European standard 75AH battery with EXE terminal',
                'cost_price' => 62000.00,
                'suggested_price' => 78000.00,
                'stock_quantity' => 18,
                'min_stock_level' => 5,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'VISCA 75AH FLAT BATTERY',
                'description' => 'Flat terminal 75AH battery for modern vehicles',
                'cost_price' => 46000.00,
                'suggested_price' => 58000.00,
                'stock_quantity' => 20,
                'min_stock_level' => 5,
                'requires_serial' => true,
                'is_active' => true,
            ],

            // SOLITE Batteries
            [
                'category_id' => 1,
                'name' => 'SOLITE 100AH',
                'description' => 'Premium 100AH battery for commercial use',
                'cost_price' => 100000.00,
                'suggested_price' => 125000.00,
                'stock_quantity' => 8,
                'min_stock_level' => 2,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'SOLITE 75Ah',
                'description' => 'High-quality 75AH battery for cars and SUVs',
                'cost_price' => 72000.00,
                'suggested_price' => 90000.00,
                'stock_quantity' => 25,
                'min_stock_level' => 5,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'SOLITE 62AH BATT',
                'description' => 'Reliable 62AH battery for compact cars',
                'cost_price' => 49000.00,
                'suggested_price' => 62000.00,
                'stock_quantity' => 10,
                'min_stock_level' => 3,
                'requires_serial' => true,
                'is_active' => true,
            ],

            // RUN ALL Batteries
            [
                'category_id' => 1,
                'name' => 'RUN ALL 90AH BATTERY',
                'description' => 'Durable 90AH battery for mid-size vehicles',
                'cost_price' => 56000.00,
                'suggested_price' => 70000.00,
                'stock_quantity' => 14,
                'min_stock_level' => 3,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'RUN-ALL 75AH BATTERY',
                'description' => 'Popular 75AH battery with excellent performance',
                'cost_price' => 39500.00,
                'suggested_price' => 49500.00,
                'stock_quantity' => 35,
                'min_stock_level' => 8,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'RUN ALL 45AH L BATTERY',
                'description' => 'Compact 45AH battery for small cars',
                'cost_price' => 32000.00,
                'suggested_price' => 40000.00,
                'stock_quantity' => 12,
                'min_stock_level' => 3,
                'requires_serial' => true,
                'is_active' => true,
            ],

            // COOL TIGER Batteries
            [
                'category_id' => 1,
                'name' => 'COOL TIGER 75AH BATTERY',
                'description' => 'Premium 75AH battery with advanced cooling technology',
                'cost_price' => 39500.00,
                'suggested_price' => 49500.00,
                'stock_quantity' => 22,
                'min_stock_level' => 5,
                'requires_serial' => true,
                'is_active' => true,
            ],

            // KINGLION Batteries
            [
                'category_id' => 1,
                'name' => 'KINGLION 75 AH BATTERY',
                'description' => 'Royal quality 75AH battery for luxury vehicles',
                'cost_price' => 39500.00,
                'suggested_price' => 49500.00,
                'stock_quantity' => 16,
                'min_stock_level' => 4,
                'requires_serial' => true,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'KINGLION 62AH BATTERY',
                'description' => 'Premium 62AH battery with superior build quality',
                'cost_price' => 34000.00,
                'suggested_price' => 43000.00,
                'stock_quantity' => 8,
                'min_stock_level' => 2,
                'requires_serial' => true,
                'is_active' => true,
            ]
        ];

        foreach ($products as $product) {
            \App\Models\Product::create($product);
        }
    }
}
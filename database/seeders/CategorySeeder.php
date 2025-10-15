<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = [
            [
                'name' => 'Battery',
                'slug' => 'battery',
                'description' => 'Automotive and industrial batteries',
                'color' => '#EF4444',
                'icon' => 'fas fa-battery-full',
                'is_active' => true,
                'sort_order' => 1
            ]
        ];

        foreach ($categories as $category) {
            \App\Models\Category::create($category);
        }
    }
}

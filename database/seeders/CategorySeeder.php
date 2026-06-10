<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Category;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        Category::insert([
            [
                'name' => 'Espresso Based',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Milk Based & Blend',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Manual Brew',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pizza',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Appetizers',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Smoothies',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Steaks',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Breakfast Beverage',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Menu;
use App\Models\Category;

class MenuSeeder extends Seeder
{
    public function run(): void
    {
        $makanan = Category::where('name', 'Makanan')->first();
        $minuman = Category::where('name', 'Minuman')->first();

        Menu::create([
            'name' => 'Nasi Goreng Spesial',
            'description' => 'Nasi goreng dengan telur, ayam, dan kerupuk',
            'image' => 'menus/nasigoreng.jpg',
            'price' => 25000,
            'category_id' => $makanan->id
        ]);

        Menu::create([
            'name' => 'Mie Ayam Bakso',
            'description' => 'Mie ayam dengan bakso sapi',
            'image' => 'menus/mieayam.jpg',
            'price' => 20000,
            'category_id' => $makanan->id
        ]);

        Menu::create([
            'name' => 'Es Teh Manis',
            'description' => 'Teh dingin segar',
            'image' => 'menus/esteh.jpg',
            'price' => 8000,
            'category_id' => $minuman->id
        ]);
    }
}
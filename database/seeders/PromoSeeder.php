<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Promo;
use App\Models\Menu;

class PromoSeeder extends Seeder
{
    public function run(): void
    {
        $promo = Promo::create([
            'title' => 'Promo Spesial Weekend',
            'description' => 'Diskon 20% untuk menu pilihan',
            'image' => 'promos/promo1.jpg',
            'start_date' => now(),
            'end_date' => now()->addDays(7)
        ]);

        $menus = Menu::inRandomOrder()->take(2)->pluck('id');
        $promo->menus()->sync($menus);
    }
}
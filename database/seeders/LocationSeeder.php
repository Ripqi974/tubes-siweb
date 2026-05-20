<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Location;

class LocationSeeder extends Seeder
{
    public function run(): void
    {
        Location::create([
            'name' => 'Riau 20 Meet & Eat',
            'address' => 'Jl. Riau No.20, Bandung',
            'map_embed' => '<iframe src="https://maps.google.com/..."></iframe>'
        ]);
    }
}
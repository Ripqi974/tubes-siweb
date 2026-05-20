<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Feedback;

class FeedbackSeeder extends Seeder
{
    public function run(): void
    {
        Feedback::create([
            'name' => 'Andi',
            'email' => 'andi@email.com',
            'message' => 'Tempatnya nyaman dan makanannya enak!'
        ]);

        Feedback::create([
            'name' => 'Siti',
            'email' => 'siti@email.com',
            'message' => 'Pelayanan cepat, recommended!'
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\FunFacts;

class FunFactsSeeder extends Seeder
{
    public function run(): void
    {
        FunFacts::create([
            'title' => 'Clients Served',
            'number_value' => 4000,
            'icon_image' => null, 
        ]);

        FunFacts::create([
            'title' => 'Projects Completed',
            'number_value' => 300,
            'icon_image' => null,
        ]);

        FunFacts::create([
            'title' => 'Satisfaction Rate',
            'number_value' => 95,
            'icon_image' => null,
        ]);
    }
}

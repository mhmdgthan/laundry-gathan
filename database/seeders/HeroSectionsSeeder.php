<?php

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\HeroSections;

class HeroSectionsSeeder extends Seeder
{
    public function run()
    {
        DB::table('hero_sections')->insert([
            [
                'title' => 'Quality laundry service in your city',
                'subtitle' => 'We take care about cleenness of your cloth',
                'button_text' => 'Explore Services',
                'button_link' => '/services',
                'image_url' => 'home.jpg',
            ]
            ]);
    }
}

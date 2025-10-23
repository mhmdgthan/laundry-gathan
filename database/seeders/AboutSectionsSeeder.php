<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\AboutSections;

class AboutSectionsSeeder extends Seeder
{
    public function run(): void
    {
        AboutSections::create([
            'title' => 'About Company',
            'content' => 'The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!',
            'image_url' => 'about1.png',
        ]);
    }
}

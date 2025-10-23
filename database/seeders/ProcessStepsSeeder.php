<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProcessSteps;

class ProcessStepsSeeder extends Seeder
{
    public function run()
    {
        ProcessSteps::insert([
            [
                'title' => 'We collect your clothes',
                'description' => 'The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!',
                'icon_image' => 'assets/img/icon/services-icon1.svg',
                'order_number' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Wash your clothes',
                'description' => 'The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!',
                'icon_image' => 'assets/img/icon/services-icon2.svg',
                'order_number' => 2,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'title' => 'Get delivery',
                'description' => 'The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!',
                'icon_image' => 'assets/img/icon/services-icon3.svg',
                'order_number' => 3,
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

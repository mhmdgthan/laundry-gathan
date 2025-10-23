<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Testimonials;

class TestimonialsSeeder extends Seeder
{
    public function run(): void
    {
        Testimonials::create([
            'customer_name' => 'Rupaya',
            'customer_title' => 'Happy Customer',
            'message' => 'The automated process starts as soon as your clothes go into the machine. The outcome is gleaming clothes!',
            'photo_url' => 'testimonila1.png',
        ]);

        Testimonials::create([
            'customer_name' => 'Ariana',
            'customer_title' => 'Business Woman',
            'message' => 'Fast delivery and professional laundry service, I really love it!',
            'photo_url' => 'testimonila2.png',
        ]);

        Testimonials::create([
            'customer_name' => 'Michael',
            'customer_title' => 'Entrepreneur',
            'message' => 'Affordable price with top-notch quality. Highly recommended!',
            'photo_url' => 'testimonila3.png',
        ]);
    }
}

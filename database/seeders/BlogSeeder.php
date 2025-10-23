<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Blog;

class BlogSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('blogs')->insert([
            [
                'name' => 'Alice Johnson',
                'email' => 'alice@example.com',
                'subject' => 'How to keep clothes fresh?',
                'message' => 'Washing with gentle detergent and drying in sunlight helps a lot. This is my experience using your service.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Brian Lee',
                'email' => 'brian@example.com',
                'subject' => 'My favorite laundry service',
                'message' => 'I love how fast and clean the results are. Totally recommended to anyone who needs reliable laundry.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Catherine Park',
                'email' => 'catherine@example.com',
                'subject' => 'Eco-friendly process',
                'message' => 'It’s nice to see a laundry service using eco-friendly materials. Good for clothes and the environment!',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'David Kim',
                'email' => 'david@example.com',
                'subject' => 'Tips for removing stains',
                'message' => 'Try applying baking soda before washing. I learned this from the team here and it works amazingly.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Emily Carter',
                'email' => 'emily@example.com',
                'subject' => 'Happy customer',
                'message' => 'The staff is friendly, the process is easy, and the results are perfect. I will always use this service.',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

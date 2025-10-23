<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Services;
use App\Models\Mens;

class ServicesSeeder extends Seeder
{
    public function run(): void
    {
        Services::truncate();

        
        $author = Mens::where('role', 'author')->first();

        if (!$author) {
            $author = Mens::create([
                'name' => 'Author Default',
                'email' => 'author@laundry.com',
                'password' => bcrypt('123456'),
                'role' => 'author',
                'photo_url' => 'author.png',
                'status' => 'published',
            ]);
        }

        Services::create([
            'name' => 'Cloth Laundry',
            'slug' => 'cloth-laundry',
            'content' => 'Proses otomatis dimulai begitu pakaian masuk ke mesin. Hasilnya pakaian bersih dan wangi!',
            'thumbnail' => 'offers1.png',
            'author_id' => $author->id,
        ]);

        Services::create([
            'name' => 'Cloth Ironing',
            'slug' => 'cloth-ironing',
            'content' => 'Proses setrika otomatis membuat pakaian terlihat rapi dan licin!',
            'thumbnail' => 'offers2.png',
            'author_id' => $author->id,
        ]);
    }
}

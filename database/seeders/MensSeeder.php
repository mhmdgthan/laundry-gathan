<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class MensSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('mens')->insert([
            [
                'name' => 'Admin Utama',
                'email' => 'admin@mens.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'photo_url' => 'assets/img/mens/admin.jpg',
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Penulis Satu',
                'email' => 'author@mens.com',
                'password' => Hash::make('author123'),
                'role' => 'author',
                'photo_url' => 'assets/img/mens/author.jpg',
                'status' => 'published',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Pengguna Umum',
                'email' => 'user@mens.com',
                'password' => Hash::make('user123'),
                'role' => 'user',
                'photo_url' => 'assets/img/mens/user.jpg',
                'status' => 'pending',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}

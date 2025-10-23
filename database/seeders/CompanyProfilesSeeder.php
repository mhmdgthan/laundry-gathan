<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB; 
use App\Models\CompanyProfiles;

class CompanyProfilesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('company_profiles')->insert([
            'name'        => 'Laundry Thanify',
            'slogan'      => 'Bersih & Wangi, Cepat & Rapi',
            'description' => 'Laundry Thanify adalah penyedia layanan laundry modern yang mengutamakan kualitas, kecepatan, dan kepuasan pelanggan. Kami menggunakan teknologi cuci terkini serta bahan ramah lingkungan untuk memastikan pakaian Anda bersih maksimal dan tetap awet.',
            'address'     => 'Jl. Raya No.123, Bandung, Jawa Barat',
            'phone'       => '08123456789',
            'email'       => 'info@thanify.com',
            'logo'        => 'logos/logo.png',
            'footer_text' => '© 2025 Laundry. All rights reserved.',
            'created_at'  => now(),
            'updated_at'  => now(),
        ]);
    }
}

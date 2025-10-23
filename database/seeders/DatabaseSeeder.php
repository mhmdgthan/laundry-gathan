<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
{
    $this->call([
        AboutSectionsSeeder::class,
        FunFactsSeeder::class,
        ProcessStepsSeeder::class,
        ServicesSeeder::class,
        BlogSeeder::class,
        CompanyProfilesSeeder::class,
        HeroSectionsSeeder::class,
         MensSeeder::class,
    ]);
}

}

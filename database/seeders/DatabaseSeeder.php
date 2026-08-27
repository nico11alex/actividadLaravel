<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        // Ejecutar seeders
        $this->call([
            CategorySeeder::class,
            BrandSeeder::class,
            CreateAdminSeeder::class,
            UserSeeder::class,
            HistoricalOrdersSeeder::class,
        ]);
    }
}

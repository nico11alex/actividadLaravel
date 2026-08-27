<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $brands = [
            ['name' => 'Trek', 'logo' => '/images/brands/trek.png'],
            ['name' => 'Specialized', 'logo' => '/images/brands/specialized.png'],
            ['name' => 'Giant', 'logo' => '/images/brands/giant.png'],
            ['name' => 'Cannondale', 'logo' => '/images/brands/cannondale.png'],
            ['name' => 'Scott', 'logo' => '/images/brands/scott.png'],
            ['name' => 'Cube', 'logo' => '/images/brands/cube.png'],
            ['name' => 'Orbea', 'logo' => '/images/brands/orbea.png'],
            ['name' => 'Merida', 'logo' => '/images/brands/merida.png'],
            ['name' => 'Santa Cruz', 'logo' => '/images/brands/santa-cruz.png'],
            ['name' => 'Kona', 'logo' => '/images/brands/kona.png'],
            ['name' => 'YT Industries', 'logo' => '/images/brands/yt-industries.png'],
            ['name' => 'Commencal', 'logo' => '/images/brands/commencal.png'],
            ['name' => 'Pivot', 'logo' => '/images/brands/pivot.png'],
            ['name' => 'Ibis', 'logo' => '/images/brands/ibis.png'],
            ['name' => 'Whyte', 'logo' => '/images/brands/whyte.png'],
        ];

        foreach ($brands as $brand) {
            Brand::create($brand);
        }
    }
}
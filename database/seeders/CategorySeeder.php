<?php

namespace Database\Seeders;

use App\Models\Category;
use Illuminate\Database\Seeder;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        // Categorías principales
        $mountainBike = Category::create([
            'name' => 'Bicicletas de Montaña',
            'slug' => 'bicicletas-montaña',
            'parent_id' => null,
        ]);

        $roadBike = Category::create([
            'name' => 'Bicicletas de Ruta',
            'slug' => 'bicicletas-ruta',
            'parent_id' => null,
        ]);

        $urbanBike = Category::create([
            'name' => 'Bicicletas Urbanas',
            'slug' => 'bicicletas-urbanas',
            'parent_id' => null,
        ]);

        $electricBike = Category::create([
            'name' => 'Bicicletas Eléctricas',
            'slug' => 'bicicletas-electricas',
            'parent_id' => null,
        ]);

        // Subcategorías de Bicicletas de Montaña
        Category::create([
            'name' => 'Enduro',
            'slug' => 'montaña-enduro',
            'parent_id' => $mountainBike->id,
        ]);

        Category::create([
            'name' => 'Cross Country',
            'slug' => 'montaña-cross-country',
            'parent_id' => $mountainBike->id,
        ]);

        Category::create([
            'name' => 'Descenso',
            'slug' => 'montaña-descenso',
            'parent_id' => $mountainBike->id,
        ]);

        // Subcategorías de Bicicletas de Ruta
        Category::create([
            'name' => 'Competición',
            'slug' => 'ruta-competicion',
            'parent_id' => $roadBike->id,
        ]);

        Category::create([
            'name' => 'Grava',
            'slug' => 'ruta-grava',
            'parent_id' => $roadBike->id,
        ]);

        // Subcategorías de Bicicletas Urbanas
        Category::create([
            'name' => 'Viajero',
            'slug' => 'urbana-viajero',
            'parent_id' => $urbanBike->id,
        ]);

        Category::create([
            'name' => 'BMX',
            'slug' => 'urbana-bmx',
            'parent_id' => $urbanBike->id,
        ]);
    }
}
<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Genre;

class GenreSeeder extends Seeder
{
    public function run(): void
    {
        $genres = ['Acción', 'Aventura', 'RPG', 'Deportes', 'Estrategia', 'Terror', 'Simulación'];

        foreach ($genres as $genre) {
            Genre::create(['name' => $genre]);
        }
    }
}
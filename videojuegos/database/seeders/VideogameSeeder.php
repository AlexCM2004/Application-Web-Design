<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Videogame;
use App\Models\Genre;

class VideogameSeeder extends Seeder
{
    public function run(): void
    {
        $videogames = [
            ['title' => 'The Legend of Zelda', 'developer' => 'Nintendo',       'price' => 59.99, 'release_date' => '2017-03-03', 'genre' => 'Aventura'],
            ['title' => 'Dark Souls III',       'developer' => 'FromSoftware',   'price' => 39.99, 'release_date' => '2016-04-12', 'genre' => 'Acción'],
            ['title' => 'FIFA 24',              'developer' => 'EA Sports',      'price' => 69.99, 'release_date' => '2023-09-29', 'genre' => 'Deportes'],
            ['title' => 'The Witcher 3',        'developer' => 'CD Projekt Red', 'price' => 29.99, 'release_date' => '2015-05-19', 'genre' => 'RPG'],
            ['title' => 'Resident Evil 4',      'developer' => 'Capcom',         'price' => 49.99, 'release_date' => '2023-03-24', 'genre' => 'Terror'],
            ['title' => 'Civilization VI',      'developer' => 'Firaxis Games',  'price' => 29.99, 'release_date' => '2016-10-21', 'genre' => 'Estrategia'],
            ['title' => 'Stardew Valley',       'developer' => 'ConcernedApe',   'price' => 14.99, 'release_date' => '2016-02-26', 'genre' => 'Simulación'],
        ];

        foreach ($videogames as $data) {
            $genre = Genre::where('name', $data['genre'])->first();
            Videogame::create([
                'title'        => $data['title'],
                'developer'    => $data['developer'],
                'price'        => $data['price'],
                'release_date' => $data['release_date'],
                'genre_id'     => $genre->id,
            ]);
        }
    }
}
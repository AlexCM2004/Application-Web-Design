<?php

namespace Database\Seeders;

use App\Models\Event;
use Illuminate\Database\Seeder;

class EventSeeder extends Seeder
{
    public function run(): void
    {
        $events = [
            [
                'name'        => 'Laravel Day México',
                'description' => 'Conferencia anual de Laravel para desarrolladores.',
                'start_date'  => '2025-06-15 09:00:00',
                'location'    => 'Ciudad de México',
            ],
            [
                'name'        => 'Workshop de Vue.js',
                'description' => 'Taller práctico de Vue.js para principiantes.',
                'start_date'  => '2025-07-20 10:00:00',
                'location'    => 'Guadalajara',
            ],
            [
                'name'        => 'Festival de Música Indie',
                'description' => 'Festival con bandas independientes de todo México.',
                'start_date'  => '2025-08-05 16:00:00',
                'location'    => 'Monterrey',
            ],
            [
                'name'        => 'Hackathon CDMX',
                'description' => 'Competencia de programación de 24 horas.',
                'start_date'  => '2025-09-10 08:00:00',
                'location'    => 'Ciudad de México',
            ],
            [
                'name'        => 'Expo Tecnología 2025',
                'description' => 'Exposición de las últimas tendencias en tecnología.',
                'start_date'  => '2025-10-18 09:00:00',
                'location'    => 'Puebla',
            ],
        ];

        Event::insert($events);
    }
}
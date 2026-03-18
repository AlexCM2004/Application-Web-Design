<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\RoboticsKit;

class RoboticsKitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        RoboticsKit::create([
            'name' => 'starterkit',
            'description' => 'Kit de robótica basico',
            'price' => 79.99,
            'stock' => 200
        ]);

        RoboticsKit::create([
            'name' => 'Educational Robotics Kit',
            'description' => 'Kit de robótica para estudiantes',
            'price' => 119.99,
            'stock' => 45
        ]);

        RoboticsKit::create([
            'name' => 'Kit5',
            'description' => 'Kit de robótica de quinta generación',
            'price' => 399.99,
            'stock' => 10
        ]);
    }
}

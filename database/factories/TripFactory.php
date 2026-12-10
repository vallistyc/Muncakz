<?php

namespace Database\Factories;

use App\Models\Mountain;
use App\Models\Trip;
use Illuminate\Database\Eloquent\Factories\Factory;

class TripFactory extends Factory
{
    public function definition(): array
    {
        return [
            'mountain_id'    => Mountain::factory(),
            'title'          => 'Open Trip ' . fake()->words(2, true),
            'departure_date' => today()->addDays(30),
            'return_date'    => today()->addDays(32),
            'meeting_point'  => 'Terminal Bungurasih',
            'price'          => 500000,
            'quota'          => 15,
            'difficulty'     => 'menengah',
            'status'         => Trip::BUKA,
            'description'    => fake()->sentence(),
        ];
    }
}

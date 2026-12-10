<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class MountainFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'          => fake()->unique()->city() . ' Peak',
            'province'      => 'Jawa Timur',
            'regency'       => fake()->city(),
            'elevation_masl' => fake()->numberBetween(1500, 3600),
            'basecamp'      => fake()->streetName(),
            'description'   => fake()->sentence(),
        ];
    }
}

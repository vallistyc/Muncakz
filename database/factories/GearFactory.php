<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

class GearFactory extends Factory
{
    public function definition(): array
    {
        return [
            'name'         => fake()->unique()->words(2, true),
            'category'     => 'Tenda',
            'price_per_day' => 25000,
            'stock'        => 10,
            'description'  => fake()->sentence(),
        ];
    }
}

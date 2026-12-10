<?php

namespace Database\Factories;

use App\Models\Rental;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Rental>
 */
class RentalFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'code' => Rental::generateCode(),
            'user_id' => User::factory(),
            'start_date' => today(),
            'end_date' => today()->addDays(3),
            'days' => 4,
            'total_price' => 100000,
            'status' => Rental::DIAJUKAN,
        ];
    }
}

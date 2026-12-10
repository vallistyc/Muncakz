<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Cancellation;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Cancellation>
 */
class CancellationFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'user_id' => fn (array $attributes): int => Booking::query()->findOrFail($attributes['booking_id'])->user_id,
            'reason' => fake()->sentence(),
            'days_before' => 14,
            'refund_percent' => 100,
            'refund_amount' => 500000,
            'status' => Cancellation::DIAJUKAN,
        ];
    }
}

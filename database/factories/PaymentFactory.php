<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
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
            'amount' => 500000,
            'paid_at' => now(),
            'proof_path' => 'demo/payment-proof.svg',
            'status' => Payment::MENUNGGU,
        ];
    }
}

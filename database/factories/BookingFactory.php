<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Trip;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

class BookingFactory extends Factory
{
    public function definition(): array
    {
        return [
            'code'              => Booking::generateCode(),
            'user_id'           => User::factory(),
            'trip_id'           => Trip::factory(),
            'participants_count' => 1,
            'price_per_person'  => 500000,
            'total_price'       => 500000,
            'contact_phone'     => '0812' . fake()->numerify('#######'),
            'status'            => Booking::MENUNGGU_PEMBAYARAN,
        ];
    }
}

<?php

use App\Models\Booking;
use App\Models\Mountain;
use App\Models\Role;
use App\Models\Trip;

it('lets a manager publish a future trip visible in the public catalog', function (): void {
    $mountain = Mountain::factory()->create();
    $payload = [
        'mountain_id' => $mountain->id,
        'title' => 'Open Trip Uji',
        'departure_date' => today()->addDays(30)->toDateString(),
        'return_date' => today()->addDays(32)->toDateString(),
        'meeting_point' => 'Terminal Uji',
        'price' => 450000,
        'quota' => 10,
        'difficulty' => 'pemula',
        'description' => 'Trip pengujian.',
        'status' => 'buka',
    ];

    $this->actingAs(testUser(Role::PENGELOLA))
        ->post(route('pengelola.trips.store'), $payload)
        ->assertRedirect(route('pengelola.trips.index'));

    $this->get(route('trips.index'))
        ->assertOk()
        ->assertSee('Open Trip Uji');
});

it('protects trips that already have bookings from deletion', function (): void {
    $manager = testUser(Role::PENGELOLA);
    $trip = Trip::factory()->create();
    Booking::factory()->for($trip)->create();

    $this->actingAs($manager)
        ->delete(route('pengelola.trips.destroy', $trip))
        ->assertRedirect();

    expect($trip->fresh())->not->toBeNull();
});

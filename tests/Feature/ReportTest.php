<?php

use App\Models\Booking;
use App\Models\Gear;
use App\Models\Payment;
use App\Models\Rental;
use App\Models\Role;
use App\Models\Trip;

it('shows revenue, confirmed occupancy, and rented gear totals for a date range', function (): void {
    $manager = testUser(Role::PENGELOLA);
    $hiker = testUser(Role::PENDAKI);
    $trip = Trip::factory()->create(['departure_date' => today()->addDays(20)]);
    $booking = Booking::factory()->for($hiker)->for($trip)->create([
        'status' => Booking::TERKONFIRMASI,
        'participants_count' => 2,
        'created_at' => now(),
    ]);
    Payment::factory()->for($booking)->create([
        'user_id' => $hiker->id,
        'status' => Payment::DITERIMA,
        'verified_at' => now(),
        'amount' => 400000,
    ]);
    $rejectedBooking = Booking::factory()->for($hiker)->create([
        'status' => Booking::TERKONFIRMASI,
        'created_at' => now(),
    ]);
    Payment::factory()->for($rejectedBooking)->create([
        'user_id' => $hiker->id,
        'status' => Payment::DITOLAK,
        'verified_at' => now(),
        'amount' => 100000,
    ]);
    $gear = Gear::factory()->create(['name' => 'Alat Terlaris Uji']);
    $rental = Rental::factory()->create([
        'status' => Rental::DISETUJUI,
        'start_date' => today(),
    ]);
    $rental->items()->create([
        'gear_id' => $gear->id,
        'qty' => 2,
        'price_per_day' => 25000,
        'subtotal' => 50000,
    ]);

    $this->actingAs($manager)
        ->get(route('pengelola.reports.index', [
            'from' => today()->toDateString(),
            'to' => today()->addDays(30)->toDateString(),
        ]))
        ->assertOk()
        ->assertSee('400.000')
        ->assertSee('50.000')
        ->assertSee('Alat Terlaris Uji')
        ->assertSee($trip->title)
        ->assertDontSee('100.000');

    $this->actingAs(testUser(Role::PENDAKI))
        ->get(route('pengelola.reports.index'))
        ->assertForbidden();
});

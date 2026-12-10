<?php

use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Trip;
use App\Services\CancellationService;

it('calculates cancellation refund and releases trip capacity after approval', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $manager = testUser(Role::PENGELOLA);
    $trip = Trip::factory()->create([
        'departure_date' => today()->addDays(20),
        'return_date' => today()->addDays(22),
        'booked_count' => 1,
    ]);
    $booking = Booking::factory()->for($hiker)->for($trip)->create([
        'status' => Booking::TERKONFIRMASI,
        'participants_count' => 1,
        'total_price' => 500000,
    ]);
    Payment::factory()->for($booking)->create([
        'user_id' => $hiker->id,
        'status' => Payment::DITERIMA,
        'amount' => 500000,
    ]);

    $this->actingAs($hiker)
        ->post(route('pendaki.bookings.cancellations.store', $booking), [
            'reason' => 'Saya tidak bisa mengikuti perjalanan ini.',
        ])
        ->assertRedirect(route('pendaki.bookings.show', $booking));

    $cancellation = Cancellation::query()->firstOrFail();
    expect($cancellation->refund_percent)->toBe(100)
        ->and($cancellation->refund_amount)->toBe(500000);

    $this->actingAs($manager)
        ->put(route('pengelola.cancellations.update', $cancellation), ['decision' => 'setuju'])
        ->assertRedirect(route('pengelola.cancellations.index'));

    expect($booking->refresh()->status)->toBe(Booking::DIBATALKAN)
        ->and($trip->refresh()->booked_count)->toBe(0);
});

it('calculates a fifty-percent refund at H-10 and zero without an accepted payment', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $trip = Trip::factory()->create([
        'departure_date' => today()->addDays(10),
        'return_date' => today()->addDays(12),
    ]);
    $booking = Booking::factory()->for($hiker)->for($trip)->create([
        'status' => Booking::TERKONFIRMASI,
        'total_price' => 500000,
    ]);
    Payment::factory()->for($booking)->create([
        'user_id' => $hiker->id,
        'status' => Payment::DITERIMA,
        'amount' => 400000,
    ]);

    $cancellation = app(CancellationService::class)
        ->submit($booking, $hiker, 'Contoh alasan pembatalan yang valid.');

    expect($cancellation->refund_percent)->toBe(50)
        ->and($cancellation->refund_amount)->toBe(200000);

    $unpaidTrip = Trip::factory()->create([
        'departure_date' => today()->addDays(3),
        'return_date' => today()->addDays(5),
    ]);
    $unpaidBooking = Booking::factory()->for($hiker)->for($unpaidTrip)->create([
        'status' => Booking::MENUNGGU_PEMBAYARAN,
        'total_price' => 500000,
    ]);
    $unpaidCancellation = app(CancellationService::class)
        ->submit($unpaidBooking, $hiker, 'Belum ada pembayaran diterima.');

    expect($unpaidCancellation->refund_percent)->toBe(0)
        ->and($unpaidCancellation->refund_amount)->toBe(0);
});

it('keeps the booking active when the manager rejects a cancellation', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $manager = testUser(Role::PENGELOLA);
    $trip = Trip::factory()->create(['booked_count' => 1]);
    $booking = Booking::factory()->for($hiker)->for($trip)->create([
        'status' => Booking::TERKONFIRMASI,
        'participants_count' => 1,
    ]);
    $cancellation = app(CancellationService::class)
        ->submit($booking, $hiker, 'Saya ingin membatalkan booking ini.');

    app(CancellationService::class)
        ->reject($cancellation, $manager, 'Dokumen pendukung belum lengkap.');

    expect($cancellation->refresh()->status)->toBe(Cancellation::DITOLAK)
        ->and($booking->refresh()->status)->toBe(Booking::TERKONFIRMASI)
        ->and($trip->refresh()->booked_count)->toBe(1);
});

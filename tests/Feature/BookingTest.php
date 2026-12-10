<?php

use App\Models\Booking;
use App\Models\Role;
use App\Models\Trip;

function bookingParticipant(string $name): array
{
    return [
        'name' => $name,
        'gender' => 'L',
        'birth_date' => today()->subYears(20)->toDateString(),
        'phone' => '08123456789',
        'emergency_contact' => '08129876543',
    ];
}

it('books participants atomically and updates trip capacity', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $trip = Trip::factory()->create(['quota' => 2]);

    $this->actingAs($hiker)
        ->post(route('pendaki.bookings.store'), [
            'trip_id' => $trip->id,
            'contact_phone' => '08123456789',
            'participants' => [
                bookingParticipant('Peserta Satu'),
                bookingParticipant('Peserta Dua'),
            ],
        ])
        ->assertRedirect();

    $trip->refresh();
    expect($trip->booked_count)->toBe(2)
        ->and($trip->status)->toBe(Trip::PENUH);

    $booking = Booking::query()->firstOrFail();
    expect($booking->participants_count)->toBe(2)
        ->and($booking->total_price)->toBe($trip->price * 2);
});

it('rejects bookings inside the two-day departure cutoff', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $trip = Trip::factory()->create([
        'departure_date' => today()->addDay(),
        'return_date' => today()->addDays(2),
    ]);

    $this->actingAs($hiker)
        ->post(route('pendaki.bookings.store'), [
            'trip_id' => $trip->id,
            'contact_phone' => '08123456789',
            'participants' => [bookingParticipant('Peserta Uji')],
        ])
        ->assertSessionHasErrors('trip_id');

    expect(Booking::count())->toBe(0);
});

it('rejects participants below the minimum age and more than ten participants', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $trip = Trip::factory()->create(['quota' => 20]);

    $tooYoung = bookingParticipant('Peserta Muda');
    $tooYoung['birth_date'] = today()->subYears(14)->toDateString();

    $this->actingAs($hiker)
        ->post(route('pendaki.bookings.store'), [
            'trip_id' => $trip->id,
            'contact_phone' => '08123456789',
            'participants' => [$tooYoung],
        ])
        ->assertSessionHasErrors('participants.0.birth_date');

    $participants = array_map(
        fn (int $number): array => bookingParticipant('Peserta '.$number),
        range(1, 11)
    );

    $this->post(route('pendaki.bookings.store'), [
        'trip_id' => $trip->id,
        'contact_phone' => '08123456789',
        'participants' => $participants,
    ])->assertSessionHasErrors('participants');

    expect(Booking::count())->toBe(0);
});

it('does not let a hiker view another hiker booking', function (): void {
    $owner = testUser(Role::PENDAKI);
    $otherHiker = testUser(Role::PENDAKI);
    $booking = Booking::factory()->for($owner)->create();

    $this->actingAs($otherHiker)
        ->get(route('pendaki.bookings.show', $booking))
        ->assertForbidden();
});

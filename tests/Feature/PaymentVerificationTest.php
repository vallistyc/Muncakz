<?php

use App\Models\Booking;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Trip;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

it('uploads a payment proof then allows a manager to verify it once', function (): void {
    Storage::fake('public');
    $hiker = testUser(Role::PENDAKI);
    $manager = testUser(Role::PENGELOLA);
    $trip = Trip::factory()->create(['booked_count' => 1]);
    $booking = Booking::factory()->for($hiker)->for($trip)->create([
        'participants_count' => 1,
        'total_price' => 500000,
    ]);

    $this->actingAs($hiker)
        ->post(route('pendaki.bookings.payments.store', $booking), [
            'amount' => $booking->total_price,
            'paid_at' => now()->format('Y-m-d\TH:i'),
            'proof' => UploadedFile::fake()->create('transfer.pdf', 10, 'application/pdf'),
        ])
        ->assertRedirect(route('pendaki.bookings.show', $booking));

    $booking->refresh();
    expect($booking->status)->toBe(Booking::MENUNGGU_VERIFIKASI);
    $payment = $booking->payments()->firstOrFail();
    Storage::disk('public')->assertExists($payment->proof_path);

    $this->actingAs($manager)
        ->put(route('pengelola.payments.update', $payment), ['decision' => 'terima'])
        ->assertRedirect(route('pengelola.payments.index'));

    expect($payment->refresh()->status)->toBe(Payment::DITERIMA)
        ->and($booking->refresh()->status)->toBe(Booking::TERKONFIRMASI);
    expect($payment->verified_by)->toBe($manager->id)
        ->and($payment->verified_at)->not->toBeNull();
});

it('requires a rejection note and reopens the booking for a corrected payment', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $manager = testUser(Role::PENGELOLA);
    $booking = Booking::factory()->for($hiker)->create([
        'status' => Booking::MENUNGGU_VERIFIKASI,
    ]);
    $payment = Payment::factory()->for($booking)->create(['user_id' => $hiker->id]);

    $this->actingAs($manager)
        ->put(route('pengelola.payments.update', $payment), ['decision' => 'tolak'])
        ->assertSessionHasErrors('note');

    $this->put(route('pengelola.payments.update', $payment), [
        'decision' => 'tolak',
        'note' => 'Bukti transfer tidak terbaca.',
    ])->assertRedirect(route('pengelola.payments.index'));

    expect($payment->refresh()->status)->toBe(Payment::DITOLAK)
        ->and($booking->refresh()->status)->toBe(Booking::MENUNGGU_PEMBAYARAN)
        ->and($payment->verified_by)->toBe($manager->id);

    $this->put(route('pengelola.payments.update', $payment), ['decision' => 'terima'])
        ->assertSessionHasErrors('decision');
});

it('prevents a different hiker from uploading a payment to someone else booking', function (): void {
    Storage::fake('public');
    $owner = testUser(Role::PENDAKI);
    $otherHiker = testUser(Role::PENDAKI);
    $booking = Booking::factory()->for($owner)->create();

    $this->actingAs($otherHiker)
        ->post(route('pendaki.bookings.payments.store', $booking), [
            'amount' => $booking->total_price,
            'paid_at' => now()->format('Y-m-d\TH:i'),
            'proof' => UploadedFile::fake()->create('transfer.pdf', 10, 'application/pdf'),
        ])
        ->assertForbidden();

    expect($booking->payments()->count())->toBe(0);
});

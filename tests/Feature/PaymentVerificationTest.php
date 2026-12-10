<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Mountain;
use App\Models\Payment;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function seedRoles(): void { $this->seed(RoleSeeder::class); }

    private function pendaki(): User
    {
        return User::factory()->create(['role_id' => Role::where('name', Role::PENDAKI)->value('id')]);
    }

    private function pengelola(): User
    {
        return User::factory()->create(['role_id' => Role::where('name', Role::PENGELOLA)->value('id')]);
    }

    private function bookingForPendaki(User $user): Booking
    {
        $mountain = Mountain::factory()->create();
        $trip = Trip::factory()->create([
            'mountain_id'    => $mountain->id,
            'price'          => 500000,
            'quota'          => 10,
            'booked_count'   => 0,
            'departure_date' => today()->addDays(30),
            'return_date'    => today()->addDays(32),
        ]);

        return Booking::factory()->create([
            'user_id'            => $user->id,
            'trip_id'            => $trip->id,
            'code'               => Booking::generateCode(),
            'participants_count' => 1,
            'price_per_person'   => 500000,
            'total_price'        => 500000,
            'contact_phone'      => '081200000000',
            'status'             => Booking::MENUNGGU_PEMBAYARAN,
        ]);
    }

    public function test_pendaki_can_upload_payment_proof(): void
    {
        $this->seedRoles();
        Storage::fake('public');
        $user = $this->pendaki();
        $booking = $this->bookingForPendaki($user);

        $this->actingAs($user)
            ->post(route('pendaki.bookings.payments.store', $booking), [
                'amount'  => 500000,
                'paid_at' => now()->format('Y-m-d\TH:i'),
                'proof'   => UploadedFile::fake()->create('bukti.jpg', 100, 'image/jpeg'),
            ])->assertRedirect();

        $this->assertDatabaseHas('payments', ['booking_id' => $booking->id, 'status' => Payment::MENUNGGU]);
        $this->assertEquals(Booking::MENUNGGU_VERIFIKASI, $booking->fresh()->status);
    }

    public function test_pengelola_can_accept_payment(): void
    {
        $this->seedRoles();
        $user = $this->pendaki();
        $booking = $this->bookingForPendaki($user);
        $pengelola = $this->pengelola();

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id'    => $user->id,
            'amount'     => 500000,
            'paid_at'    => now(),
            'proof_path' => 'payments/bukti.jpg',
            'status'     => Payment::MENUNGGU,
        ]);
        $booking->update(['status' => Booking::MENUNGGU_VERIFIKASI]);

        $this->actingAs($pengelola)
            ->put(route('pengelola.payments.update', $payment), ['action' => 'terima'])
            ->assertRedirect(route('pengelola.payments.index'));

        $this->assertEquals(Payment::DITERIMA, $payment->fresh()->status);
        $this->assertEquals(Booking::TERKONFIRMASI, $booking->fresh()->status);
    }

    public function test_pengelola_can_reject_payment(): void
    {
        $this->seedRoles();
        $user = $this->pendaki();
        $booking = $this->bookingForPendaki($user);
        $pengelola = $this->pengelola();

        $payment = Payment::create([
            'booking_id' => $booking->id,
            'user_id'    => $user->id,
            'amount'     => 500000,
            'paid_at'    => now(),
            'proof_path' => 'payments/bukti.jpg',
            'status'     => Payment::MENUNGGU,
        ]);
        $booking->update(['status' => Booking::MENUNGGU_VERIFIKASI]);

        $this->actingAs($pengelola)
            ->put(route('pengelola.payments.update', $payment), ['action' => 'tolak', 'note' => 'Bukti tidak jelas'])
            ->assertRedirect();

        $this->assertEquals(Payment::DITOLAK, $payment->fresh()->status);
        $this->assertEquals(Booking::MENUNGGU_PEMBAYARAN, $booking->fresh()->status);
    }
}

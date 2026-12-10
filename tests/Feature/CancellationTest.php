<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\Mountain;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CancellationTest extends TestCase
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

    private function confirmedBooking(User $user, int $daysUntilDeparture = 30): Booking
    {
        $mountain = Mountain::factory()->create();
        $trip = Trip::factory()->create([
            'mountain_id'    => $mountain->id,
            'price'          => 500000,
            'quota'          => 10,
            'booked_count'   => 1,
            'departure_date' => today()->addDays($daysUntilDeparture),
            'return_date'    => today()->addDays($daysUntilDeparture + 2),
        ]);

        return Booking::factory()->create([
            'user_id'            => $user->id,
            'trip_id'            => $trip->id,
            'code'               => Booking::generateCode(),
            'participants_count' => 1,
            'price_per_person'   => 500000,
            'total_price'        => 500000,
            'contact_phone'      => '081200000000',
            'status'             => Booking::TERKONFIRMASI,
        ]);
    }

    public function test_pendaki_can_cancel_booking(): void
    {
        $this->seedRoles();
        $user    = $this->pendaki();
        $booking = $this->confirmedBooking($user, 30);

        $this->actingAs($user)
            ->post(route('pendaki.bookings.cancellations.store', $booking), [
                'reason' => 'Ada halangan mendadak',
            ])->assertRedirect();

        $this->assertDatabaseHas('cancellations', ['booking_id' => $booking->id]);
        $this->assertEquals(Booking::DIBATALKAN, $booking->fresh()->status);
    }

    public function test_refund_100_percent_when_30_days_before(): void
    {
        $this->seedRoles();
        $user    = $this->pendaki();
        $booking = $this->confirmedBooking($user, 35);

        $this->actingAs($user)
            ->post(route('pendaki.bookings.cancellations.store', $booking), [
                'reason' => 'Berhalangan',
            ]);

        $cancellation = Cancellation::where('booking_id', $booking->id)->first();
        $this->assertEquals(100, $cancellation->refund_percent);
    }

    public function test_pengelola_can_approve_cancellation(): void
    {
        $this->seedRoles();
        $user    = $this->pendaki();
        $booking = $this->confirmedBooking($user, 30);
        $pengelola = $this->pengelola();

        $this->actingAs($user)
            ->post(route('pendaki.bookings.cancellations.store', $booking), [
                'reason' => 'Berhalangan',
            ]);

        $cancellation = Cancellation::where('booking_id', $booking->id)->first();

        $this->actingAs($pengelola)
            ->put(route('pengelola.cancellations.update', $cancellation), ['action' => 'setujui'])
            ->assertRedirect();

        $this->assertEquals(Cancellation::DISETUJUI, $cancellation->fresh()->status);
    }
}

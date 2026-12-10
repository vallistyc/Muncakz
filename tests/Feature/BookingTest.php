<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Mountain;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BookingTest extends TestCase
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

    private function openTrip(): Trip
    {
        $mountain = Mountain::factory()->create();
        return Trip::factory()->create([
            'mountain_id'    => $mountain->id,
            'status'         => Trip::BUKA,
            'quota'          => 15,
            'booked_count'   => 0,
            'price'          => 500000,
            'departure_date' => today()->addDays(30),
            'return_date'    => today()->addDays(32),
        ]);
    }

    private function validBookingData(int $tripId, int $count = 1): array
    {
        $participants = [];
        for ($i = 0; $i < $count; $i++) {
            $participants[] = [
                'name'              => 'Peserta ' . ($i + 1),
                'gender'            => 'L',
                'birth_date'        => '1990-01-01',
                'phone'             => '08120000000' . $i,
                'emergency_contact' => 'Kontak ' . ($i + 1),
            ];
        }
        return [
            'trip_id'       => $tripId,
            'contact_phone' => '081200000000',
            'participants'  => $participants,
        ];
    }

    public function test_guest_redirected_to_login_on_booking_create(): void
    {
        $this->seedRoles();
        $trip = $this->openTrip();

        $this->get(route('pendaki.bookings.create', ['trip_id' => $trip->id]))
            ->assertRedirect('/login');
    }

    public function test_booking_stores_header_and_participants(): void
    {
        $this->seedRoles();
        $trip = $this->openTrip();
        $user = $this->pendaki();

        $this->actingAs($user)
            ->post(route('pendaki.bookings.store'), $this->validBookingData($trip->id, 2))
            ->assertRedirect();

        $booking = Booking::where('user_id', $user->id)->first();
        $this->assertNotNull($booking);
        $this->assertEquals(1000000, $booking->total_price); // 2 × 500000
        $this->assertCount(2, $booking->participants);
    }

    public function test_booked_count_increases_after_booking(): void
    {
        $this->seedRoles();
        $trip = $this->openTrip();

        $this->actingAs($this->pendaki())
            ->post(route('pendaki.bookings.store'), $this->validBookingData($trip->id, 3));

        $this->assertEquals(3, $trip->fresh()->booked_count);
    }

    public function test_trip_becomes_penuh_when_quota_full(): void
    {
        $this->seedRoles();
        $mountain = Mountain::factory()->create();
        $trip = Trip::factory()->create([
            'mountain_id'  => $mountain->id,
            'status'       => Trip::BUKA,
            'quota'        => 2,
            'booked_count' => 0,
            'price'        => 500000,
            'departure_date' => today()->addDays(30),
            'return_date'    => today()->addDays(32),
        ]);

        $this->actingAs($this->pendaki())
            ->post(route('pendaki.bookings.store'), $this->validBookingData($trip->id, 2));

        $this->assertEquals(Trip::PENUH, $trip->fresh()->status);
    }

    public function test_participant_under_15_rejected(): void
    {
        $this->seedRoles();
        $trip = $this->openTrip();
        $data = $this->validBookingData($trip->id);
        $data['participants'][0]['birth_date'] = today()->subYears(10)->format('Y-m-d');

        $this->actingAs($this->pendaki())
            ->post(route('pendaki.bookings.store'), $data)
            ->assertSessionHasErrors();
    }

    public function test_more_than_10_participants_rejected(): void
    {
        $this->seedRoles();
        $trip = $this->openTrip();
        $data = $this->validBookingData($trip->id, 11);

        $this->actingAs($this->pendaki())
            ->post(route('pendaki.bookings.store'), $data)
            ->assertSessionHasErrors('participants');
    }

    public function test_closed_trip_cannot_be_booked(): void
    {
        $this->seedRoles();
        $mountain = Mountain::factory()->create();
        $trip = Trip::factory()->create([
            'mountain_id'    => $mountain->id,
            'status'         => Trip::DITUTUP,
            'quota'          => 10,
            'booked_count'   => 0,
            'price'          => 500000,
            'departure_date' => today()->addDays(30),
            'return_date'    => today()->addDays(32),
        ]);

        $this->actingAs($this->pendaki())
            ->post(route('pendaki.bookings.store'), $this->validBookingData($trip->id))
            ->assertSessionHasErrors();
    }

    public function test_pendaki_b_cannot_view_booking_of_pendaki_a(): void
    {
        $this->seedRoles();
        $trip = $this->openTrip();
        $pendakiA = $this->pendaki();
        $pendakiB = $this->pendaki();

        $booking = Booking::factory()->create([
            'user_id'            => $pendakiA->id,
            'trip_id'            => $trip->id,
            'code'               => Booking::generateCode(),
            'participants_count' => 1,
            'price_per_person'   => 500000,
            'total_price'        => 500000,
            'contact_phone'      => '081200000000',
            'status'             => Booking::MENUNGGU_PEMBAYARAN,
        ]);

        $this->actingAs($pendakiB)
            ->get(route('pendaki.bookings.show', $booking))
            ->assertForbidden();
    }

    public function test_total_price_equals_price_times_participants(): void
    {
        $this->seedRoles();
        $trip = $this->openTrip(); // price = 500000

        $this->actingAs($this->pendaki())
            ->post(route('pendaki.bookings.store'), $this->validBookingData($trip->id, 3));

        $booking = Booking::latest()->first();
        $this->assertEquals(500000 * 3, $booking->total_price);
    }
}

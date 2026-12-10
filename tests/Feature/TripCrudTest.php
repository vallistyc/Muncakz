<?php

namespace Tests\Feature;

use App\Models\Mountain;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class TripCrudTest extends TestCase
{
    use RefreshDatabase;

    private function pengelola(): User
    {
        $this->seed(RoleSeeder::class);
        return User::factory()->pengelola()->create();
    }

    private function validTripData(int $mountainId): array
    {
        return [
            'mountain_id'    => $mountainId,
            'title'          => 'Open Trip Test',
            'departure_date' => today()->addDays(10)->format('Y-m-d'),
            'return_date'    => today()->addDays(12)->format('Y-m-d'),
            'meeting_point'  => 'Terminal Bungurasih',
            'price'          => 500000,
            'quota'          => 15,
            'difficulty'     => 'menengah',
            'status'         => 'buka',
        ];
    }

    public function test_pengelola_can_create_trip(): void
    {
        $mountain = Mountain::factory()->create();

        $this->actingAs($this->pengelola())
            ->post(route('pengelola.trips.store'), $this->validTripData($mountain->id))
            ->assertRedirect(route('pengelola.trips.index'));

        $this->assertDatabaseHas('trips', ['title' => 'Open Trip Test']);
    }

    public function test_return_date_before_departure_rejected(): void
    {
        $mountain = Mountain::factory()->create();
        $data = $this->validTripData($mountain->id);
        $data['return_date'] = today()->addDays(5)->format('Y-m-d'); // before departure

        $this->actingAs($this->pengelola())
            ->post(route('pengelola.trips.store'), $data)
            ->assertSessionHasErrors('return_date');
    }

    public function test_quota_below_booked_count_rejected(): void
    {
        $mountain = Mountain::factory()->create();
        $trip = Trip::factory()->create(['mountain_id' => $mountain->id, 'quota' => 15, 'booked_count' => 5]);

        $data = $this->validTripData($mountain->id);
        $data['quota'] = 3; // below booked_count=5

        $this->actingAs($this->pengelola())
            ->put(route('pengelola.trips.update', $trip), $data)
            ->assertSessionHasErrors('quota');
    }

    public function test_search_trips_by_title(): void
    {
        $mountain = Mountain::factory()->create();
        Trip::factory()->create(['mountain_id' => $mountain->id, 'title' => 'Open Trip Semeru Spesial']);
        Trip::factory()->create(['mountain_id' => $mountain->id, 'title' => 'Open Trip Rinjani Biasa']);

        $this->actingAs($this->pengelola())
            ->get(route('pengelola.trips.index', ['q' => 'Semeru']))
            ->assertSee('Semeru Spesial')
            ->assertDontSee('Rinjani Biasa');
    }

    public function test_delete_trip_without_bookings(): void
    {
        $mountain = Mountain::factory()->create();
        $trip = Trip::factory()->create(['mountain_id' => $mountain->id]);

        $this->actingAs($this->pengelola())
            ->delete(route('pengelola.trips.destroy', $trip))
            ->assertRedirect(route('pengelola.trips.index'));

        $this->assertDatabaseMissing('trips', ['id' => $trip->id]);
    }
}

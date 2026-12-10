<?php

namespace Tests\Feature;

use App\Models\Mountain;
use App\Models\Role;
use App\Models\Trip;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GuestCatalogTest extends TestCase
{
    use RefreshDatabase;

    public function test_home_accessible_by_guest(): void
    {
        $this->seed(RoleSeeder::class);
        $this->get(route('home'))->assertOk();
    }

    public function test_trips_catalog_accessible(): void
    {
        $this->seed(RoleSeeder::class);
        $this->get(route('trips'))->assertOk();
    }

    public function test_trip_detail_accessible(): void
    {
        $this->seed(RoleSeeder::class);
        $mountain = Mountain::factory()->create();
        $trip = Trip::factory()->create([
            'mountain_id'    => $mountain->id,
            'departure_date' => today()->addDays(10),
            'return_date'    => today()->addDays(12),
        ]);

        $this->get(route('trips.show', $trip))->assertOk()->assertSee($trip->title);
    }

    public function test_trips_search_works(): void
    {
        $this->seed(RoleSeeder::class);
        $mountain = Mountain::factory()->create();
        Trip::factory()->create([
            'mountain_id'    => $mountain->id,
            'title'          => 'Open Trip Semeru Spesial',
            'status'         => Trip::BUKA,
            'departure_date' => today()->addDays(10),
            'return_date'    => today()->addDays(12),
        ]);
        Trip::factory()->create([
            'mountain_id'    => $mountain->id,
            'title'          => 'Open Trip Rinjani Biasa',
            'status'         => Trip::BUKA,
            'departure_date' => today()->addDays(10),
            'return_date'    => today()->addDays(12),
        ]);

        $this->get(route('trips', ['q' => 'Semeru']))
            ->assertSee('Semeru Spesial')
            ->assertDontSee('Rinjani Biasa');
    }

    public function test_mountains_catalog_accessible(): void
    {
        $this->seed(RoleSeeder::class);
        $this->get(route('mountains'))->assertOk();
    }

    public function test_gears_catalog_accessible(): void
    {
        $this->seed(RoleSeeder::class);
        $this->get(route('gears'))->assertOk();
    }
}

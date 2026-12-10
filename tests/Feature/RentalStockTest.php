<?php

namespace Tests\Feature;

use App\Models\Gear;
use App\Models\Rental;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalStockTest extends TestCase
{
    use RefreshDatabase;

    private function pendaki(): User
    {
        $this->seed(RoleSeeder::class);
        return User::factory()->create(['role_id' => Role::where('name', Role::PENDAKI)->value('id')]);
    }

    private function pengelola(): User
    {
        $this->seed(RoleSeeder::class);
        return User::factory()->create(['role_id' => Role::where('name', Role::PENGELOLA)->value('id')]);
    }

    public function test_rental_decrements_stock(): void
    {
        $user  = $this->pendaki();
        $gear  = Gear::factory()->create(['stock' => 10, 'price_per_day' => 25000]);

        $this->actingAs($user)->post(route('pendaki.rentals.store'), [
            'start_date' => today()->addDays(5)->format('Y-m-d'),
            'end_date'   => today()->addDays(7)->format('Y-m-d'),
            'items'      => [['gear_id' => $gear->id, 'qty' => 3]],
        ])->assertRedirect();

        $this->assertEquals(7, $gear->fresh()->stock);
    }

    public function test_rental_exceeding_stock_rejected(): void
    {
        $user = $this->pendaki();
        $gear = Gear::factory()->create(['stock' => 2, 'price_per_day' => 25000]);

        $this->actingAs($user)->post(route('pendaki.rentals.store'), [
            'start_date' => today()->addDays(5)->format('Y-m-d'),
            'end_date'   => today()->addDays(7)->format('Y-m-d'),
            'items'      => [['gear_id' => $gear->id, 'qty' => 5]],
        ])->assertSessionHasErrors();
    }

    public function test_pengelola_approve_rental(): void
    {
        $user    = $this->pendaki();
        $gear    = Gear::factory()->create(['stock' => 10, 'price_per_day' => 25000]);
        $pengelola = $this->pengelola();

        $this->actingAs($user)->post(route('pendaki.rentals.store'), [
            'start_date' => today()->addDays(5)->format('Y-m-d'),
            'end_date'   => today()->addDays(7)->format('Y-m-d'),
            'items'      => [['gear_id' => $gear->id, 'qty' => 2]],
        ]);

        $rental = Rental::latest()->first();

        $this->actingAs($pengelola)
            ->put(route('pengelola.rentals.update', $rental), ['action' => 'setujui'])
            ->assertRedirect();

        $this->assertEquals(Rental::DISETUJUI, $rental->fresh()->status);
    }
}

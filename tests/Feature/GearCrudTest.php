<?php

namespace Tests\Feature;

use App\Models\Gear;
use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GearCrudTest extends TestCase
{
    use RefreshDatabase;

    private function pengelola(): User
    {
        $this->seed(RoleSeeder::class);
        return User::factory()->pengelola()->create();
    }

    public function test_pengelola_can_create_gear(): void
    {
        $this->actingAs($this->pengelola())
            ->post(route('pengelola.gears.store'), [
                'name'          => 'Tenda Test',
                'category'      => 'Tenda',
                'price_per_day' => 50000,
                'stock'         => 10,
            ])->assertRedirect(route('pengelola.gears.index'));

        $this->assertDatabaseHas('gears', ['name' => 'Tenda Test']);
    }

    public function test_negative_stock_rejected(): void
    {
        $this->actingAs($this->pengelola())
            ->post(route('pengelola.gears.store'), [
                'name'          => 'Tenda Negative',
                'category'      => 'Tenda',
                'price_per_day' => 50000,
                'stock'         => -1,
            ])->assertSessionHasErrors('stock');
    }

    public function test_duplicate_name_rejected(): void
    {
        Gear::factory()->create(['name' => 'Tenda Dome']);

        $this->actingAs($this->pengelola())
            ->post(route('pengelola.gears.store'), [
                'name'          => 'Tenda Dome',
                'category'      => 'Tenda',
                'price_per_day' => 50000,
                'stock'         => 5,
            ])->assertSessionHasErrors('name');
    }

    public function test_filter_by_category(): void
    {
        Gear::factory()->create(['name' => 'Tenda Dome 4P', 'category' => 'Tenda']);
        Gear::factory()->create(['name' => 'Sleeping Bag', 'category' => 'Tidur']);

        $this->actingAs($this->pengelola())
            ->get(route('pengelola.gears.index', ['category' => 'Tenda']))
            ->assertSee('Tenda Dome 4P')
            ->assertDontSee('Sleeping Bag');
    }

    public function test_delete_gear_without_rentals(): void
    {
        $gear = Gear::factory()->create();

        $this->actingAs($this->pengelola())
            ->delete(route('pengelola.gears.destroy', $gear))
            ->assertRedirect(route('pengelola.gears.index'));

        $this->assertDatabaseMissing('gears', ['id' => $gear->id]);
    }
}

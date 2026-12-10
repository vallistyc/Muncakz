<?php

namespace Tests\Feature;

use App\Models\Mountain;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MountainCrudTest extends TestCase
{
    use RefreshDatabase;

    private function pengelola(): User
    {
        $this->seed(RoleSeeder::class);
        return User::factory()->pengelola()->create();
    }

    private function pendaki(): User
    {
        $this->seed(RoleSeeder::class);
        return User::factory()->create(['role_id' => Role::where('name', Role::PENDAKI)->value('id')]);
    }

    public function test_pengelola_can_create_mountain(): void
    {
        $this->actingAs($this->pengelola())
            ->post(route('pengelola.mountains.store'), [
                'name'           => 'Gunung Test',
                'province'       => 'Jawa Timur',
                'elevation_masl' => 3000,
            ])->assertRedirect(route('pengelola.mountains.index'));

        $this->assertDatabaseHas('mountains', ['name' => 'Gunung Test']);
    }

    public function test_empty_name_rejected(): void
    {
        $this->actingAs($this->pengelola())
            ->post(route('pengelola.mountains.store'), [
                'name'           => '',
                'province'       => 'Jawa Timur',
                'elevation_masl' => 3000,
            ])->assertSessionHasErrors('name');
    }

    public function test_elevation_out_of_range_rejected(): void
    {
        $this->actingAs($this->pengelola())
            ->post(route('pengelola.mountains.store'), [
                'name'           => 'Test',
                'province'       => 'Jawa Timur',
                'elevation_masl' => 50,
            ])->assertSessionHasErrors('elevation_masl');
    }

    public function test_duplicate_name_rejected(): void
    {
        Mountain::factory()->create(['name' => 'Semeru']);

        $this->actingAs($this->pengelola())
            ->post(route('pengelola.mountains.store'), [
                'name'           => 'Semeru',
                'province'       => 'Jawa Timur',
                'elevation_masl' => 3676,
            ])->assertSessionHasErrors('name');
    }

    public function test_update_mountain(): void
    {
        $mountain = Mountain::factory()->create();

        $this->actingAs($this->pengelola())
            ->put(route('pengelola.mountains.update', $mountain), [
                'name'           => 'Semeru Updated',
                'province'       => 'Jawa Timur',
                'elevation_masl' => 3676,
            ])->assertRedirect(route('pengelola.mountains.index'));

        $this->assertDatabaseHas('mountains', ['name' => 'Semeru Updated']);
    }

    public function test_search_returns_matching_mountains(): void
    {
        Mountain::factory()->create(['name' => 'Gunung Semeru']);
        Mountain::factory()->create(['name' => 'Gunung Rinjani']);

        $response = $this->actingAs($this->pengelola())
            ->get(route('pengelola.mountains.index', ['q' => 'Semeru']));

        $response->assertSee('Semeru')->assertDontSee('Rinjani');
    }

    public function test_delete_mountain_without_trips(): void
    {
        $mountain = Mountain::factory()->create();

        $this->actingAs($this->pengelola())
            ->delete(route('pengelola.mountains.destroy', $mountain))
            ->assertRedirect(route('pengelola.mountains.index'));

        $this->assertDatabaseMissing('mountains', ['id' => $mountain->id]);
    }

    public function test_delete_mountain_with_trips_rejected(): void
    {
        $mountain = Mountain::factory()->create();
        Trip::factory()->create(['mountain_id' => $mountain->id]);

        $this->actingAs($this->pengelola())
            ->delete(route('pengelola.mountains.destroy', $mountain))
            ->assertSessionHas('error');

        $this->assertDatabaseHas('mountains', ['id' => $mountain->id]);
    }

    public function test_pendaki_gets_403(): void
    {
        Mountain::factory()->create();

        $this->actingAs($this->pendaki())
            ->get(route('pengelola.mountains.index'))
            ->assertStatus(403);
    }
}

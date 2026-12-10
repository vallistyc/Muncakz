<?php

use App\Models\Gear;
use App\Models\Rental;
use App\Models\Role;

it('allows a manager to create gear with non-negative stock', function (): void {
    $this->actingAs(testUser(Role::PENGELOLA))
        ->post(route('pengelola.gears.store'), [
            'name' => 'Carrier Uji',
            'category' => 'Tas',
            'price_per_day' => 25000,
            'stock' => 3,
            'description' => 'Carrier untuk pengujian.',
        ])
        ->assertRedirect(route('pengelola.gears.index'));

    $this->assertDatabaseHas('gears', ['name' => 'Carrier Uji', 'stock' => 3]);
});

it('protects gear that has rental history from deletion', function (): void {
    $manager = testUser(Role::PENGELOLA);
    $gear = Gear::factory()->create();
    $rental = Rental::factory()->create();
    $rental->items()->create([
        'gear_id' => $gear->id,
        'qty' => 1,
        'price_per_day' => $gear->price_per_day,
        'subtotal' => $gear->price_per_day,
    ]);

    $this->actingAs($manager)
        ->delete(route('pengelola.gears.destroy', $gear))
        ->assertRedirect();

    expect($gear->fresh())->not->toBeNull();
});

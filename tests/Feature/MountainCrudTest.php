<?php

use App\Models\Mountain;
use App\Models\Role;
use App\Models\Trip;

it('allows managers to add a mountain and denies hikers', function (): void {
    $payload = [
        'name' => 'Gunung Uji',
        'province' => 'Jawa Timur',
        'regency' => 'Malang',
        'elevation_masl' => 2400,
        'basecamp' => 'Desa Uji',
        'description' => 'Gunung untuk pengujian.',
    ];

    $this->actingAs(testUser(Role::PENGELOLA))
        ->post(route('pengelola.mountains.store'), $payload)
        ->assertRedirect(route('pengelola.mountains.index'));

    $this->assertDatabaseHas('mountains', ['name' => 'Gunung Uji']);

    $this->actingAs(testUser(Role::PENDAKI))
        ->post(route('pengelola.mountains.store'), [...$payload, 'name' => 'Gunung Terlarang'])
        ->assertForbidden();

    expect(Mountain::where('name', 'Gunung Terlarang')->exists())->toBeFalse();
});

it('protects mountains that are already used by trips from deletion', function (): void {
    $manager = testUser(Role::PENGELOLA);
    $mountain = Mountain::factory()->create();
    Trip::factory()->for($mountain)->create();

    $this->actingAs($manager)
        ->delete(route('pengelola.mountains.destroy', $mountain))
        ->assertRedirect();

    expect($mountain->fresh())->not->toBeNull();
});

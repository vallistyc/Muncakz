<?php

use App\Models\Gear;
use App\Models\Rental;
use App\Models\Role;
use App\Services\RentalService;
use Illuminate\Support\Facades\DB;

it('deducts rental stock only on approval and restores it on return', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $manager = testUser(Role::PENGELOLA);
    $gear = Gear::factory()->create(['stock' => 2, 'price_per_day' => 10000]);

    $this->actingAs($hiker)
        ->post(route('pendaki.rentals.store'), [
            'start_date' => today()->toDateString(),
            'end_date' => today()->addDay()->toDateString(),
            'items' => [['gear_id' => $gear->id, 'qty' => 1]],
        ])
        ->assertRedirect();

    $rental = Rental::query()->firstOrFail();
    expect($gear->refresh()->stock)->toBe(2)
        ->and($rental->total_price)->toBe(20000);

    $this->actingAs($manager)
        ->put(route('pengelola.rentals.update', $rental), ['decision' => 'setuju'])
        ->assertRedirect(route('pengelola.rentals.show', $rental));

    expect($gear->refresh()->stock)->toBe(1);

    $this->actingAs($manager)
        ->post(route('pengelola.rentals.return.store', $rental), [
            'returned_at' => today()->toDateString(),
            'condition' => 'baik',
            'damage_fee' => 0,
        ])
        ->assertRedirect(route('pengelola.rentals.show', $rental));

    expect($gear->refresh()->stock)->toBe(2)
        ->and($rental->refresh()->status)->toBe(Rental::DIKEMBALIKAN);
});

it('does not partially deduct stock when approval finds an unavailable item', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $manager = testUser(Role::PENGELOLA);
    $available = Gear::factory()->create(['stock' => 2]);
    $contended = Gear::factory()->create(['stock' => 1]);
    $rental = app(RentalService::class)->create($hiker, [
        'start_date' => today()->toDateString(),
        'end_date' => today()->toDateString(),
        'items' => [
            ['gear_id' => $available->id, 'qty' => 1],
            ['gear_id' => $contended->id, 'qty' => 1],
        ],
    ]);
    DB::table('gears')->where('id', $contended->id)->update(['stock' => 0]);

    $this->actingAs($manager)
        ->put(route('pengelola.rentals.update', $rental), ['decision' => 'setuju'])
        ->assertSessionHasErrors('decision');

    expect($available->refresh()->stock)->toBe(2)
        ->and($contended->refresh()->stock)->toBe(0)
        ->and($rental->refresh()->status)->toBe(Rental::DIAJUKAN);
});

it('calculates late and damage fines and restores the rented quantity', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $manager = testUser(Role::PENGELOLA);
    $gear = Gear::factory()->create(['stock' => 2, 'price_per_day' => 10000]);
    $rental = app(RentalService::class)->create($hiker, [
        'start_date' => today()->subDays(5)->toDateString(),
        'end_date' => today()->subDays(3)->toDateString(),
        'items' => [['gear_id' => $gear->id, 'qty' => 2]],
    ]);
    app(RentalService::class)->approve($rental, $manager);

    $returned = app(RentalService::class)->returnGear($rental, $manager, [
        'returned_at' => today()->toDateString(),
        'condition' => 'rusak_ringan',
        'damage_fee' => 5000,
    ]);

    expect($returned->late_days)->toBe(3)
        ->and($returned->late_fee)->toBe(60000)
        ->and($returned->fine_amount)->toBe(65000)
        ->and($gear->refresh()->stock)->toBe(2)
        ->and($rental->refresh()->status)->toBe(Rental::DIKEMBALIKAN);
});

it('does not let a hiker view another hiker rental', function (): void {
    $owner = testUser(Role::PENDAKI);
    $otherHiker = testUser(Role::PENDAKI);
    $rental = Rental::factory()->for($owner)->create();

    $this->actingAs($otherHiker)
        ->get(route('pendaki.rentals.show', $rental))
        ->assertForbidden();
});

it('enforces the fourteen-day maximum rental period', function (): void {
    $hiker = testUser(Role::PENDAKI);
    $gear = Gear::factory()->create();

    $this->actingAs($hiker)
        ->post(route('pendaki.rentals.store'), [
            'start_date' => today()->toDateString(),
            'end_date' => today()->addDays(14)->toDateString(),
            'items' => [['gear_id' => $gear->id, 'qty' => 1]],
        ])
        ->assertSessionHasErrors('end_date');

    expect(Rental::count())->toBe(0);
});

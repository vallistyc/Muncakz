<?php

use App\Models\Role;

it('keeps the manager dashboard behind authentication and role checks', function (): void {
    $this->get(route('pengelola.dashboard'))->assertRedirect(route('login'));

    $hiker = testUser(Role::PENDAKI);
    $this->actingAs($hiker)
        ->get(route('pengelola.dashboard'))
        ->assertForbidden();

    $manager = testUser(Role::PENGELOLA);
    $this->actingAs($manager)
        ->get(route('pengelola.dashboard'))
        ->assertOk();
});

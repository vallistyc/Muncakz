<?php

use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('the application returns a successful response', function () {
    $this->seed(RoleSeeder::class);
    $response = $this->get('/');
    $response->assertStatus(200);
});

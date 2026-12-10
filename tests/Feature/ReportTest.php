<?php

namespace Tests\Feature;

use App\Models\Role;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_pengelola_can_access_report(): void
    {
        $this->seed(RoleSeeder::class);
        $pengelola = User::factory()->pengelola()->create();

        $this->actingAs($pengelola)
            ->get(route('pengelola.reports.index'))
            ->assertOk();
    }

    public function test_pendaki_cannot_access_report(): void
    {
        $this->seed(RoleSeeder::class);
        $pendaki = User::factory()->create(['role_id' => Role::where('name', Role::PENDAKI)->value('id')]);

        $this->actingAs($pendaki)
            ->get(route('pengelola.reports.index'))
            ->assertForbidden();
    }

    public function test_guest_cannot_access_report(): void
    {
        $this->get(route('pengelola.reports.index'))->assertRedirect('/login');
    }
}

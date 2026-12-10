<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Role;
use App\Models\Trip;
use App\Models\User;
use Database\Seeders\RoleSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RbacTest extends TestCase
{
    use RefreshDatabase;

    private function seedRoles(): void
    {
        $this->seed(RoleSeeder::class);
    }

    private function pendaki(): User
    {
        return User::factory()->create(['role_id' => Role::where('name', Role::PENDAKI)->value('id')]);
    }

    private function pengelola(): User
    {
        return User::factory()->create(['role_id' => Role::where('name', Role::PENGELOLA)->value('id')]);
    }

    public function test_pengelola_cannot_access_pendaki_dashboard(): void
    {
        $this->seedRoles();
        $this->actingAs($this->pengelola())->get('/pendaki/dashboard')->assertStatus(403);
    }

    public function test_pendaki_cannot_access_pengelola_dashboard(): void
    {
        $this->seedRoles();
        $this->actingAs($this->pendaki())->get('/pengelola/dashboard')->assertStatus(403);
    }

    public function test_login_pengelola_redirects_to_pengelola_dashboard(): void
    {
        $this->seedRoles();
        $user = User::factory()->pengelola()->create(['password' => 'password']);

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('pengelola.dashboard'));
    }

    public function test_login_pendaki_redirects_to_pendaki_dashboard(): void
    {
        $this->seedRoles();
        $user = $this->pendaki();

        $this->post('/login', ['email' => $user->email, 'password' => 'password'])
            ->assertRedirect(route('pendaki.dashboard'));
    }

    public function test_register_creates_pendaki_role(): void
    {
        $this->seedRoles();

        $this->post('/register', [
            'name'                  => 'Test User',
            'email'                 => 'test@test.com',
            'phone'                 => '081200000001',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('pendaki.dashboard'));

        $user = User::where('email', 'test@test.com')->first();
        $this->assertEquals(Role::PENDAKI, $user->role->name);
    }

    public function test_register_with_pengelola_role_id_still_creates_pendaki(): void
    {
        $this->seedRoles();
        $pengelolaRoleId = Role::where('name', Role::PENGELOLA)->value('id');

        $this->post('/register', [
            'name'                  => 'Hacker',
            'email'                 => 'hack@test.com',
            'phone'                 => '081200000002',
            'password'              => 'password123',
            'password_confirmation' => 'password123',
            'role_id'               => $pengelolaRoleId,
        ]);

        $user = User::where('email', 'hack@test.com')->first();
        $this->assertEquals(Role::PENDAKI, $user->role->name);
    }

    public function test_login_wrong_password_shows_error(): void
    {
        $this->seedRoles();
        $user = $this->pendaki();

        $this->post('/login', ['email' => $user->email, 'password' => 'wrong_password'])
            ->assertSessionHasErrors('email');
    }

    public function test_guest_redirected_to_login_on_protected_route(): void
    {
        $this->seedRoles();
        $this->get('/pendaki/dashboard')->assertRedirect('/login');
    }
}

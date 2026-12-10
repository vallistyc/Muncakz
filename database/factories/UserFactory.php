<?php

namespace Database\Factories;

use App\Models\Role;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class UserFactory extends Factory
{
    protected static ?string $password;

    public function definition(): array
    {
        return ['name' => fake()->name(), 'email' => fake()->unique()->safeEmail(), 'phone' => '08'.fake()->numerify('#########'), 'email_verified_at' => now(), 'password' => static::$password ??= Hash::make('password'), 'remember_token' => Str::random(10), 'role_id' => fn () => Role::firstOrCreate(['name' => Role::PENDAKI], ['label' => 'Pendaki'])->id];
    }

    public function pengelola(): static
    {
        return $this->state(fn (array $a) => ['role_id' => Role::firstOrCreate(['name' => Role::PENGELOLA], ['label' => 'Pengelola'])->id]);
    }

    public function unverified(): static
    {
        return $this->state(fn (array $a) => ['email_verified_at' => null]);
    }
}

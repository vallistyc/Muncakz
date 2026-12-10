<?php

namespace Database\Seeders;

use App\Models\Role;
use App\Models\User;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        $pengelola = Role::where('name', Role::PENGELOLA)->value('id');
        $pendaki = Role::where('name', Role::PENDAKI)->value('id');

        $akun = [
            ['Pengelola Open Trip', 'pengelola@opentrip.test', $pengelola],
            ['Pendaki Satu',        'pendaki@opentrip.test',   $pendaki],
            ['Pendaki Dua',         'pendaki2@opentrip.test',  $pendaki],
        ];

        foreach ($akun as [$name, $email, $roleId]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'phone' => '081200000000', 'password' => 'password', 'role_id' => $roleId]
            );
        }
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Role;
use App\Models\User;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $pengelola = Role::where('name', Role::PENGELOLA)->value('id');
        $pendaki   = Role::where('name', Role::PENDAKI)->value('id');
        $akun = [
            ['Pengelola Open Trip', 'pengelola@opentrip.test', $pengelola],
            ['Pendaki Satu',        'pendaki@opentrip.test',   $pendaki],
            ['Pendaki Dua',         'pendaki2@opentrip.test',  $pendaki],
        ];
        foreach ($akun as [$name, $email, $roleId]) {
            User::updateOrCreate(
                ['email' => $email],
                ['name' => $name, 'phone' => '081200000000', 'password' => 'Iv4ldh10', 'role_id' => $roleId]
            );
        }

    }
}

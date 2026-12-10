<?php

namespace Database\Seeders;

use App\Models\Role;
use Illuminate\Database\Seeder;

class RoleSeeder extends Seeder
{
    public function run(): void
    {
        Role::updateOrCreate(['name' => Role::PENGELOLA], ['label' => 'Pengelola']);
        Role::updateOrCreate(['name' => Role::PENDAKI], ['label' => 'Pendaki']);
    }
}

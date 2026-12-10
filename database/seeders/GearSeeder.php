<?php

namespace Database\Seeders;

use App\Models\Gear;
use Illuminate\Database\Seeder;

class GearSeeder extends Seeder
{
    public function run(): void
    {
        $gears = [
            ['name' => 'Tenda Dome 4P',      'category' => 'Tenda',      'price_per_day' => 50000, 'stock' => 10],
            ['name' => 'Carrier 60L',         'category' => 'Tas',        'price_per_day' => 30000, 'stock' => 15],
            ['name' => 'Sleeping Bag',        'category' => 'Tidur',      'price_per_day' => 20000, 'stock' => 20],
            ['name' => 'Matras',              'category' => 'Tidur',      'price_per_day' => 10000, 'stock' => 20],
            ['name' => 'Kompor Portable',     'category' => 'Masak',      'price_per_day' => 15000, 'stock' => 12],
            ['name' => 'Nesting',             'category' => 'Masak',      'price_per_day' => 10000, 'stock' => 15],
            ['name' => 'Trekking Pole',       'category' => 'Aksesoris',  'price_per_day' => 15000, 'stock' => 20],
            ['name' => 'Headlamp',            'category' => 'Aksesoris',  'price_per_day' => 10000, 'stock' => 20],
            ['name' => 'Jas Hujan',           'category' => 'Pakaian',    'price_per_day' => 15000, 'stock' => 15],
        ];

        foreach ($gears as $row) {
            Gear::updateOrCreate(['name' => $row['name']], $row);
        }
    }
}

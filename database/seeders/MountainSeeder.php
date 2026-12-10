<?php

namespace Database\Seeders;

use App\Models\Mountain;
use Illuminate\Database\Seeder;

class MountainSeeder extends Seeder
{
    public function run(): void
    {
        $mountains = [
            ['name' => 'Semeru',       'province' => 'Jawa Timur',  'regency' => 'Lumajang',          'elevation_masl' => 3676, 'basecamp' => 'Ranu Pane'],
            ['name' => 'Rinjani',      'province' => 'NTB',         'regency' => 'Lombok Utara',       'elevation_masl' => 3726, 'basecamp' => 'Senaru'],
            ['name' => 'Merapi',       'province' => 'Jawa Tengah', 'regency' => 'Sleman',             'elevation_masl' => 2930, 'basecamp' => 'Selo'],
            ['name' => 'Merbabu',      'province' => 'Jawa Tengah', 'regency' => 'Boyolali',           'elevation_masl' => 3142, 'basecamp' => 'Wekas'],
            ['name' => 'Prau',         'province' => 'Jawa Tengah', 'regency' => 'Wonosobo',           'elevation_masl' => 2565, 'basecamp' => 'Patak Banteng'],
            ['name' => 'Papandayan',   'province' => 'Jawa Barat',  'regency' => 'Garut',              'elevation_masl' => 2665, 'basecamp' => 'Camp David'],
            ['name' => 'Kerinci',      'province' => 'Jambi',       'regency' => 'Kerinci',            'elevation_masl' => 3805, 'basecamp' => 'Kersik Tuo'],
            ['name' => 'Latimojong',   'province' => 'Sulawesi Selatan', 'regency' => 'Enrekang',      'elevation_masl' => 3478, 'basecamp' => 'Karangan'],
        ];

        foreach ($mountains as $row) {
            Mountain::updateOrCreate(['name' => $row['name']], $row);
        }
    }
}

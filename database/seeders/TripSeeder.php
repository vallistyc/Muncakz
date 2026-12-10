<?php

namespace Database\Seeders;

use App\Models\Mountain;
use App\Models\Trip;
use Illuminate\Database\Seeder;

class TripSeeder extends Seeder
{
    public function run(): void
    {
        $trips = [
            ['mountain' => 'Semeru',     'title' => 'Open Trip Semeru - Atap Jawa',       'days' => 10,  'price' => 1800000, 'quota' => 12, 'difficulty' => 'sulit'],
            ['mountain' => 'Rinjani',    'title' => 'Open Trip Rinjani - Surga Tersembunyi', 'days' => 14, 'price' => 1500000, 'quota' => 10, 'difficulty' => 'sulit'],
            ['mountain' => 'Merapi',     'title' => 'Open Trip Merapi - Melihat Kawah',   'days' => 24,  'price' => 850000,  'quota' => 15, 'difficulty' => 'menengah'],
            ['mountain' => 'Merbabu',    'title' => 'Open Trip Merbabu - Padang Sabana',  'days' => 30,  'price' => 750000,  'quota' => 20, 'difficulty' => 'menengah'],
            ['mountain' => 'Prau',       'title' => 'Open Trip Prau - Golden Sunrise',    'days' => 36,  'price' => 450000,  'quota' => 20, 'difficulty' => 'pemula'],
            ['mountain' => 'Papandayan', 'title' => 'Open Trip Papandayan - Kawah Ngebul','days' => 42,  'price' => 500000,  'quota' => 18, 'difficulty' => 'pemula'],
            ['mountain' => 'Kerinci',    'title' => 'Open Trip Kerinci - Tertinggi Sumatera', 'days' => 50, 'price' => 1600000, 'quota' => 10, 'difficulty' => 'sulit'],
            ['mountain' => 'Latimojong', 'title' => 'Open Trip Latimojong - Sulawesi Ekspedisi', 'days' => 60, 'price' => 1200000, 'quota' => 12, 'difficulty' => 'menengah'],
        ];

        foreach ($trips as $data) {
            $mountain = Mountain::where('name', $data['mountain'])->first();
            if (! $mountain) {
                continue;
            }

            Trip::updateOrCreate(
                ['title' => $data['title']],
                [
                    'mountain_id'    => $mountain->id,
                    'departure_date' => today()->addDays($data['days']),
                    'return_date'    => today()->addDays($data['days'] + 2),
                    'meeting_point'  => 'Terminal Bungurasih, Surabaya',
                    'price'          => $data['price'],
                    'quota'          => $data['quota'],
                    'difficulty'     => $data['difficulty'],
                    'status'         => Trip::BUKA,
                    'description'    => 'Open trip ke ' . $data['mountain'] . ' bersama pemandu berpengalaman.',
                ]
            );
        }
    }
}

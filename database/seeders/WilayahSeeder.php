<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Wilayah;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstWilayah = Wilayah::create([
            'namaWilayah' => 'PULAU PINANG/PERLIS',
        ]);

        $secondWilayah = Wilayah::create([
            'namaWilayah' => 'KEDAH',
        ]);

        $thirdWilayah = Wilayah::create([
            'namaWilayah' => 'PERAK',
        ]);

        $fourthWilayah = Wilayah::create([
            'namaWilayah' => 'KELANTAN',
        ]);

        $fifthWilayah = Wilayah::create([
            'namaWilayah' => 'SABAH',
        ]);

        $sixthWilayah = Wilayah::create([
            'namaWilayah' => 'TERENGGANU',
        ]);
    }
}

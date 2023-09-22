<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cawangan;

class CawanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstCawangan = Cawangan::create([
            'wilayahId' => '1',
            'namaCawangan' => 'TASEK GELUGOR',
        ]);

        $secondCawangan = Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'ALOR SETAR',
        ]);

        $thirdCawangan = Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'PULAU PINANG/PERLIS',
        ]);

        $fourthCawangan = Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'SELAMA',
        ]);

        $fifthCawangan = Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'TANAH MERAH',
        ]);

        $sixthCawangan = Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'LAHAD DATU',
        ]);
    }
}

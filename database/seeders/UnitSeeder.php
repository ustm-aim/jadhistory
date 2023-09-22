<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Unit;

class UnitSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstUnit = Unit::create([
            'bahagianId' => '1',
            'jabatanId' => '1',
            'namaUnit' => 'UNIT HAL EHWAL LEMBAGA',
        ]);

        $secondUnit = Unit::create([
            'bahagianId' => '2',
            'jabatanId' => '2',
            'namaUnit' => 'UNIT PEMBANGUNAN USAHAWAN',
        ]);

        $thirdUnit = Unit::create([
            'bahagianId' => '3',
            'jabatanId' => '3',
            'namaUnit' => 'TIADA',
        ]);

        $fourthUnit = Unit::create([
            'bahagianId' => '4',
            'jabatanId' => '4',
            'namaUnit' => 'UNIT SISTEM TEKNOLOLGI MAKLUMAT',
        ]);

        $fifthUnit = Unit::create([
            'bahagianId' => '5',
            'jabatanId' => '5',
            'namaUnit' => 'TIADA',
        ]);

        $sixthUnit = Unit::create([
            'bahagianId' => '6',
            'jabatanId' => '6',
            'namaUnit' => 'UNITPEMBIAYAAN',
        ]);
    }
}

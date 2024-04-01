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
        // BAHAGIAN PERUNDANGAN, GOVERNANS, DAN SEKRETRIAT LEMBAGA
        // JABATAN PERUNDANGAN
        Unit::create([
            'jabatanId' => '1',
            'namaUnit' => 'UNIT HAL EHWAL LEMBAGA',
        ]);

        // BAHAGIAN KEUSAHAWANAN
        // JABATAN KEUSAHAWANAN
        Unit::create([
            'jabatanId' => '2',
            'namaUnit' => 'UNIT PEMBANGUNAN USAHAWAN',
        ]);

        // BAHAGIAN OPERASI LAPANGAN
        // JABATAN OPERASI LAPANGAN
        Unit::create([
            'jabatanId' => '3',
            'namaUnit' => 'TIADA',
        ]);

        // BAHAGIAN PENGURUSAN MAKLUMAT DAN TEKNOLOGI
        // TIADA JABATAN
        Unit::create([
            'jabatanId' => '4',
            'namaUnit' => 'UNIT SISTEM TEKNOLOLGI MAKLUMAT',
        ]);

        // BAHAGIAN AUDIT DALAMAN
        // JABATAN AUDIT DALAMAN
        Unit::create([
            'jabatanId' => '5',
            'namaUnit' => 'TIADA',
        ]);

        // BAHAGIAN PEMBIAYAAN, PERANCANGAN DAN BAJET
        // JABATAN KEWANGAN
        Unit::create([
            'jabatanId' => '6',
            'namaUnit' => 'UNITPEMBIAYAAN',
        ]);
    }
}

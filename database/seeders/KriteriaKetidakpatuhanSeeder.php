<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\KriteriaKetidakpatuhan;

class KriteriaKetidakpatuhanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstKriteriaKetidakpatuhan = KriteriaKetidakpatuhan::create([
            'skopKriteriaId' => '1',
            'kodKriteriaKetidakpatuhan' => 'Kod 1',
            'namaKriteriaKetidakpatuhan' => '1.3(i)KESELARASAN REKOD KUTIPAN DI ANTARA M6, M6-RESIT, RESIT KUTIPAN DAN BMMP (PUSAT)',
        ]);

        $secondKriteriaKetidakpatuhan = KriteriaKetidakpatuhan::create([
            'skopKriteriaId' => '1',
            'kodKriteriaKetidakpatuhan' => 'Kod 2',
            'namaKriteriaKetidakpatuhan' => '1.7(i)BORANG BAS DILENGKAPKAN DENGAN TEPAT',
        ]);

        $thirdKriteriaKetidakpatuhan = KriteriaKetidakpatuhan::create([
            'skopKriteriaId' => '1',
            'kodKriteriaKetidakPatuhan' => 'Kod 3',
            'namaKriteriaKetidakpatuhan' => '10.8(i)MAKLUMAT PEMBAYARAN P1 SAHABAT USAHAWAN DIKEPILKAN DAN DITANDATANGAN',
        ]);
    }
}

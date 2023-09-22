<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Bahagian;

class BahagianSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstBahagian = Bahagian::create([
            'namaBahagian' => 'BAHAGIAN PERUNDANGAN, GOVERNANS, DAN SEKRETRIAT LEMBAGA',
        ]);

        $secondBahagian = Bahagian::create([
            'namaBahagian' => 'BAHAGIAN KEUSAHAWANAN',
        ]);

        $thirdBahagian = Bahagian::create([
            'namaBahagian' => 'BAHAGIAN OPERASI LAPANGAN',
        ]);

        $fourthBahagian = Bahagian::create([
            'namaBahagian' => 'BAHAGIAN PENGURUSAN MAKLUMAT DAN TEKNOLOGI',
        ]);

        $fifthBahagian = Bahagian::create([
            'namaBahagian' => 'BAHAGIAN AUDIT DALAMAN',
        ]);

        $sixthBahagian = Bahagian::create([
            'namaBahagian' => 'BAHAGIAN PEMBIAYAAN, PERANCANGAN DAN BAJET',
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Jabatan;

class JabatanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstJabatan = Jabatan::create([
            'bahagianId' => '1',
            'namaJabatan' => 'JABATAN PERUNDANGAN',
        ]);

        $secondJabatan = Jabatan::create([
            'bahagianId' => '2',
            'namaJabatan' => 'JABATAN KEUSAHAWANAN',
        ]);

        $thirdJabatan = Jabatan::create([
            'bahagianId' => '3',
            'namaJabatan' => 'JABATAN OPERASI LAPANGAN',
        ]);

        $fourthJabatan = Jabatan::create([
            'bahagianId' => '4',
            'namaJabatan' => 'TIADA',
        ]);

        $fifthJabatan = Jabatan::create([
            'bahagianId' => '5',
            'namaJabatan' => 'JABATAN AUDIT DALAMAN',
        ]);

        $sixthJabatan = Jabatan::create([
            'bahagianId' => '6',
            'namaJabatan' => 'JABATAN KEWANGAN',
        ]);
    }
}

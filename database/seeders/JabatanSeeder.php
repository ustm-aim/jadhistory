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
        // BAHAGIAN PERUNDANGAN, GOVERNANS, DAN SEKRETRIAT LEMBAGA
        Jabatan::create([
            'bahagianId' => '1',
            'namaJabatan' => 'JABATAN PERUNDANGAN',
        ]);

        // BAHAGIAN KEUSAHAWANAN
        Jabatan::create([
            'bahagianId' => '2',
            'namaJabatan' => 'JABATAN KEUSAHAWANAN',
        ]);

        // BAHAGIAN OPERASI LAPANGAN
        Jabatan::create([
            'bahagianId' => '3',
            'namaJabatan' => 'JABATAN OPERASI LAPANGAN',
        ]);

        // BAHAGIAN PENGURUSAN MAKLUMAT DAN TEKNOLOGI
        Jabatan::create([
            'bahagianId' => '4',
            'namaJabatan' => 'TIADA',
        ]);

        // BAHAGIAN AUDIT DALAMAN
        Jabatan::create([
            'bahagianId' => '5',
            'namaJabatan' => 'JABATAN AUDIT DALAMAN',
        ]);

        // BAHAGIAN PEMBIAYAAN, PERANCANGAN DAN BAJET
        Jabatan::create([
            'bahagianId' => '6',
            'namaJabatan' => 'JABATAN KEWANGAN',
        ]);
    }
}

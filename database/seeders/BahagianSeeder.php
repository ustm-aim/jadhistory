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
        Bahagian::create(['namaBahagian' => 'BAHAGIAN PERUNDANGAN, GOVERNANS, DAN SEKRETRIAT LEMBAGA']);

        Bahagian::create(['namaBahagian' => 'BAHAGIAN KEUSAHAWANAN']);

        Bahagian::create(['namaBahagian' => 'BAHAGIAN OPERASI LAPANGAN']);

        Bahagian::create(['namaBahagian' => 'BAHAGIAN PENGURUSAN MAKLUMAT DAN TEKNOLOGI']);

        Bahagian::create(['namaBahagian' => 'BAHAGIAN AUDIT DALAMAN']);

        Bahagian::create(['namaBahagian' => 'BAHAGIAN PEMBIAYAAN, PERANCANGAN DAN BAJET']);
    }
}

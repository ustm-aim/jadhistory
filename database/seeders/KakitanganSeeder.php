<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Kakitangan;

class KakitanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstKakitangan = Kakitangan::create([
            // 'wilayahId' => '4',
            // 'cawanganId' => '5',
            // 'bahagianId' => '1',
            // 'jabatanId' => '1',
            // 'unitId' => '1',
            'namaKakitangan' => 'Nik Dian binti Abdul Halim',
            'idKakitangan' => '00670',
            // 'jawatanKakitangan' => 'PA',
        ]);
    }
}

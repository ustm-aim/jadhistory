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
        Kakitangan::create([
            'namaKakitangan' => 'Nik Dian binti Abdul Halim',
            'idKakitangan' => '00670',
            'jawatanKakitangan' => 'PA',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'Ahmad Ramli bin Ishak',
            'idKakitangan' => '00680',
            'jawatanKakitangan' => 'PA',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'Ishak Yaakob bin Hussein',
            'idKakitangan' => '00680',
            'jawatanKakitangan' => 'PA',
        ]);
    }
}

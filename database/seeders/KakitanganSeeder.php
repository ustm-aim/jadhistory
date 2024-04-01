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
            'namaKakitangan' => 'MOHD NORHIJRAH BIN OSMAN',
            'idKakitangan' => '12345',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'KHAIRUL IZZUAN BIN RIDZWAN',
            'idKakitangan' => '13455',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'MUIZ BIN ABU HASSAN',
            'idKakitangan' => '11211',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'ZUL YAHYA BIN ISA',
            'idKakitangan' => '23430',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'MOHAMAD ADNAN BIN HANAPI',
            'idKakitangan' => '34532',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'Nik Dian binti Abdul Halim',
            'idKakitangan' => '64479',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'Ahmad Ramli bin Ishak',
            'idKakitangan' => '43479',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'Ishak Yaakob bin Hussein',
            'idKakitangan' => '32136',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'Muzaffar bin Khalid',
            'idKakitangan' => '09643',
        ]);

        Kakitangan::create([
            'namaKakitangan' => 'Nurul Insyirah binti Khawizmi',
            'idKakitangan' => '11178',
        ]);
    }
}

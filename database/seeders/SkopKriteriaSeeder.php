<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SkopKriteria;

class SkopKriteriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // PENGURUSAN KEWANGAN
        SkopKriteria::create([
            'skopSemakanId' => '1',
            'namaSkopKriteria' => 'KUTIPAN BAYARAN',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '1',
            'namaSkopKriteria' => 'KUTIPAN LUAR MESYUARAT PUSAT (KLMP)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '1',
            'namaSkopKriteria' => 'TUNTUTAN TABUNG KEBAJIKAN DAN KESEJAHTERAAN SAHABAT (TKKS)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '1',
            'namaSkopKriteria' => 'PROSES PINJAMAN TABUNG KUMPULAN (PTK)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '1',
            'namaSkopKriteria' => 'PROSES PENGELUARAN TABUNG KUMPULAN KOPERASI (PTKK)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '1',
            'namaSkopKriteria' => 'TUNTUTAN TABUNG KHAIRAT  HUTANG (TKH)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '1',
            'namaSkopKriteria' => 'PENANGGUHAN BAYARAN',
        ]);

        // PENGURUSAN OPERASI
        SkopKriteria::create([
            'skopSemakanId' => '2',
            'namaSkopKriteria' => 'JANGKAUAN T2',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '2',
            'namaSkopKriteria' => 'PROSES KEMASUKAN SAHABAT USAHAWAN',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '2',
            'namaSkopKriteria' => 'PROSES PENGURUSAN PEMBIAYAAN',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '2',
            'namaSkopKriteria' => 'PENGAWASAN PROJEK (M8)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '2',
            'namaSkopKriteria' => 'PENGESAHAN GUNA MODAL (M5)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '2',
            'namaSkopKriteria' => 'LAWATAN MESYUARAT PUSAT (M25)',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '2',
            'namaSkopKriteria' => 'KEPIMPINAN SAHABAT',
        ]);

        // PENGURUSAN SUMBER MANUSIA DAN PENTADBIRAN
        SkopKriteria::create([
            'skopSemakanId' => '3',
            'namaSkopKriteria' => 'PENGURUSAN  MESYUARAT',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '3',
            'namaSkopKriteria' => 'PENGURUSAN ASET',
        ]);

        SkopKriteria::create([
            'skopSemakanId' => '3',
            'namaSkopKriteria' => 'PENGURUSAN SUMBER MANUSIA',
        ]);
    }
}

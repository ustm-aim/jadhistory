<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\AktivitiSemakan;

class AktivitiSemakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // KUTIPAN BAYARAN
        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'KUTIPAN  MESYUARAT PUSAT'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'SEMAKAN DAN PENGESAHAN DOKUMEN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'KESELARASAN KUTIPAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'DOKUMEN KUTIPAN TUNAI'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'LEJER PENERIMAAN KUTIPAN BUKAN TUNAI'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'URUSAN DEPOSIT KUTIPAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'KUTIPAN BAYARAN BALIK AWAL SEKALIGUS'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '1',
            'namaAktivitiSemakan' => 'BUKU RESIT KUTIPAN MESYUARAT PUSAT'
        ]);

        // KUTIPAN LUAR MESYUARAT PUSAT (KLMP)
        AktivitiSemakan::create([
            'skopKriteriaId' => '2',
            'namaAktivitiSemakan' => 'PEGAWAI AMANAH'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '2',
            'namaAktivitiSemakan' => 'PEMBANTU AMANAH SISTEM'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '2',
            'namaAktivitiSemakan' => 'PENOLONG PENGURUS CAWANGAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '2',
            'namaAktivitiSemakan' => 'PENGURUS CAWANGAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '2',
            'namaAktivitiSemakan' => 'LEJER PENERIMAAN DAN PENGELUARAN BUKU RESIT KUTIPAN LUAR MESYUARAT PUSAT'
        ]);

        // TUNTUTAN TABUNG KEBAJIKAN DAN KESEJAHTERAAN SAHABAT (TKKS)
        AktivitiSemakan::create([
            'skopKriteriaId' => '3',
            'namaAktivitiSemakan' => 'PENYERTAAN TKKS'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '3',
            'namaAktivitiSemakan' => 'PERMOHONAN TUNTUTAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '3',
            'namaAktivitiSemakan' => 'PENGESAHAN PENERIMAAN BAYARAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '3',
            'namaAktivitiSemakan' => 'TEMPOH MENGURUS TUNTUTAN TKKS'
        ]);

        // PROSES PINJAMAN TABUNG KUMPULAN (PTK)
        AktivitiSemakan::create([
            'skopKriteriaId' => '4',
            'namaAktivitiSemakan' => 'PERMOHONAN PTK'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '4',
            'namaAktivitiSemakan' => 'SOKONGAN DAN PENGESAHAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '4',
            'namaAktivitiSemakan' => 'KELULUSAN PEGAWAI AMANAH'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '4',
            'namaAktivitiSemakan' => 'SEMAKAN DAN KELULUSAN PENGELUARAN TK'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '4',
            'namaAktivitiSemakan' => 'PENGESAHAN PENERIMAAN BAYARAN'
        ]);

        // PROSES PENGELUARAN TABUNG KUMPULAN KOPERASI (PTKK)
        AktivitiSemakan::create([
            'skopKriteriaId' => '5',
            'namaAktivitiSemakan' => 'PERMOHONAN PTKK'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '5',
            'namaAktivitiSemakan' => 'SOKONGAN DAN PENGESAHAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '5',
            'namaAktivitiSemakan' => 'SEMAKAN DAN KELULUSAN PENGELUARAN PSW'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '5',
            'namaAktivitiSemakan' => 'PENGESAHAN PENERIMAAN BAYARAN'
        ]);

        // TUNTUTAN TABUNG KHAIRAT  HUTANG (TKH)
        AktivitiSemakan::create([
            'skopKriteriaId' => '6',
            'namaAktivitiSemakan' => 'PEMBAHARUAN TEMPOH PERLINDUNGAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '6',
            'namaAktivitiSemakan' => 'PERMOHONAN TUNTUTAN TKH'
        ]);

        // PENANGGUHAN BAYARAN
        AktivitiSemakan::create([
            'skopKriteriaId' => '7',
            'namaAktivitiSemakan' => 'PERMOHONAN PENANGGUHAN BAYARAN'
        ]);

        // JANGKAUAN T2
        AktivitiSemakan::create([
            'skopKriteriaId' => '8',
            'namaAktivitiSemakan' => 'URUSAN KELAYAKAN KEAHLIAN AIM'
        ]);

        // PROSES KEMASUKAN SAHABAT USAHAWAN
        AktivitiSemakan::create([
            'skopKriteriaId' => '9',
            'namaAktivitiSemakan' => 'PROSES PENURUNAN KUASA'
        ]);

        // PROSES PENGURUSAN PEMBIAYAAN
        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'PERMOHONAN PEMBIAYAAN SAHABAT USAHAWAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'KELULUSAN KUMPULAN DAN PUSAT'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'SYARAT KEHADIRAN SAHABAT, KUMPULAN DAN PUSAT'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'SYARAT PEMBIAYAAN DAN DOKUMEN SOKONGAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'KELULUSAN PEGAWAI AMANAH'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'KELULUSAN PC'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'TEMPOH KELULUSAN PEMBIAYAAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'URUSAN PEMBAYARAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'BORANG WAKALAH'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'PEMBAYARAN SECARA TUNAI'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'PENJADUALAN SEMULA (PJS)'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '10',
            'namaAktivitiSemakan' => 'KUTIPAN CARUMAN TKH BAGI PEMBIAYAAN PENJADUALAN SEMULA'
        ]);

        // PENGAWASAN PROJEK (M8)
        AktivitiSemakan::create([
            'skopKriteriaId' => '11',
            'namaAktivitiSemakan' => 'PROSES PENGAWASAN PROJEK'
        ]);

        // PENGESAHAN GUNA MODAL (M5)
        AktivitiSemakan::create([
            'skopKriteriaId' => '12',
            'namaAktivitiSemakan' => 'PROSES PENGESAHAN GUNA MODAL'
        ]);

        // LAWATAN MESYUARAT PUSAT (M25)
        AktivitiSemakan::create([
            'skopKriteriaId' => '13',
            'namaAktivitiSemakan' => 'PROSES LAWATAN MESYUARAT  PUSAT'
        ]);

        // KEPIMPINAN SAHABAT
        AktivitiSemakan::create([
            'skopKriteriaId' => '14',
            'namaAktivitiSemakan' => 'PELAKSANAAN BENGKEL'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '14',
            'namaAktivitiSemakan' => 'KEPIMPINAN PUSAT'
        ]);

        // PENGURUSAN  MESYUARAT
        AktivitiSemakan::create([
            'skopKriteriaId' => '15',
            'namaAktivitiSemakan' => 'PELAKSANAAN PSMC/MTC'
        ]);

        // PENGURUSAN ASET
        AktivitiSemakan::create([
            'skopKriteriaId' => '16',
            'namaAktivitiSemakan' => 'KAWALAN DAN PELUPUSAN ASET'
        ]);

        // PENGURUSAN SUMBER MANUSIA
        AktivitiSemakan::create([
            'skopKriteriaId' => '17',
            'namaAktivitiSemakan' => 'PENYELENGGARAAN FAIL PERIBADI KAKITANGAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '17',
            'namaAktivitiSemakan' => 'PENYELENGGARAAN KOMPUTER'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '17',
            'namaAktivitiSemakan' => 'REKOD KEHADIRAN  DAN CUTI KAKITANGAN CAWANGAN'
        ]);

        AktivitiSemakan::create([
            'skopKriteriaId' => '17',
            'namaAktivitiSemakan' => 'PENYELIAAN BLOK OPERASI'
        ]);
    }
}

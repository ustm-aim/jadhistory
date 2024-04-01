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
        // KUTIPAN  MESYUARAT PUSAT
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '1',
            'namaKriteriaKetidakpatuhan' => '1.1(i)RESIT KUTIPAN DIKEPILKAN(a)M6',
        ]);

        // SEMAKAN DAN PENGESAHAN DOKUMEN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '2',
            'namaKriteriaKetidakpatuhan' => '1.2(i)PENGESAHAN DI BMMP(a)PA',
        ]);

        // KESELARASAN KUTIPAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '3',
            'namaKriteriaKetidakpatuhan' => '1.3(i)KESELARASAN REKOD KUTIPAN DI ANTARA M6, M6-RESIT, RESIT KUTIPAN DAN BMMP (PUSAT)',
        ]);

        // DOKUMEN KUTIPAN TUNAI
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '4',
            'namaKriteriaKetidakpatuhan' => '1.4(i)SEMUA RUANGAN BORANG BKEW:BPGT-01DIISI DENGAN TEPAT DAN DISAHKAN',
        ]);

        // LEJER PENERIMAAN KUTIPAN BUKAN TUNAI
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '5',
            'namaKriteriaKetidakpatuhan' => '1.5(i)RUANGAN MAKLUMAT PENYATA DAN MAKLUMAT BUKTI PEMBAYARAN DIREKOD DENGAN LENGKAP DAN TEPAT',
        ]);

        // URUSAN DEPOSIT KUTIPAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '6',
            'namaKriteriaKetidakpatuhan' => '1.6(i)DEPOSIT KUTIPAN BAYARAN(a)DALAM TEMPOH 24 JAM',
        ]);

        // KUTIPAN BAYARAN BALIK AWAL SEKALIGUS
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '7',
            'namaKriteriaKetidakpatuhan' => '1.7(i)BORANG PERMOHONAN BAYARAN AWAL SEKALIGUS DILENGKAPKAN DENGAN TEPAT',
        ]);

        // BUKU RESIT KUTIPAN MESYUARAT PUSAT
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '8',
            'namaKriteriaKetidakpatuhan' => '1.8(i)LEJER PENERIMAAN DAN PENGELUARAN BUKU RESIT KUTIPAN MESYUARAT PUSAT DISEDIAKAN',
        ]);

        // PEGAWAI AMANAH
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '9',
            'namaKriteriaKetidakpatuhan' => '2.1(i)KUTIPAN LUAR MP DIREKODKAN PADA RESIT RASMI AIM',
        ]);

        // PEMBANTU AMANAH SISTEM
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '10',
            'namaKriteriaKetidakpatuhan' => '2.2(i)MEREKODKAN TARIKH KEMASKINI SAFIS DALAM LEJER KLMP',
        ]);

        // PENOLONG PENGURUS CAWANGAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '11',
            'namaKriteriaKetidakpatuhan' => '2.3(i)LEJER KLMP DISEMAK  OLEH PPC',
        ]);

        // PENGURUS CAWANGAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '12',
            'namaKriteriaKetidakpatuhan' => '2.4(i)LEJER KLMP DISEMAK  OLEH PPC',
        ]);

        // LEJER PENERIMAAN DAN PENGELUARAN BUKU RESIT KUTIPAN LUAR MESYUARAT PUSAT
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '13',
            'namaKriteriaKetidakpatuhan' => '2.5(i)LEJER PENERIMAAN DAN PENGELUARAN BUKU RESIT KUTIPAN LUAR MESYUARAT PUSAT DISEDIAKAN (BKEW:LBR-02)',
        ]);

        // PENYERTAAN TKKS
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '14',
            'namaKriteriaKetidakpatuhan' => '3.1(i)BORANG PERMOHONAN TUNTUTAN TKKS DILENGKAPKAN DENGAN TEPAT',
        ]);

        // PERMOHONAN TUNTUTAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '15',
            'namaKriteriaKetidakpatuhan' => '3.2(i)BORANG PERMOHONAN TUNTUTAN TKKS DILENGKAPKAN DENGAN TEPAT',
        ]);

        // PENGESAHAN PENERIMAAN BAYARAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '16',
            'namaKriteriaKetidakpatuhan' => '3.3(i)BORANG MAKLUMAT BAYARAN DICETAK DAN DITANDATANGAN OLEH WARIS/WAKIL SAHABAT USAHAWAN',
        ]);

        // TEMPOH MENGURUS TUNTUTAN TKKS
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '17',
            'namaKriteriaKetidakpatuhan' => '3.4(i)TEMPOH 5 HARI',
        ]);

        // PERMOHONAN PTK
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '18',
            'namaKriteriaKetidakpatuhan' => '4.1(i)MAKLUMAT PERMOHONAN DIISI DENGAN LENGKAP DAN TEPAT',
        ]);

        // SOKONGAN DAN PENGESAHAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '19',
            'namaKriteriaKetidakpatuhan' => '4.2(i)PENGESAHAN KELULUSAN PERMOHONAN OLEH KP DAN RUANGAN DIISI DENGAN LENGKAP',
        ]);

        // KELULUSAN PEGAWAI AMANAH
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '20',
            'namaKriteriaKetidakpatuhan' => '4.3(i)PROSES KELULUSAN PTK(a)DOKUMEN SOKONGAN LENGKAP',
        ]);

        // SEMAKAN DAN KELULUSAN PENGELUARAN TK
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '21',
            'namaKriteriaKetidakpatuhan' => '4.4(i)KELULUSAN  PPC KE ATAS DI BORANG PERMOHONAN',
        ]);

        // PENGESAHAN PENERIMAAN BAYARAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '22',
            'namaKriteriaKetidakpatuhan' => '4.5(i)BORANG MAKLUMAT BAYARAN DICETAK DAN DITANDATANGAN OLEH SAHABAT',
        ]);

        // PERMOHONAN PTKK
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '23',
            'namaKriteriaKetidakpatuhan' => '5.1(i)MAKLUMAT PERMOHONAN DIISI DENGAN LENGKAP DAN TEPAT',
        ]);

        // SOKONGAN DAN PENGESAHAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '24',
            'namaKriteriaKetidakpatuhan' => '5.2(i)PENGESAHAN KELULUSAN PERMOHONAN OLEH KP DAN RUANGAN DIISI DENGAN LENGKAP',
        ]);

        // SEMAKAN DAN KELULUSAN PENGELUARAN PSW
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '25',
            'namaKriteriaKetidakpatuhan' => '5.3(i)KELULUSAN PC DI BORANG PERMOHONAN',
        ]);

        // PENGESAHAN PENERIMAAN BAYARAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '26',
            'namaKriteriaKetidakpatuhan' => '5.4(i)BORANG MAKLUMAT BAYARAN DICETAK DAN DITANDATANGAN OLEH SAHABAT USAHAWAN',
        ]);

        // PEMBAHARUAN TEMPOH PERLINDUNGAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '27',
            'namaKriteriaKetidakpatuhan' => '6.1(i)BORANG PERMOHONAN DIISI, DIKEPILKAN DAN DILENGKAPKAN DENGAN LENGKAP (BORANG BEN6)',
        ]);

        // PERMOHONAN TUNTUTAN TKH
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '28',
            'namaKriteriaKetidakpatuhan' => '6.2(i)BORANG PERMOHONAN (BEN 10) DIISI DENGAN LENGKAP DAN TEPAT',
        ]);

        // PERMOHONAN PENANGGUHAN BAYARAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '29',
            'namaKriteriaKetidakpatuhan' => '7.1(i)BORANG PERMOHONAN (UPBN:P3) DIISI DENGAN LENGKAP DAN TEPAT',
        ]);

        // URUSAN KELAYAKAN KEAHLIAN AIM
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '30',
            'namaKriteriaKetidakpatuhan' => '8.1(i)KELAYAKAN SAHABAT USAHAWAN(a)WARGANEGARA DAN BERUMUR 18 TAHUN KE ATAS',
        ]);

        // PROSES PENURUNAN KUASA
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '31',
            'namaKriteriaKetidakpatuhan' => '9.1(i)BORANG PPK DICETAK SEBELUM TARIKH SPK',
        ]);

        // PERMOHONAN PEMBIAYAAN SAHABAT USAHAWAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '32',
            'namaKriteriaKetidakpatuhan' => '10.1(i)BORANG PERMOHONAN DIISI DENGAN LENGKAP DAN TEPAT (BAHAGIAN BORANG A - C2 SHJ)',
        ]);

        // KELULUSAN KUMPULAN DAN PUSAT
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '33',
            'namaKriteriaKetidakpatuhan' => '10.2(i)BAHAGIAN D: PERSETUJUAN DAN PENGAKUAN SAHABAT USAHAWAN/SUAMI /ANAK/WARIS DILENGKAPKAN',
        ]);

        // SYARAT KEHADIRAN SAHABAT, KUMPULAN DAN PUSAT
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '34',
            'namaKriteriaKetidakpatuhan' => '10.3(i)PERMOHONAN PEMBIAYAAN SAHABAT USAHAWAN DIREKODKAN DI(a)M6',
        ]);

        // SYARAT PEMBIAYAAN DAN DOKUMEN SOKONGAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '35',
            'namaKriteriaKetidakpatuhan' => '10.4(i)DOKUMEN SOKONGAN PADA BORANG P1 LENGKAP',
        ]);

        // KELULUSAN PEGAWAI AMANAH
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '36',
            'namaKriteriaKetidakpatuhan' => '10.5(i)BAHAGIAN G URUSAN PEGAWAI AMANAH PADA BORANG P1 DIISI LENGKAP DAN TEPAT',
        ]);

        // KELULUSAN PC
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '37',
            'namaKriteriaKetidakpatuhan' => '10.6(i)KELULUSAN(a)BORANG P1',
        ]);

        // TEMPOH KELULUSAN PEMBIAYAAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '38',
            'namaKriteriaKetidakpatuhan' => '10.7(i)TEMPOH MENGURUS DIPERINGKAT PA DALAM  TIGA (3) HARI BEKERJA',
        ]);

        // URUSAN PEMBAYARAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '39',
            'namaKriteriaKetidakpatuhan' => '10.8(i)MAKLUMAT PEMBAYARAN SAHABAT USAHAWAN DIKEPILKAN DAN DITANDATANGAN',
        ]);

        // BORANG WAKALAH
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '40',
            'namaKriteriaKetidakpatuhan' => '10.9(i)SETIAP RUANGAN DI BORANG WAKALAH DIISI DENGAN LENGKAP DAN TEPAT',
        ]);

        // PEMBAYARAN SECARA TUNAI
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '41',
            'namaKriteriaKetidakpatuhan' => '10.10(i)BUKU LOG PEMBAYARAN TUNAI DISEDIAKAN',
        ]);

        // PENJADUALAN SEMULA (PJS)
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '42',
            'namaKriteriaKetidakpatuhan' => '10.11(i)ORANG PERMOHONAN DILENGKAPKAN DENGAN TEPAT',
        ]);

        // KUTIPAN CARUMAN TKH BAGI PEMBIAYAAN PENJADUALAN SEMULA
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '43',
            'namaKriteriaKetidakpatuhan' => '10.12(i)BORANG PENYERTAAN TKH (BEN6) DIISI DENGAN LENGKAP DAN TEPAT',
        ]);

        // PROSES PENGAWASAN PROJEK
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '44',
            'namaKriteriaKetidakpatuhan' => '11.1(i)BORANG UPBN:M8 DILAMPIRKAN PADA BORANG UPBN:P1',
        ]);

        // PROSES PENGESAHAN GUNA MODAL
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '45',
            'namaKriteriaKetidakpatuhan'=> '12.1(i)BORANG UPBN:M5 YANG LENGKAP DAN TEPAT DIKEPILKAN DI BORANG UPBN:P1',
        ]);

        // PROSES LAWATAN MESYUARAT  PUSAT
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '46',
            'namaKriteriaKetidakpatuhan' => '13.1(i)PERANCANGAN TAHUNAN LAWATAN MESYUARAT PUSAT DISEDIAKAN',
        ]);

        // PELAKSANAAN BENGKEL
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '47',
            'namaKriteriaKetidakpatuhan' => '14.1(i)PERMOHONAN KELULUSAN BENGKEL DAN BELANJAWAN MENGGUNAKAN BORANG BPN-B01',
        ]);

        // KEPIMPINAN PUSAT
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '48',
            'namaKriteriaKetidakpatuhan' => '14.2(i)TEMPOH LANTIKAN KETUA PUSAT (<2THN)',
        ]);

        // PELAKSANAAN PSMC/MTC
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '49',
            'namaKriteriaKetidakpatuhan' => '15.1(i)PC MENYEDIAKAN JADUAL PERANCANGAN MESYUARAT TAHUNAN',
        ]);

        // KAWALAN DAN PELUPUSAN ASET
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '50',
            'namaKriteriaKetidakpatuhan' => '16.1PENYELENGGARAAN ASET(a)PEMADAM API (BERDASARKAN TARIKH LUPUT)',
        ]);

        // PENYELENGGARAAN FAIL PERIBADI KAKITANGAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '51',
            'namaKriteriaKetidakpatuhan' => '17.1(i)FAIL PERIBADI KAKITANGAN(a)SURAT LANTIKAN TERKINI KAKITANGAN',
        ]);

        // PENYELENGGARAAN KOMPUTER
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '52',
            'namaKriteriaKetidakpatuhan' => '17.2(i)KOMPUTER(a)ANTIVIRUS DIPASANG',
        ]);

        // REKOD KEHADIRAN  DAN CUTI KAKITANGAN CAWANGAN
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '53',
            'namaKriteriaKetidakpatuhan' => '17.3(i)REKOD KEHADIRAN KAKITANGAN SELARAS DENGAN REKOD CUTI KAKITANGAN (SMSM)',
        ]);

        // PENYELIAAN BLOK OPERASI
        KriteriaKetidakpatuhan::create([
            'aktivitiSemakanId' => '54',
            'namaKriteriaKetidakpatuhan' => '17.2(i)URUSAN SERAH TUGAS BLOK MENGGUNAKAN BORANG UPBN-T5',
        ]);
    }
}

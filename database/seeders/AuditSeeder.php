<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Audit;
use Carbon\Carbon;

class AuditSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Audit::create([
            'kakitanganId' => '1',
            'wilayahId' => '1',
            'cawanganId' => '1',
            'bahagianId' => '1',
            'jabatanId' => '1',
            'unitId' => '1',
            'jenisAuditId' => '1',
            'skopSemakanId' => '1',
            'skopKriteriaId' => '1',
            'aktivitiSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'YA',
            'tarikhAudit' => Carbon::create('2024', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PA',
        ]);

        Audit::create([
            'kakitanganId' => '2',
            'wilayahId' => '1',
            'cawanganId' => '1',
            'bahagianId' => '2',
            'jabatanId' => '2',
            'unitId' => '2',
            'jenisAuditId' => '1',
            'skopSemakanId' => '2',
            'skopKriteriaId' => '8',
            'aktivitiSemakanId' => '30',
            'kriteriaKetidakpatuhanId' => '30',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'YA',
            'tarikhAudit' => Carbon::create('2024', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PAP',
        ]);

        Audit::create([
            'kakitanganId' => '3',
            'wilayahId' => '1',
            'cawanganId' => '1',
            'bahagianId' => '3',
            'jabatanId' => '3',
            'unitId' => '3',
            'jenisAuditId' => '1',
            'skopSemakanId' => '3',
            'skopKriteriaId' => '15',
            'aktivitiSemakanId' => '49',
            'kriteriaKetidakpatuhanId' => '49',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'TIDAK',
            'tarikhAudit' => Carbon::create('2024', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PAI',
        ]);

        Audit::create([
            'kakitanganId' => '4',
            'wilayahId' => '1',
            'cawanganId' => '1',
            'bahagianId' => '4',
            'jabatanId' => '4',
            'unitId' => '4',
            'jenisAuditId' => '1',
            'skopSemakanId' => '1',
            'skopKriteriaId' => '1',
            'aktivitiSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'TIDAK',
            'tarikhAudit' => Carbon::create('2024', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PA',
        ]);

        Audit::create([
            'kakitanganId' => '5',
            'wilayahId' => '1',
            'cawanganId' => '1',
            'bahagianId' => '5',
            'jabatanId' => '5',
            'unitId' => '5',
            'jenisAuditId' => '1',
            'skopSemakanId' => '2',
            'skopKriteriaId' => '8',
            'aktivitiSemakanId' => '30',
            'kriteriaKetidakpatuhanId' => '30',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'YA',
            'tarikhAudit' => Carbon::create('2024', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PA',
        ]);

        Audit::create([
            'kakitanganId' => '6',
            'wilayahId' => '2',
            'cawanganId' => '7',
            'bahagianId' => '6',
            'jabatanId' => '6',
            'unitId' => '6',
            'jenisAuditId' => '1',
            'skopSemakanId' => '3',
            'skopKriteriaId' => '15',
            'aktivitiSemakanId' => '49',
            'kriteriaKetidakpatuhanId' => '49',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'TIDAK',
            'tarikhAudit' => Carbon::create('2022', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PAI',
        ]);

        Audit::create([
            'kakitanganId' => '7',
            'wilayahId' => '2',
            'cawanganId' => '7',
            'bahagianId' => '1',
            'jabatanId' => '1',
            'unitId' => '1',
            'jenisAuditId' => '1',
            'skopSemakanId' => '1',
            'skopKriteriaId' => '1',
            'aktivitiSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'TIDAK',
            'tarikhAudit' => Carbon::create('2022', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PAP',
        ]);

        Audit::create([
            'kakitanganId' => '8',
            'wilayahId' => '2',
            'cawanganId' => '7',
            'bahagianId' => '2',
            'jabatanId' => '2',
            'unitId' => '2',
            'jenisAuditId' => '1',
            'skopSemakanId' => '2',
            'skopKriteriaId' => '8',
            'aktivitiSemakanId' => '30',
            'kriteriaKetidakpatuhanId' => '30',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'TIDAK',
            'tarikhAudit' => Carbon::create('2023', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PA',
        ]);

        Audit::create([
            'kakitanganId' => '9',
            'wilayahId' => '2',
            'cawanganId' => '8',
            'bahagianId' => '3',
            'jabatanId' => '3',
            'unitId' => '3',
            'jenisAuditId' => '1',
            'skopSemakanId' => '3',
            'skopKriteriaId' => '15',
            'aktivitiSemakanId' => '49',
            'kriteriaKetidakpatuhanId' => '49',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'TIDAK',
            'tarikhAudit' => Carbon::create('2023', '03', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PA',
        ]);

        Audit::create([
            'kakitanganId' => '10',
            'wilayahId' => '3',
            'cawanganId' => '19',
            'bahagianId' => '4',
            'jabatanId' => '4',
            'unitId' => '4',
            'jenisAuditId' => '1',
            'skopSemakanId' => '1',
            'skopKriteriaId' => '1',
            'aktivitiSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'tahapRisikoAudit' => 'RENDAH',
            'kesalahanBerulang' => 'TIDAK',
            'tarikhAudit' => Carbon::create('2023', '04', '1'),
            'catatanAudit' => '-',
            'jawatanKakitangan' => 'PA',
        ]);
    }
}

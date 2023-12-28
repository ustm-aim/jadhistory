<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Audit;

class AuditSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Audit::create([
            'kakitanganId' => '1',
            'jawatanKakitangan' => 'PA',
            'wilayahId' => '1',
            'cawanganId' => '5',
            'bahagianId' => '1',
            'jabatanId' => '1',
            'unitId' => '1',
            'jenisAuditId' => '1',
            'skopKriteriaId' => '1',
            'skopSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'risiko' => 'Fraud',
            'tahunAudit' => '2022',
            'tajukAudit' => 'Tajuk',
            'catatan' => '-',
        ]);

        Audit::create([
            'kakitanganId' => '2',
            'jawatanKakitangan' => 'PA',
            'wilayahId' => '1',
            'cawanganId' => '5',
            'bahagianId' => '1',
            'jabatanId' => '1',
            'unitId' => '1',
            'jenisAuditId' => '1',
            'skopKriteriaId' => '1',
            'skopSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'risiko' => 'Fraud',
            'tahunAudit' => '2022',
            'tajukAudit' => 'Tajuk',
            'catatan' => '-',
        ]);

        Audit::create([
            'kakitanganId' => '2',
            'jawatanKakitangan' => 'PA',
            'wilayahId' => '1',
            'cawanganId' => '5',
            'bahagianId' => '1',
            'jabatanId' => '1',
            'unitId' => '1',
            'jenisAuditId' => '1',
            'skopKriteriaId' => '1',
            'skopSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'risiko' => 'Fraud',
            'tahunAudit' => '2022',
            'tajukAudit' => 'Tajuk',
            'catatan' => '-',
        ]);

        Audit::create([
            'kakitanganId' => '3',
            'jawatanKakitangan' => 'PA',
            'wilayahId' => '1',
            'cawanganId' => '5',
            'bahagianId' => '1',
            'jabatanId' => '1',
            'unitId' => '1',
            'jenisAuditId' => '1',
            'skopKriteriaId' => '1',
            'skopSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'risiko' => 'Fraud',
            'tahunAudit' => '2022',
            'tajukAudit' => 'Tajuk',
            'catatan' => '-',
        ]);
    }
}

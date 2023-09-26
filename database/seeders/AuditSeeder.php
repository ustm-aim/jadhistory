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
        $firstAudit = Audit::create([
            'kakitanganId' => '1',
            'jenisAuditId' => '1',
            'skopKriteriaId' => '1',
            'skopSemakanId' => '1',
            'kriteriaKetidakpatuhanId' => '1',
            'risikoAudit' => 'Fraud',
            'tahunAudit' => '2022',
            'tajukAudit' => 'Tajuk',
            'catatanAudit' => 'Catatan',
        ]);
    }
}

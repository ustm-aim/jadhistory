<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\JenisAudit;

class JenisAuditSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        JenisAudit::create(['namaJenisAudit' => 'GRC']);

        JenisAudit::create(['namaJenisAudit' => 'IT AUDIT']);

        JenisAudit::create(['namaJenisAudit' => 'SIASATAN/KHAS']);

        JenisAudit::create(['namaJenisAudit' => 'PENGESAHAN ROMPAKAN']);

        JenisAudit::create(['namaJenisAudit' => 'PENGURUSAN']);

        JenisAudit::create(['namaJenisAudit' => 'SUSULAN']);

        JenisAudit::create(['namaJenisAudit' => 'FINANCIAL REVIEW']);

        JenisAudit::create(['namaJenisAudit' => 'KAJIAN KHAS']);
    }
}

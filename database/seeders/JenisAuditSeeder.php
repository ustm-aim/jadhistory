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
        $firstJenisAudit = JenisAudit::create([
            'namaJenisAudit' => 'GRC',
        ]);

        $secondJenisAudit = JenisAudit::create([
            'namaJenisAudit' => 'IT AUDIT',
        ]);

        $thirdJenisAudit = JenisAudit::create([
            'namaJenisAudit' => 'SIASATAN KHAS',
        ]);

        $fourthJenisAudit = JenisAudit::create([
            'namaJenisAudit' => 'PENGESAHAN ROMPAKAN',
        ]);

        $fifthJenisAudit = JenisAudit::create([
            'namaJenisAudit' => 'PENGURUSAN',
        ]);

        $sixthJenisAudit = JenisAudit::create([
            'namaJenisAudit' => 'SUSULAN',
        ]);
    }
}

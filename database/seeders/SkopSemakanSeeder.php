<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SkopSemakan;

class SkopSemakanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $firstSkopSemakan = SkopSemakan::create([
            'namaSkopSemakan' => 'PENGURUSAN OPERASI',
        ]);

        $secondSkopSemakan = SkopSemakan::create([
            'namaSkopSemakan' => 'PENGURUSAN KEWANGAN',
        ]);

        $thirdSkopSemakan = SkopSemakan::create([
            'namaSkopSemakan' => 'PENGURUSAN SUMBER MANUSIA & PENTADBIRAN',
        ]);
    }
}

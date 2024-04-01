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
        SkopSemakan::create([
            'namaSkopSemakan' => 'PENGURUSAN KEWANGAN',
        ]);

        SkopSemakan::create([
            'namaSkopSemakan' => 'PENGURUSAN OPERASI',
        ]);

        SkopSemakan::create([
            'namaSkopSemakan' => 'PENGURUSAN SUMBER MANUSIA DAN PENTADBIRAN',
        ]);
    }
}

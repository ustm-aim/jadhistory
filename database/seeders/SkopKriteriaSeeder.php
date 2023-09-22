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
        $firstSkopKriteria = SkopKriteria::create([
            'namaSkopKriteria' => 'KUTIPAN BAYARAN',
        ]);
    }
}

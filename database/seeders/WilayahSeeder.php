<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Wilayah;

class WilayahSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Wilayah::create(['namaWilayah' => 'PULAU PINANG/PERLIS']);

        Wilayah::create(['namaWilayah' => 'KEDAH']);

        Wilayah::create(['namaWilayah' => 'PERAK']);

        Wilayah::create(['namaWilayah' => 'KELANTAN']);

        Wilayah::create(['namaWilayah' => 'SABAH']);

        Wilayah::create(['namaWilayah' => 'TERENGGANU']);

        Wilayah::create(['namaWilayah' => 'PAHANG']);

        Wilayah::create(['namaWilayah' => 'SELANGOR/KL']);

        Wilayah::create(['namaWilayah' => 'SEMBILAN/MELAKA']);

        Wilayah::create(['namaWilayah' => 'JOHOR']);

        Wilayah::create(['namaWilayah' => 'SARAWAK']);
    }
}

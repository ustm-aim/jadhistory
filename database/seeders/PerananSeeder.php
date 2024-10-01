<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Peranan;

class PerananSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Peranan::create(['namaPeranan' => 'Pengguna']);
        
        Peranan::create(['namaPeranan' => 'Admin']);

        Peranan::create(['namaPeranan' => 'Pemohon']);
    }
}

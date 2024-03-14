<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use App\Models\Cawangan;
use App\Models\Kakitangan;
use App\Models\KriteriaKetidakpatuhan;
use App\Models\Peranan;
use App\Models\SkopKriteria;
use App\Models\SkopSemakan;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PerananSeeder::class);
        // $this->call(UserSeeder::class);
        // $this->call(SuperUserSeeder::class);
        // $this->call(WilayahSeeder::class);
        // $this->call(CawanganSeeder::class);
        // $this->call(BahagianSeeder::class);
        // $this->call(JabatanSeeder::class);
        // $this->call(UnitSeeder::class);
        // $this->call(JenisAuditSeeder::class);
        // $this->call(SkopKriteriaSeeder::class);
        // $this->call(KriteriaKetidakpatuhanSeeder::class);
        // $this->call(SkopSemakanSeeder::class);
        // $this->call(KakitanganSeeder::class);
        // $this->call(AuditSeeder::class);
    }
}

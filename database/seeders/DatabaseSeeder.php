<?php

namespace Database\Seeders;

// use Illuminate\Database\Console\Seeds\WithoutModelEvents;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call(PerananSeeder::class);
        $this->call(UserSeeder::class);
        $this->call(SuperUserSeeder::class);
        $this->call(WilayahSeeder::class);
        $this->call(CawanganSeeder::class);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::create([
            'idAuditor' => 'C0120',
            'namaAuditor' => 'NUR AINA BALQIS BINTI MOHAMAD ROSIDEK',
            'emelAuditor' => 'ainabalqis@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('$uperUser0120'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);

        User::create([
            'idAuditor' => 'C0117',
            'namaAuditor' => 'NUR AZLIN LIANA BINTI MOHD ADLAN',
            'emelAuditor' => 'azlinliana@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('$uperUser0117'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);

        User::create([
            'idAuditor' => '00778',
            'namaAuditor' => 'SHARIZUL FARDLI BIN MD ALI',
            'emelAuditor' => 'sharizul@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('$uperUser00778'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);

        User::create([
            'idAuditor' => '246',
            'namaAuditor' => 'JAD ADMIN',
            'emelAuditor' => 'admin.jad@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('JadAdmin246$'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);
    }
}

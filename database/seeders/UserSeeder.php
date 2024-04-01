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
            'namaAuditor' => 'Nur Aina Balqis binti Mohamad Rosidek',
            'emelAuditor' => 'ainabalqis@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('$uperUser0120'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);

        User::create([
            'idAuditor' => 'C0117',
            'namaAuditor' => 'Nur Azlin Liana binti Mohd Adlan',
            'emelAuditor' => 'azlinliana@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('$uperUser0117'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);

        User::create([
            'idAuditor' => '03790',
            'namaAuditor' => 'Nurul Farihaa binti Zainol',
            'emelAuditor' => 'farihaa@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('$uperUser03790'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);

        User::create([
            'idAuditor' => '00778',
            'namaAuditor' => 'Sharizul Fardli bin Md Ali',
            'emelAuditor' => 'sharizul@aim.gov.my',
            'kataLaluanAuditor' => Hash::make('$uperUser00778'),
            'statusAuditor' => 'BENAR',
            'perananId' => '2'
        ]);
    }
}

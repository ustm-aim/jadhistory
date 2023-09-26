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
        $firstUser = User::create([
            'idAuditor' => '48276',
            'namaAuditor' => 'Amirah binti Abdullah',
            'emelAuditor' => 'amirah.abdullah@aim.gov.my',
            'passwordAuditor' => Hash::make('jadhistory'),
            'statusAuditor' => 'tangguh',
        ]);

        $secondUser = User::create([
            'idAuditor' => '15390',
            'namaAuditor' => 'Nurul Aminah binti Ismail',
            'emelAuditor' => 'nurul.aminahismail@aim.gov.my',
            'passwordAuditor' => Hash::make('jadhistory'),
            'statusAuditor' => 'benar',
        ]);

        $thirdUser = User::create([
            'idAuditor' => '86742',
            'namaAuditor' => 'Faisal bin Mahmood',
            'emelAuditor' => 'faisal.mahmood@aim.gov.my',
            'passwordAuditor' => Hash::make('jadhistory'),
            'statusAuditor' => 'sekat',
        ]);

        $fourthUser = User::create([
            'idAuditor' => '29518',
            'namaAuditor' => 'Hafizah binti Mohd Hassan',
            'emelAuditor' => 'hafizah.mohdhassan@aim.gov.my',
            'passwordAuditor' => Hash::make('jadhistory'),
            'statusAuditor' => 'tangguh',
        ]);

        $fifthUser = User::create([
            'idAuditor' => '48273',
            'namaAuditor' => 'Azman bin Zainal',
            'emelAuditor' => 'azmanzainal@am.gov.my',
            'passwordAuditor' => Hash::make('jadhistory'),
            'statusAuditor' =>'benar',
        ]);
    }
}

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
            'idStaff' => '48276',
            'namaStaff' => 'Amirah binti Abdullah',
            'emel' => 'amirah.abdullah@aim.gov.my',
            'password' => Hash::make('jadhistory'),
            'status' => 'tangguh',
        ]);

        $secondUser = User::create([
            'idStaff' => '15390',
            'namaStaff' => 'Nurul Aminah binti Ismail',
            'emel' => 'nurul.aminahismail@aim.gov.my',
            'password' => Hash::make('jadhistory'),
            'status' => 'benar',
        ]);

        $thirdUser = User::create([
            'idStaff' => '86742',
            'namaStaff' => 'Faisal bin Mahmood',
            'emel' => 'faisal.mahmood@aim.gov.my',
            'password' => Hash::make('jadhistory'),
            'status' => 'sekat',
        ]);

        $fourthUser = User::create([
            'idStaff' => '29518',
            'namaStaff' => 'Hafizah binti Mohd Hassan',
            'emel' => 'hafizah.mohdhassan@aim.gov.my',
            'password' => Hash::make('jadhistory'),
            'status' => 'tangguh',
        ]);

        $fifthUser = User::create([
            'idStaff' => '48273',
            'namaStaff' => 'Azman bin Zainal',
            'emel' => 'azmanzainal@am.gov.my',
            'password' => Hash::make('jadhistory'),
            'status' =>'benar',
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\SuperUser;

class SuperUserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        SuperUser::create(['userId' => '1']);

        SuperUser::create(['userId' => '2']);

        SuperUser::create(['userId' => '3']);

        SuperUser::create(['userId' => '4']);
    }
}

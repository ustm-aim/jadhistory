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
        $firstAdmin = SuperUser::create([
            'userId' => '1',
        ]);

        $secondAdmin = SuperUser::create([
            'userId' => '5',
        ]);
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Cawangan;

class CawanganSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // PULAU PINANG/PERLIS
        Cawangan::create([
            'wilayahId' => '1',
            'namaCawangan' => 'TASEK GELUGOR',
        ]);

        Cawangan::create([
            'wilayahId' => '1',
            'namaCawangan' => 'BKT. MERTAJAM',
        ]);

        Cawangan::create([
            'wilayahId' => '1',
            'namaCawangan' => 'GEORGETOWN',
        ]);

        Cawangan::create([
            'wilayahId' => '1',
            'namaCawangan' => 'LANGKAWI',
        ]);

        Cawangan::create([
            'wilayahId' => '1',
            'namaCawangan' => 'KANGAR',
        ]);

        Cawangan::create([
            'wilayahId' => '1',
            'namaCawangan' => 'ARAU',
        ]);

        // KEDAH
        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'ALOR SETAR',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'KOTA SETAR',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'PENDANG',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'POKOK SENA',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'PADANG TERAP',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'KULIM',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'YAN',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'SIK',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'KUBANG PASU',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'BALING',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'KUALA KETIL',
        ]);

        Cawangan::create([
            'wilayahId' => '2',
            'namaCawangan' => 'SUNGAI PETANI',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'SELAMA',
        ]);

        // PERAK
        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'KERIAN',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'TAIPING',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'KINTA',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'TAPAH',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'KUALA KANGSAR',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'TELUK INTAN',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'MANJUNG',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'GERIK',
        ]);

        Cawangan::create([
            'wilayahId' => '3',
            'namaCawangan' => 'IPOH',
        ]);

        // KELANTAN
        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'TANAH MERAH',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'MACHANG',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'KUALA KRAI',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'GUA MUSANG',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'KUBANG KERIAN',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'KOTA BHARU',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'BACHOK',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'JELI',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'PASIR PUTEH',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'TUMPAT',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'PASIR MAS',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'KETEREH',
        ]);

        Cawangan::create([
            'wilayahId' => '4',
            'namaCawangan' => 'PASIR PEKAN',
        ]);

        // SABAH
        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'LAHAD DATU',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'SEMPORNA',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'TAWAU',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KUNAK',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'SANDAKAN',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KINABATANGAN',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'TELUPID',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'PITAS',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'RANAU',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KUNDASANG',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'NABAWAN',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KOTA BELUD',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KUDAT',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KOTA MARADU',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'MATUNGGONG',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'TUARAN',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'PAPAR',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KOTA KINABALU',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KUALA PENYU',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'BEAUFORT',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'KENINGAU',
        ]);

        Cawangan::create([
            'wilayahId' => '5',
            'namaCawangan' => 'TENOM',
        ]);

        // TERENGGANU
        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'BESUT',
        ]);

        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'SETIU',
        ]);

        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'KUALA TERENGGANU',
        ]);

        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'KEMAMAN',
        ]);

        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'KUALA NERUS',
        ]);

        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'HULU TERENGGANU',
        ]);

        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'MARANG',
        ]);

        Cawangan::create([
            'wilayahId' => '6',
            'namaCawangan' => 'DUNGUN',
        ]);

        // PAHANG
        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'MUADZAM',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'MARAN',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'RAUB',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'PEKAN',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'BERA',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'JERANTUT',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'KUANTAN',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'INDERA MAHKOTA',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'TEMERLOH',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'LIPIS',
        ]);

        Cawangan::create([
            'wilayahId' => '7',
            'namaCawangan' => 'ROMPIN',
        ]);

        // SELANGOR/KL
        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'BARAT LAUT SELANGOR',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'KUALA SELANGOR',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'HULU SELANGOR',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'SHAH ALAM',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'KEPONG',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'GOMBAK',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'AMPANG',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'SEPANG',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'CHERAS',
        ]);

        Cawangan::create([
            'wilayahId' => '8',
            'namaCawangan' => 'PUCHONG',
        ]);

        // NEGERI SEMBILAN/MELAKA
        Cawangan::create([
            'wilayahId' => '9',
            'namaCawangan' => 'SEREMBAN',
        ]);

        Cawangan::create([
            'wilayahId' => '9',
            'namaCawangan' => 'KUALA PILAH',
        ]);

        Cawangan::create([
            'wilayahId' => '9',
            'namaCawangan' => 'SENAWANG',
        ]);

        Cawangan::create([
            'wilayahId' => '9',
            'namaCawangan' => 'REMBAU',
        ]);

        Cawangan::create([
            'wilayahId' => '9',
            'namaCawangan' => 'ALOR GAJAH',
        ]);

        Cawangan::create([
            'wilayahId' => '9',
            'namaCawangan' => 'JASIN',
        ]);

        Cawangan::create([
            'wilayahId' => '9',
            'namaCawangan' => 'MELAKA TENGAH',
        ]);

        // JOHOR
        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'MUAR',
        ]);

        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'BATU PAHAT',
        ]);

        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'SEGAMAT',
        ]);

        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'KLUANG',
        ]);

        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'JOHOR BAHRU',
        ]);

        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'KOTA TINGGI',
        ]);

        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'PONTIAN',
        ]);

        Cawangan::create([
            'wilayahId' => '10',
            'namaCawangan' => 'KULAI JAYA',
        ]);

        // SARAWAK
        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'BINTULU',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'MIRI',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'LAWAS',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'LIMBANG',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'NIAH',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'SARIKEI',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'MUKAH',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'SIBU',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'DARO',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'KUCHING',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'KOTA SAMARAHAN',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'BANDAR BAU',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'KOTA SENTOSA',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'SARATOK',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'SRI AMAN',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'SERIAN',
        ]);

        Cawangan::create([
            'wilayahId' => '11',
            'namaCawangan' => 'BENTONG',
        ]);
    }
}

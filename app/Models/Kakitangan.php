<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kakitangan extends Model
{
    use HasFactory;

    protected $fillable = [
        // 'wilayahId',
        // 'cawanganId',
        // 'bahagianId',
        // 'jabatanId',
        // 'unitId',
        'namaKakitangan',
        'idKakitangan',
        // 'jawatanKakitangan',
    ];
}

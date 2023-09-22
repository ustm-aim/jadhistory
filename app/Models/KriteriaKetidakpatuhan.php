<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KriteriaKetidakpatuhan extends Model
{
    use HasFactory;

    protected $fillable = [
        'skopKriteriaId',
        'kodKriteria',
        'namaKriteriaKetidakpatuhan',
    ];
}

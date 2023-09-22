<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SkopSemakan extends Model
{
    use HasFactory;

    protected $fillable = [
        'namaSkopSemakan',
    ];
}

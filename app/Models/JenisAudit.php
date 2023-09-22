<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class JenisAudit extends Model
{
    use HasFactory;

    protected $fillable = [
        'namaJenisAudit',
    ];
}

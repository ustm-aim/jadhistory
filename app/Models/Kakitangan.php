<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Kakitangan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'namaKakitangan',
        'idKakitangan',
    ];

    public static function applyUppercase(array $data)
    {
        $data['namaKakitangan'] = strtoupper($data['namaKakitangan']);
        $data['idKakitangan'] = strtoupper($data['idKakitangan']);

    return $data;
    }


    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class, 'kakitanganId');
    }
}

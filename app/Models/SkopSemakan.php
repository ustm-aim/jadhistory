<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkopSemakan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'namaSkopSemakan',
    ];

    public static function applyUppercase(array $data)
    {
        $data['namaSkopSemakan'] = strtoupper($data['namaSkopSemakan']);
        return $data;
    }

    public function skopKriterias(): HasMany
    {
        return $this->hasMany(SkopKriteria::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

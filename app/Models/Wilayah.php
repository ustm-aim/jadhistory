<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'namaWilayah',
    ];

    public static function applyUppercase(array $data)
    {
        $data['namaWilayah'] = strtoupper($data['namaWilayah']);
        return $data;
    }

    public function cawangans(): HasMany
    {
        return $this->hasMany(Cawangan::class);
    }

    public function kakitangans(): HasMany
    {
        return $this->hasMany(Kakitangan::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

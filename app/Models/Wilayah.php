<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Wilayah extends Model
{
    use HasFactory;

    protected $fillable = [
        'namaWilayah',
    ];

    /**
    * Get the jabatan for the bahagian.
    */
    public function cawangans(): HasMany
    {
        return $this->hasMany(Cawangan::class);
    }
}

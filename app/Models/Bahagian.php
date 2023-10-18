<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bahagian extends Model
{
    use HasFactory;

    protected $fillable = [
        'namaBahagian',
    ];

    /**
    * Get the jabatan for the bahagian.
    */
    public function jabatans(): HasMany
    {
        return $this->hasMany(Jabatan::class);
    }

    /**
    * Get the unit for the bahagian.
    */
    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class Bahagian extends Model
{
    use HasFactory, SoftDeletes;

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

    public function kakitangans(): HasMany
    {
        return $this->hasMany(Kakitangan::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

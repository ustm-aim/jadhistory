<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Bahagian extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'namaBahagian',
    ];

    public function jabatans(): HasMany
    {
        return $this->hasMany(Jabatan::class);
    }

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

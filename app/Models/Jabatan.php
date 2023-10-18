<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Jabatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'bahagianId',
        'namaJabatan',
    ];

    /**
     * Get the bahagian that owns the kriteria ketidakpatuhan.
    */
    public function bahagian(): BelongsTo
    {
        return $this->belongsTo(Bahagian::class, 'bahagianId', 'id');
    }
    
    /**
    * Get the unit for the jabatan.
    */
    public function jabatans(): HasMany
    {
        return $this->hasMany(Jabatan::class);
    }
}

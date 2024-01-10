<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class Jabatan extends Model
{
    use HasFactory, SoftDeletes;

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

    public function kakitangans(): HasMany
    {
        return $this->hasMany(Kakitangan::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

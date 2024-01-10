<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Cawangan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'wilayahId',
        'namaCawangan',
    ];

    /**
     * Get the bahagian that owns the kriteria ketidakpatuhan.
    */
    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'wilayahId', 'id');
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

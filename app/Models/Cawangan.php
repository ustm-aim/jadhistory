<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Cawangan extends Model
{
    use HasFactory;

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
}

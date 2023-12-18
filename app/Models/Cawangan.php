<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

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
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

class KriteriaKetidakpatuhan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'skopKriteriaId',
        'kodKriteriaKetidakpatuhan',
        'namaKriteriaKetidakpatuhan',
    ];

    /**
     * Get the skop kriteria that owns the kriteria ketidakpatuhan.
    */
    public function skopKriteria(): BelongsTo
    {
        return $this->belongsTo(SkopKriteria::class, 'skopKriteriaId', 'id');
    }
}

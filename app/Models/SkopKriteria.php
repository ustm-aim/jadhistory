<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class SkopKriteria extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'skopSemakanId',
        'namaSkopKriteria',
    ];

    public function skopSemakan(): BelongsTo
    {
        return $this->belongsTo(SkopSemakan::class, 'skopSemakanId', 'id');
    }

    /**
     * Get the kriteria ketidakpatuhans for the skop kriteria.
    */
    public function kriteriaKetidakpatuhans(): HasMany
    {
        return $this->hasMany(KriteriaKetidakpatuhan::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

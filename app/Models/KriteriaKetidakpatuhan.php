<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class KriteriaKetidakpatuhan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'skopKriteriaId',
        'kodKriteriaKetidakpatuhan',
        'namaKriteriaKetidakpatuhan',
    ];

    public function skopKriteria(): BelongsTo
    {
        return $this->belongsTo(SkopKriteria::class, 'skopKriteriaId', 'id');
    }

    public function aktivitiSemakan(): BelongsTo
    {
        return $this->belongsTo(AktivitiSemakan::class, 'aktivitiSemakan', 'id');
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

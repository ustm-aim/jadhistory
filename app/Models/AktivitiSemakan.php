<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class AktivitiSemakan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'skopKriteriaId',
        'namaAktivitiSemakan',
    ];

    public static function applyUppercase(array $data)
    {
        $data['namaAktivitiSemakan'] = strtoupper($data['namaAktivitiSemakan']);
        return $data;
    }

    public function skopSemakan(): BelongsTo
    {
        return $this->belongsTo(SkopSemakan::class, 'skopSemakanId', 'id');
    }

    public function skopKriteria(): BelongsTo
    {
        return $this->belongsTo(SkopKriteria::class, 'skopKriteriaId', 'id');
    }

    public function kriteriaKetidakpatuhans(): HasMany
    {
        return $this->hasMany(KriteriaKetidakpatuhan::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

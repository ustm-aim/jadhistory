<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkopKriteria extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'skopSemakanId',
        'namaSkopKriteria',
    ];

    public static function applyUppercase(array $data)
    {
        $data['namaSkopSemakan'] = strtoupper($data['namaSkopSemakan']);
        return $data;
    }

    public function skopSemakan(): BelongsTo
    {
        return $this->belongsTo(SkopSemakan::class, 'skopSemakanId', 'id');
    }

    public function aktivitiSemakans(): HasMany
    {
        return $this->hasMany(AktivitiSemakan::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

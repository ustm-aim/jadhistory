<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Risiko extends Model
{
    use HasFactory;

    protected $fillable = [
        'kakitanganId',
        'jawatanId',
        'wilayahId',
        'cawanganId',
        'bahagianId',
        'jabatanId',
        'unitId',
        'jenisAuditId',
        'skopSemakanId',
        'tarikhRisiko',
        'penemuanPerkara',
    ];

    public function kakitangan(): BelongsTo
    {
        return $this->belongsTo(Kakitangan::class, 'kakitanganId', 'id');
    }

    public function jawatan(): BelongsTo
    {
        return $this->belongsTo(Jawatan::class, 'jawatanId', 'id');
    }

    public function wilayah(): BelongsTo
    {
        return $this->belongsTo(Wilayah::class, 'wilayahId', 'id');
    }

    public function cawangan(): BelongsTo
    {
        return $this->belongsTo(Cawangan::class, 'cawanganId', 'id');
    }

    public function bahagian(): BelongsTo
    {
        return $this->belongsTo(Bahagian::class, 'bahagianId', 'id');
    }

    public function jabatan(): BelongsTo
    {
        return $this->belongsTo(Jabatan::class, 'jabatanId', 'id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(Unit::class, 'unitId', 'id');
    }

    public function jenisAudit(): BelongsTo
    {
        return $this->belongsTo(JenisAudit::class, 'jenisAuditId', 'id');
    }

    public function skopSemakan(): BelongsTo
    {
        return $this->belongsTo(SkopSemakan::class, 'skopSemakanId', 'id');
    }

    public function risikoPeringatans(): HasMany
    {
        return $this->hasMany(RisikoPeringatan::class, 'risikoId', 'id');
    }

    // Delete risiko peringatan (child) when risiko (parent) deleted
    protected static function booted()
    {
        static::deleting(function ($risiko) {
            $risiko->risikoPeringatans->each->delete();
        });
    }
}

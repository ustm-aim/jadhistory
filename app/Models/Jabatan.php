<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Jabatan extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'bahagianId',
        'namaJabatan',
    ];

    public static function applyUppercase(array $data)
    {
        $data['namaJabatan'] = strtoupper($data['namaJabatan']);
        return $data;
    }

    public function bahagian(): BelongsTo
    {
        return $this->belongsTo(Bahagian::class, 'bahagianId', 'id');
    }

    public function jabatans(): HasMany
    {
        return $this->hasMany(Jabatan::class);
    }

    public function units(): HasMany
    {
        return $this->hasMany(Unit::class);
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

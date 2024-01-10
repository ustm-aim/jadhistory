<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;

class JenisAudit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'namaJenisAudit',
    ];

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

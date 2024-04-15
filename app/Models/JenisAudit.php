<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;

class JenisAudit extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'namaJenisAudit',
    ];

    public static function applyUppercase(array $data)
    {
        $data['namaJenisAudit'] = strtoupper($data['namaJenisAudit']);
        return $data;
    }

    public function audits(): HasMany
    {
        return $this->hasMany(Audit::class);
    }
}

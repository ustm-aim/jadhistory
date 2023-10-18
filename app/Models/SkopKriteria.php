<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SkopKriteria extends Model
{
    use HasFactory;

    protected $fillable = [
        'namaSkopKriteria',
    ];

    /**
     * Get the kriteria ketidakpatuhans for the skop kriteria.
    */
    public function kriteriaKetidakpatuhans(): HasMany
    {
        return $this->hasMany(KriteriaKetidakpatuhan::class);
    }
}

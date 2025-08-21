<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RisikoPeringatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'risikoId',
        'notisPeringatanFile',
        'notisPeringatanPath',
        'mimeType',
        'tarikhSuratDikeluarkan',
        'peringkat'
    ];

    public function risiko(): BelongsTo
    {
        return $this->belongsTo(Risiko::class, 'risikoId', 'id');
    }
}

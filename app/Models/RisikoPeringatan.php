<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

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

    // Delete file of risiko peringatan
    protected static function booted()
    {
        static::deleting(function ($risikoPeringatan) {
            // Delete file if exists
            if (
                $risikoPeringatan->notisPeringatanPath && 
                Storage::disk('public')
                    ->exists($risikoPeringatan->notisPeringatanPath)
            ) {
                Storage::disk('public')
                    ->delete($risikoPeringatan->notisPeringatanPath);
            }
        });
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class AuditPeringatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'auditId',
        'notisPeringatanFile',
        'notisPeringatanPath',
        'mimeType',
        'tarikhSuratDikeluarkan',
        'peringkat'
    ];

    public function audit(): BelongsTo
    {
        return $this->belongsTo(Audit::class, 'auditId', 'id');
    }

    // Delete file of audit peringatan
    protected static function booted()
    {
        static::deleting(function ($auditPeringatan) {
            // Delete file if exists
            if (
                $auditPeringatan->notisPeringatanPath && 
                Storage::disk('public')
                    ->exists($auditPeringatan->notisPeringatanPath)
            ) {
                Storage::disk('public')
                    ->delete($auditPeringatan->notisPeringatanPath);
            }
        });
    }
}

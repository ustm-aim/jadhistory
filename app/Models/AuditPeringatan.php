<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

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
}

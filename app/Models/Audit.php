<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Audit extends Model
{
    use HasFactory;

    protected $fillable = [
        'kakitanganId',
        'jenisAuditId',
        'skopKriteriaId',
        'skopSemakanId',
        'kriteriaKetidakpatuhanId',
        'risiko',
        'tahunAudit',
        'tajukAudit',
        'catatan',
    ];
}

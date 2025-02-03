<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PasswordResetToken extends Model
{
    use HasFactory;

    protected $primaryKey = 'emelAuditor'; // Set the primary key to 'emelAuditor'
    public $incrementing = false; // Disable auto-incrementing since 'emelAuditor' is a string
    protected $keyType = 'string'; // Set the key type to string

    protected $fillable = [
        'emelAuditor',
        'verificationCode',
        'tokenExpiry',
        'resetToken'
    ];
}

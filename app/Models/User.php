<?php

namespace App\Models;

use App\Notifications\MailResetPasswordNotification;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Contracts\Auth\CanResetPassword;
use Laravel\Sanctum\HasApiTokens;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'idAuditor',
        'namaAuditor',
        'emelAuditor',
        'kataLaluanAuditor',
        'statusAuditor',
        'perananId'
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'kataLaluanAuditor',
        'remember_token',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'kataLaluanAuditor' => 'hashed',
    ];

    // Define email attribute
    public function getEmailAttribute()
    {
        return $this->emelAuditor;
    }

    // Define email setter
    public function setEmailAttribute($value)
    {
        $this->attributes['emelAuditor'] = $value;
    }

    public function peranan(): BelongsTo
    {
        return $this->belongsTo(Peranan::class, 'perananId');
    }

    public function superAdmins(): HasMany
    {
        return $this->hasMany(SuperUser::class, 'userId');
    }
}

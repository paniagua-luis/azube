<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Fortify\TwoFactorAuthenticatable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasApiTokens, HasProfilePhoto, Notifiable, TwoFactorAuthenticatable;

    protected $table = 'usuarios';
    protected $primaryKey = 'UsuarioID';

    protected $fillable = [
        'NombreUsuario',
        'Email', 
        'PasswordHash',
        'NombreCompleto',
        'FotoPerfil',
        'Descripcion',
        'Activo',
    ];

    protected $hidden = [
        'PasswordHash',
        'remember_token',
        'two_factor_recovery_codes',
        'two_factor_secret',
    ];

    protected $appends = [
        'profile_photo_url',
    ];

    // Mapeo para que Jetstream/Fortify funcionen con nuestros campos
    public function getEmailAttribute() {
        return $this->attributes['Email'] ?? null;
    }
    public function setEmailAttribute($value) {
        $this->attributes['Email'] = $value;
    }
    public function getPasswordAttribute() {
        return $this->attributes['PasswordHash'] ?? null;
    }
    public function setPasswordAttribute($value) {
        $this->attributes['PasswordHash'] = $value;
    }
    public function getNameAttribute() {
        return $this->attributes['NombreUsuario'] ?? null;
    }
    public function setNameAttribute($value) {
        $this->attributes['NombreUsuario'] = $value;
    }
    public function getAuthPassword() {
        return $this->PasswordHash;
    }

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}

<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use Notifiable;

    protected $fillable = [
        'nama',
        'email',
        'password',
        'status',
        'file_permohonan',
        'role',
        'status',
        'verif'
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    // RELASI KE PENGAJUAN
    public function pengajuan()
    {
        return $this->hasMany(Pengajuan::class);
    }
}

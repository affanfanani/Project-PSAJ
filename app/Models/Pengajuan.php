<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Pengajuan extends Model
{
    use HasFactory;

    // 🔥 pastikan nama tabel sesuai database
    protected $table = 'pengajuan';

    // 🔥 kolom yang boleh diisi
    protected $fillable = [
        'user_id',
        'nama',
        'nisn',
        'email',
        'jenis_surat',
        'alasan',
        'status',
        'catatan_admin'
    ];

    // 🔥 RELASI KE USER
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    // 🔥 RELASI KE BERKAS
    public function berkas()
    {
        return $this->hasMany(Berkas::class);
    }
}
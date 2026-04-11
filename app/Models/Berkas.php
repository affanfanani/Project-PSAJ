<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use App\Models\Pengajuan;

class Berkas extends Model
{
    use HasFactory;

    protected $table = 'berkas';
protected $fillable = [
    'pengajuan_id',
    'nama_file',
    'path_file'
];

    public function pengajuan()
    {
        return $this->belongsTo(Pengajuan::class);
    }
}
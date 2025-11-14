<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PendaftaranPMR extends Model
{
    use HasFactory;

    protected $table = 'pendaftaran_pmr';

    protected $fillable = [
        'nama_lengkap',
        'nama_panggilan',
        'ttl',
        'jenis_kelamin',
        'agama',
        'kelas',
        'no_hp',
        'alamat',
        'alasan',
        'foto',
        'nama_ayah',
        'nama_ibu',
        'no_hp_ortu',
        'alamat_ortu',
    ];
}

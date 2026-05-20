<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class LkpdSiswa extends Model
{
    use HasFactory;

    protected $table = 'lkpd_siswa';

    protected $fillable = [
        'nis',
        'nama_lengkap',
        'kelas',
    ];
}

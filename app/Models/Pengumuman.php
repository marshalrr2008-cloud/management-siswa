<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Pengumuman extends Model
{
    protected $table = 'pengumuman';

    protected $fillable = [
        'judul',
        'konten',
        'kategori',
        'target',
        'author_id',
        'is_active',
        'tanggal_publish',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}

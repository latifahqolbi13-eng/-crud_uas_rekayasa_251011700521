<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Buku extends Model
{
    protected $table = 'bukus';
    protected $primaryKey = 'id_buku';

    protected $fillable = [
        'gambar',
        'judul_buku',
        'penulis',
        'penerbit',
        'tahun_terbit',
    ];
}

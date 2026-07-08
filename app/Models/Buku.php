<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\Peminjaman;

class Buku extends Model
{
    protected $table = 'bukus';

    protected $fillable = [
        'judul',
        'pengarang',
        'tahun_terbit',
        'stok',
        'sinopsis',
        'sampul_buku'
    ];

    /**
     * Satu buku dapat dipinjam berkali-kali.
     */
    public function peminjamans()
    {
        return $this->hasMany(Peminjaman::class);
    }
}

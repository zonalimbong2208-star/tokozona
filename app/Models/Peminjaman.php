<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use App\Models\User;
use App\Models\Buku;

class Peminjaman extends Model
{
    protected $table = 'peminjamans';

    protected $fillable = [
        'user_id',
        'buku_id',
        'durasi',
        'biaya',
        'status'
    ];

    /**
     * Satu peminjaman dimiliki oleh satu user.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Satu peminjaman dimiliki oleh satu buku.
     */
    public function buku()
    {
        return $this->belongsTo(Buku::class);
    }
}
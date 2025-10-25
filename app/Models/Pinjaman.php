<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pinjaman extends Model
{
    use HasFactory;

    protected $table = 'pinjamans'; // ✨ pastikan Laravel pakai table ini

    protected $fillable = [
        'user_id',
        'buku_id',
        'nama_peminjam',
        'jumlah',
        'tanggal_pinjam',
        'tanggal_kembali',
        'status',
    ];

    public function buku()
    {
        return $this->belongsTo(\App\Models\Buku::class);
    }

    public function user()
    {
        return $this->belongsTo(\App\Models\User::class);
    }

}

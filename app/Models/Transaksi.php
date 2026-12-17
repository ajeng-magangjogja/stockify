<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Transaksi extends Model
{
    protected $table = 'transaksis';

    protected $fillable = [
        'kode_transaksi',
        'produk_id',
        'jenis_transaksi',
        'jumlah',
        'tanggal_transaksi',
        'keterangan',
        'user_id',
        'status',
    ];

    // Relasi: transaksi terhubung dengan satu produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Relasi: transaksi dibuat oleh satu pengguna
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

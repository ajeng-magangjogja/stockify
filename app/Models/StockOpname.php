<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StockOpname extends Model
{
    protected $table = 'stock_opnames';

    protected $fillable = [
        'kode_opname',
        'produk_id',
        'stok_sistem',
        'stok_fisik',
        'selisih',
        'tanggal_opname',
        'keterangan',
        'user_id',
        'status',
    ];

    // Relasi: stock opname terhubung dengan satu produk
    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    // Relasi: stock opname dibuat oleh satu pengguna
    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

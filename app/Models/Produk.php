<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
    'nama_produk',
    'kode_produk',
    'kategori_id',
    'stok',
    'stok_minimum',
    'satuan',
    'harga',
    'ukuran',
    'warna',
    'berat',
];

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}

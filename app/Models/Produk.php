<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Produk extends Model
{
    protected $table = 'produks';

    protected $fillable = [
        'nama_produk',
        'kode_produk',
        'foto',
        'kategori_id',
        'stok',
        'stok_minimum',
        'aktif',
        'satuan',
        'harga',
        'ukuran',
        'warna',
        'berat',
    ];

    // Relasi: produk dimiliki oleh satu kategori
    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
    // Relasi: produk memiliki banyak riwayat Stock Opname
    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class, 'produk_id');
    }
}

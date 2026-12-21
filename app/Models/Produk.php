<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }

    public function stockOpnames()
    {
        return $this->hasMany(StockOpname::class, 'produk_id');
    }

    // Relasi atribut lama, dipertahankan sementara
    public function atributProduks()
    {
        return $this->hasMany(AtributProduk::class, 'produk_id');
    }

    // Relasi ukuran produk
    public function ukuranProduks()
    {
        return $this->hasMany(UkuranProduk::class, 'produk_id');
    }

    // Relasi berat produk
    public function beratProduks()
    {
        return $this->hasMany(BeratProduk::class, 'produk_id');
    }

    // Relasi warna produk
    public function warnaProduks()
    {
        return $this->hasMany(WarnaProduk::class, 'produk_id');
    }

    public function variants(): HasMany
    {
    return $this->hasMany(ProdukVariant::class, 'produk_id');
    }
}

<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class UkuranProduk extends Model
{
    protected $table = 'ukuran_produks';

    protected $fillable = [
        'produk_id',
        'nama_ukuran',
        'nilai_ukuran',
        'satuan',
        'aktif',
    ];

    protected $casts = [
        'aktif' => 'boolean',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}

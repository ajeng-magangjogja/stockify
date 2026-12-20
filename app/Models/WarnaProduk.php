<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class WarnaProduk extends Model
{
    protected $table = 'warna_produks';

    protected $fillable = [
        'produk_id',
        'nama_warna',
        'kode_warna',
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

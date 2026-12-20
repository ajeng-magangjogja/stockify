<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BeratProduk extends Model
{
    protected $table = 'berat_produks';

    protected $fillable = [
        'produk_id',
        'nilai_berat',
        'satuan',
        'aktif',
    ];

    protected $casts = [
        'nilai_berat' => 'decimal:2',
        'aktif' => 'boolean',
    ];

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }
}

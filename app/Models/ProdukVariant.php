<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ProdukVariant extends Model
{
    protected $table = 'produk_variants';

    protected $fillable = [
        'produk_id',
        'kode_varian',
        'warna',
        'ukuran',
        'stok',
        'harga',
    ];

    public function produk(): BelongsTo
    {
        return $this->belongsTo(Produk::class);
    }
}

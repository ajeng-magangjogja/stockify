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

    public function produk()
    {
        return $this->belongsTo(Produk::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }
}

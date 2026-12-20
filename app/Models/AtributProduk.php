<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtributProduk extends Model
{
    use HasFactory;

    protected $table = 'atribut_produks';

    protected $fillable = [
        'produk_id',
        'jenis',
        'nama_atribut',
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
        return $this->belongsTo(Produk::class, 'produk_id');
    }

    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    public function scopeJenis($query, $jenis)
    {
        return $query->where('jenis', $jenis);
    }
}

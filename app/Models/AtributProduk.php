<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class AtributProduk extends Model
{
    use HasFactory;

    protected $table = 'atribut_produks';

    protected $fillable = [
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

    // Scope untuk mengambil atribut yang aktif
    public function scopeAktif($query)
    {
        return $query->where('aktif', true);
    }

    // Scope untuk mengambil atribut berdasarkan jenis
    public function scopeJenis($query, $jenis)
    {
        return $query->where('jenis', $jenis);
    }
}

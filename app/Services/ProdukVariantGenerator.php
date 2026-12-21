<?php

namespace App\Services;

use App\Models\Produk;
use App\Models\ProdukVariant;
use Illuminate\Support\Str;

class ProdukVariantGenerator
{
    public function generate(Produk $produk): void
    {
        $warnas = $produk->warnaProduks()
            ->where('aktif', true)
            ->pluck('nama_warna')
            ->unique()
            ->values()
            ->all();

        $ukurans = $produk->ukuranProduks()
            ->where('aktif', true)
            ->pluck('nilai_ukuran')
            ->unique()
            ->values()
            ->all();

        // Jika hanya salah satu atribut tersedia,
        // tetap buat varian berdasarkan atribut tersebut.
        if (empty($warnas) && empty($ukurans)) {
            return;
        }

        $warnas = !empty($warnas) ? $warnas : [null];
        $ukurans = !empty($ukurans) ? $ukurans : [null];

        foreach ($warnas as $warna) {
            foreach ($ukurans as $ukuran) {

                $kodeWarna = Str::upper(
                    Str::slug($warna ?? 'tanpa-warna')
                );

                $kodeUkuran = Str::upper(
                    Str::slug($ukuran ?? 'tanpa-ukuran')
                );

                $kodeVarian = "P{$produk->id}-{$kodeWarna}-{$kodeUkuran}";

                ProdukVariant::firstOrCreate(
                    [
                        'produk_id' => $produk->id,
                        'warna' => $warna,
                        'ukuran' => $ukuran,
                    ],
                    [
                        'kode_varian' => $kodeVarian,
                        'stok' => 0,
                        'harga' => $produk->harga,
                    ]
                );
            }
        }
    }
}

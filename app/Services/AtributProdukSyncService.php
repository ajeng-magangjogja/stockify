<?php

namespace App\Services;

use App\Models\Produk;
use App\Models\AtributProduk;
use Illuminate\Support\Facades\DB;

class AtributProdukSyncService
{
    public function sync(Produk $produk): void
    {
        DB::transaction(function () use ($produk) {

            // Hapus rekap atribut lama milik produk ini
            AtributProduk::where('produk_id', $produk->id)->delete();

            // Sinkronisasi ukuran
            foreach ($produk->ukuranProduks()->get() as $ukuran) {
                AtributProduk::create([
                    'produk_id' => $produk->id,
                    'jenis' => 'ukuran',
                    'nama_atribut' => trim(
                        $ukuran->nama_ukuran . ' ' .
                        $ukuran->nilai_ukuran
                    ),
                    'nilai_berat' => null,
                    'satuan' => $ukuran->satuan,
                    'aktif' => $ukuran->aktif,
                ]);
            }

            // Sinkronisasi warna
            foreach ($produk->warnaProduks()->get() as $warna) {
                AtributProduk::create([
                    'produk_id' => $produk->id,
                    'jenis' => 'warna',
                    'nama_atribut' => $warna->nama_warna,
                    'nilai_berat' => null,
                    'satuan' => null,
                    'aktif' => $warna->aktif,
                ]);
            }

            // Sinkronisasi berat
            foreach ($produk->beratProduks()->get() as $berat) {
                AtributProduk::create([
                    'produk_id' => $produk->id,
                    'jenis' => 'berat',
                    'nama_atribut' => $berat->nilai_berat . ' ' . $berat->satuan,
                    'nilai_berat' => $berat->nilai_berat,
                    'satuan' => $berat->satuan,
                    'aktif' => $berat->aktif,
                ]);
            }
        });
    }
}

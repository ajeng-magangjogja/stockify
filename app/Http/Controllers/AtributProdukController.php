<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class AtributProdukController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $produks = Produk::withCount([
            'ukuranProduks',
            'beratProduks',
            'warnaProduks',
        ])
            ->orderBy('nama_produk')
            ->paginate(10);

        $totalProduk = Produk::count();

        $produkMemilikiAtribut = Produk::whereHas('ukuranProduks')
            ->orWhereHas('beratProduks')
            ->orWhereHas('warnaProduks')
            ->count();

        $totalAtribut =
            \App\Models\UkuranProduk::count() +
            \App\Models\BeratProduk::count() +
            \App\Models\WarnaProduk::count();

        return view('atribut-produk.index', compact(
            'produks',
            'totalProduk',
            'produkMemilikiAtribut',
            'totalAtribut'
        ));
    }

    // Menampilkan detail atribut produk
    public function show(Produk $produk)
    {
        $produk->load([
            'kategori',
            'ukuranProduks',
            'beratProduks',
            'warnaProduks',
        ]);

        // Pagination khusus tabel warna: 10 data per halaman
        $warnaProduks = $produk->warnaProduks()
            ->paginate(10);

        return view('atribut-produk.show', compact(
            'produk',
            'warnaProduks'
        ));
    }
}

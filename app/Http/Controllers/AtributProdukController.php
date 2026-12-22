<?php

namespace App\Http\Controllers;

use App\Models\Produk;

class AtributProdukController extends Controller
{
    // Menampilkan daftar produk
    public function index()
    {
        $produks = Produk::withCount([
            'atributProduks',
        ])
            ->orderBy('nama_produk')
            ->paginate(10);

        $totalProduk = Produk::count();

        $produkMemilikiAtribut = Produk::whereHas('atributProduks')
            ->count();

        $totalAtribut = \App\Models\AtributProduk::count();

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
            'atributProduks',
        ]);

        return view('atribut-produk.show', compact('produk'));
    }
}

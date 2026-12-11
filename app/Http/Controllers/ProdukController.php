<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class ProdukController extends Controller
{
    // Menampilkan daftar barang
    public function index()
    {
        $produks = Produk::with('kategori')->latest()->get();

        return view('produk.index', compact('produks'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $kategoris = Kategori::all();

        return view('produk.create', compact('kategoris'));
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kode_produk' => 'required|string|max:255|unique:produks,kode_produk',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'ukuran' => 'nullable|string|max:100',
            'warna' => 'nullable|string|max:100',
            'berat' => 'nullable|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',
        ]);

        Produk::create($request->all());

        return redirect()->route('produk.index')
            ->with('success', 'Barang berhasil ditambahkan!');
    }

    // Menampilkan form edit barang
    public function edit(Produk $produk)
    {
        $kategoris = Kategori::all();

        return view('produk.edit', compact('produk', 'kategoris'));
    }

    // Memperbarui barang
    public function update(Request $request, Produk $produk)
    {
        $request->validate([
            'nama_produk' => 'required|string|max:255',
            'kode_produk' => [
                'required',
                'string',
                'max:255',
                Rule::unique('produks', 'kode_produk')
                    ->ignore($produk->id),
            ],
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'ukuran' => 'nullable|string|max:100',
            'warna' => 'nullable|string|max:100',
            'berat' => 'nullable|numeric|min:0',
        ]);

        $produk->update($request->all());

        return redirect()->route('produk.index')
            ->with('success', 'Barang berhasil diperbarui!');
    }

    // Menghapus barang
    public function destroy(Produk $produk)
    {
        $produk->delete();

        return redirect()->route('produk.index')
            ->with('success', 'Barang berhasil dihapus!');
    }
}
<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\BeratProduk;
use Illuminate\Http\Request;

class BeratProdukController extends Controller
{
    public function create(Produk $produk)
    {
        return view('atribut-produk.berat.create', compact('produk'));
    }

    public function store(Request $request, Produk $produk)
    {
        $validated = $request->validate([
            'nilai_berat' => 'required|numeric|gt:0',
            'satuan' => 'required|in:gram,kg',
        ]);

        $validated['produk_id'] = $produk->id;
        $validated['aktif'] = true;

        BeratProduk::create($validated);

        return redirect()
            ->route('atribut-produk.show', $produk->id)
            ->with('success', 'Berat produk berhasil ditambahkan.');
    }

    public function edit(BeratProduk $berat)
    {
        $berat->load('produk');

        return view('atribut-produk.berat.edit', compact('berat'));
    }

    public function update(Request $request, BeratProduk $berat)
    {
        $validated = $request->validate([
            'nilai_berat' => 'required|numeric|gt:0',
            'satuan' => 'required|in:gram,kg',
            'aktif' => 'required|boolean',
        ]);

        $berat->update($validated);

        return redirect()
            ->route('atribut-produk.show', $berat->produk_id)
            ->with('success', 'Berat produk berhasil diperbarui.');
    }

    public function destroy(BeratProduk $berat)
    {
        $produkId = $berat->produk_id;

        $berat->delete();

        return redirect()
            ->route('atribut-produk.show', $produkId)
            ->with('success', 'Berat produk berhasil dihapus.');
    }
}
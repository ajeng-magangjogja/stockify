<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\UkuranProduk;
use App\Services\ProdukVariantGenerator;
use App\Services\AtributProdukSyncService;
use Illuminate\Http\Request;

class UkuranProdukController extends Controller
{
    public function create(Produk $produk)
    {
        return view('atribut-produk.ukuran.create', compact('produk'));
    }

    public function store(
        Request $request,
        Produk $produk,
        ProdukVariantGenerator $variantGenerator,
        AtributProdukSyncService $syncService
    ) {
        $validated = $request->validate([
            'nama_ukuran' => 'required|string|max:100',
            'nilai_ukuran' => 'required|string|max:100',
            'satuan' => 'nullable|string|max:20',
        ]);

        $validated['produk_id'] = $produk->id;
        $validated['aktif'] = true;

        UkuranProduk::create($validated);

        $variantGenerator->generate($produk);

        // Sinkronisasi ke tabel atribut_produks
        $syncService->sync($produk);

        return redirect()
            ->route('atribut-produk.show', $produk->id)
            ->with('success', 'Ukuran berhasil ditambahkan dan varian diperbarui.');
    }

    public function edit(UkuranProduk $ukuran)
    {
        $ukuran->load('produk');

        return view('atribut-produk.ukuran.edit', compact('ukuran'));
    }

    public function update(
        Request $request,
        UkuranProduk $ukuran,
        AtributProdukSyncService $syncService
    ) {
        $validated = $request->validate([
            'nama_ukuran' => 'required|string|max:100',
            'nilai_ukuran' => 'required|string|max:100',
            'satuan' => 'nullable|string|max:20',
            'aktif' => 'required|boolean',
        ]);

        $ukuran->update($validated);

        $syncService->sync($ukuran->produk);

        return redirect()
            ->route('atribut-produk.show', $ukuran->produk_id)
            ->with('success', 'Ukuran produk berhasil diperbarui.');
    }

    public function destroy(
        UkuranProduk $ukuran,
        AtributProdukSyncService $syncService
    ) {
        $produkId = $ukuran->produk_id;
        $produk = $ukuran->produk;

        $ukuran->delete();

        $syncService->sync($produk);

        return redirect()
            ->route('atribut-produk.show', $produkId)
            ->with('success', 'Ukuran produk berhasil dihapus.');
    }
}

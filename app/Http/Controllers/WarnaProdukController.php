<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\WarnaProduk;
use App\Services\ProdukVariantGenerator;
use App\Services\AtributProdukSyncService;
use Illuminate\Http\Request;

class WarnaProdukController extends Controller
{
    public function create(Produk $produk)
    {
        return view('atribut-produk.warna.create', compact('produk'));
    }

    public function store(
        Request $request,
        Produk $produk,
        ProdukVariantGenerator $variantGenerator,
        AtributProdukSyncService $syncService
    ) {
        $validated = $request->validate([
            'nama_warna' => 'required|string|max:100',
            'kode_warna' => 'nullable|string|max:20',
        ]);

        $validated['produk_id'] = $produk->id;
        $validated['aktif'] = true;

        WarnaProduk::create($validated);

        $variantGenerator->generate($produk);

        // Sinkronisasi ke tabel atribut_produks
        $syncService->sync($produk);

        return redirect()
            ->route('atribut-produk.show', $produk->id)
            ->with('success', 'Warna berhasil ditambahkan dan varian diperbarui.');
    }

    public function edit(WarnaProduk $warna)
    {
        $warna->load('produk');

        return view('atribut-produk.warna.edit', compact('warna'));
    }

    public function update(
        Request $request,
        WarnaProduk $warna,
        AtributProdukSyncService $syncService
    ) {
        $validated = $request->validate([
            'nama_warna' => 'required|string|max:100',
            'kode_warna' => 'nullable|string|max:20',
            'aktif' => 'required|boolean',
        ]);

        $warna->update($validated);

        $syncService->sync($warna->produk);

        return redirect()
            ->route('atribut-produk.show', $warna->produk_id)
            ->with('success', 'Warna produk berhasil diperbarui.');
    }

    public function destroy(
        WarnaProduk $warna,
        AtributProdukSyncService $syncService
    ) {
        $produkId = $warna->produk_id;
        $produk = $warna->produk;

        $warna->delete();

        $syncService->sync($produk);

        return redirect()
            ->route('atribut-produk.show', $produkId)
            ->with('success', 'Warna produk berhasil dihapus.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\WarnaProduk;
use App\Services\ProdukVariantGenerator;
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
            ProdukVariantGenerator $variantGenerator
        ) {
            $validated = $request->validate([
                'nama_warna' => 'required|string|max:100',
                'kode_warna' => 'nullable|string|max:20',
            ]);

            $validated['produk_id'] = $produk->id;
            $validated['aktif'] = true;

            WarnaProduk::create($validated);

            // Buat kombinasi varian otomatis
            $variantGenerator->generate($produk);

            return redirect()
                ->route('atribut-produk.show', $produk->id)
                ->with('success', 'Warna berhasil ditambahkan dan varian diperbarui.');
        }

    public function edit(WarnaProduk $warna)
    {
        $warna->load('produk');

        return view('atribut-produk.warna.edit', compact('warna'));
    }

    public function update(Request $request, WarnaProduk $warna)
    {
        $validated = $request->validate([
            'nama_warna' => 'required|string|max:100',
            'kode_warna' => 'nullable|string|max:20',
            'aktif' => 'required|boolean',
        ]);

        $warna->update($validated);

        return redirect()
            ->route('atribut-produk.show', $warna->produk_id)
            ->with('success', 'Warna produk berhasil diperbarui.');
    }

    public function destroy(WarnaProduk $warna)
    {
        $produkId = $warna->produk_id;

        $warna->delete();

        return redirect()
            ->route('atribut-produk.show', $produkId)
            ->with('success', 'Warna produk berhasil dihapus.');
    }
}
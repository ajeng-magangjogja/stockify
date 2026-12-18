<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\ProdukService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ProdukController extends Controller
{
    protected $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    // Menampilkan daftar barang
    public function index()
    {
        $produks = $this->produkService->getAllActive();

        return view('produk.index', compact('produks'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $this->authorizeManager();

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.create', compact('kategoris'));
    }

    // Menyimpan barang baru
    

    public function store(Request $request)
    {
    $this->authorizeManager();

    $request->validate([
        'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
    ]);

    $data = $request->except('foto');

    if ($request->hasFile('foto')) {
        $data['foto'] = $request->file('foto')
            ->store('produk', 'public');
    }

    $this->produkService->create($data);

    return redirect()->route('produk.index')
        ->with('success', 'Barang berhasil ditambahkan.');
    }


    // Menampilkan form edit barang
    public function edit(Produk $produk)
    {
        $this->authorizeManager();

        abort_unless($produk->aktif, 404);

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.edit', compact('produk', 'kategoris'));
    }

    // Memperbarui data barang
    public function update(Request $request, Produk $produk)
    {
        $this->authorizeManager();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {

            // Hapus foto lama jika ada
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }

            // Simpan foto baru
            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');

        } else {
            // Pertahankan foto lama
            $data['foto'] = $produk->foto;
        }

        $this->produkService->update($produk, $data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    // Menonaktifkan barang tanpa menghapus riwayat
    public function destroy(Produk $produk)
    {
        $this->authorizeManager();

        abort_unless($produk->aktif, 404);

        $this->produkService->deactivate($produk);

        return redirect()
            ->route('produk.index')
            ->with(
                'success',
                'Barang berhasil dinonaktifkan. Riwayat transaksi dan stock opname tetap tersimpan.'
            );
    }

    // Memastikan hanya Manager yang dapat mengelola barang
    private function authorizeManager()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'manager',
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }
}

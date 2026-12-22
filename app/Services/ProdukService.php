<?php

namespace App\Services;

use App\Models\Produk;
use App\Repositories\ProdukRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class ProdukService
{
    protected $produkRepository;

    public function __construct(ProdukRepository $produkRepository)
    {
        $this->produkRepository = $produkRepository;
    }

    // Mengambil seluruh produk aktif
    public function getAllActive()
    {
        return $this->produkRepository->getAllActive();
    }

    // Mengambil seluruh kategori
    public function getAllCategories()
    {
        return $this->produkRepository->getAllCategories();
    }

    // Menambahkan produk baru
    public function create(array $data)
    {
        $validated = Validator::make($data, [
            'nama_produk' => 'required|string|max:255',
            'foto' => 'nullable|string|max:255',
            'kode_produk' => 'required|string|max:255|unique:produks,kode_produk',
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'berat' => 'nullable|numeric|min:0',
            'satuan_berat' => 'required_with:berat|nullable|in:gram,kg,mg',
        ])->validate();

        return DB::transaction(function () use ($validated) {

            $nilaiBerat = $validated['berat'] ?? null;
            $satuanBerat = $validated['satuan_berat'] ?? null;

            unset(
                $validated['berat'],
                $validated['satuan_berat']
            );

            $validated['aktif'] = true;

            // Simpan produk
            $produk = $this->produkRepository->create($validated);

            // Simpan atribut berat jika diisi
            if ($nilaiBerat !== null && $nilaiBerat !== '') {
                $produk->beratProduks()->create([
                    'nilai_berat' => $nilaiBerat,
                    'satuan' => $satuanBerat,
                    'aktif' => true,
                ]);
            }

            return $produk->load('beratProduks');
        });
    }

    // Memperbarui produk
    public function update(Produk $produk, array $data)
    {
        $validated = Validator::make($data, [
            'nama_produk' => 'required|string|max:255',
            'foto' => 'nullable|string|max:255',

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
            'berat' => 'nullable|numeric|min:0',
            'satuan_berat' => 'required_with:berat|nullable|in:gram,kg,mg',
        ])->validate();

        return DB::transaction(function () use ($produk, $validated) {

            $nilaiBerat = $validated['berat'] ?? null;
            $satuanBerat = $validated['satuan_berat'] ?? null;

            unset(
                $validated['berat'],
                $validated['satuan_berat']
            );

            // Update data produk
            $this->produkRepository->update($produk, $validated);

            // Cari atribut berat aktif
            $beratAktif = $produk->beratProduks()
                ->where('aktif', true)
                ->first();

            if ($nilaiBerat !== null && $nilaiBerat !== '') {

                if ($beratAktif) {
                    $beratAktif->update([
                        'nilai_berat' => $nilaiBerat,
                        'satuan' => $satuanBerat,
                        'aktif' => true,
                    ]);
                } else {
                    $produk->beratProduks()->create([
                        'nilai_berat' => $nilaiBerat,
                        'satuan' => $satuanBerat,
                        'aktif' => true,
                    ]);
                }

            } else {
                $produk->beratProduks()
                    ->where('aktif', true)
                    ->update(['aktif' => false]);
            }

            return $produk->fresh(['beratProduks']);
        });
    }

    // Menghapus produk
    public function delete(Produk $produk)
    {
        return $this->produkRepository->delete($produk);
    }

    // Menonaktifkan produk
    public function deactivate(Produk $produk)
    {
        return $this->produkRepository->deactivate($produk);
    }
}

<?php

namespace App\Services;

use App\Models\Produk;
use App\Repositories\ProdukRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;

class ProdukService
{
    protected $produkRepository;

    public function __construct(ProdukRepository $produkRepository)
    {
        $this->produkRepository = $produkRepository;
    }

    public function getAllActive()
    {
        return $this->produkRepository->getAllActive();
    }

    public function getAllCategories()
    {
        return $this->produkRepository->getAllCategories();
    }

    public function create(array $data)
    {
        $validated = Validator::make($data, [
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
        ])->validate();

        $validated['aktif'] = true;

        return $this->produkRepository->create($validated);
    }

    public function update(Produk $produk, array $data)
    {
        $validated = Validator::make($data, [
            'nama_produk' => 'required|string|max:255',
            'kode_produk' => [
                'required',
                'string',
                'max:255',
                Rule::unique('produks', 'kode_produk')->ignore($produk->id),
            ],
            'kategori_id' => 'required|exists:kategoris,id',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'ukuran' => 'nullable|string|max:100',
            'warna' => 'nullable|string|max:100',
            'berat' => 'nullable|numeric|min:0',
        ])->validate();

        return $this->produkRepository->update($produk, $validated);
    }

    public function deactivate(Produk $produk)
    {
        return $this->produkRepository->deactivate($produk);
    }
}

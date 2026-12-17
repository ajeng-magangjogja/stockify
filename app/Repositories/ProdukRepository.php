<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\Kategori;

class ProdukRepository
{
    // Mengambil semua produk aktif beserta kategorinya
    public function getAllActive()
    {
        return Produk::with('kategori')
            ->where('aktif', true)
            ->latest()
            ->get();
    }

    // Mengambil seluruh kategori
    public function getAllCategories()
    {
        return Kategori::orderBy('nama_kategori')->get();
    }

    // Menyimpan produk baru
    public function create(array $data)
    {
        return Produk::create($data);
    }

    // Memperbarui produk
    public function update(Produk $produk, array $data)
    {
        return $produk->update($data);
    }

    // Menonaktifkan produk
    public function deactivate(Produk $produk)
    {
        return $produk->update([
            'aktif' => false,
        ]);
    }
}

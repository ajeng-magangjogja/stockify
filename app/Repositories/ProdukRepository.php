<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\Kategori;
use Illuminate\Support\Facades\DB;

class ProdukRepository
{
    // Mengambil semua produk aktif beserta kategorinya dan berat
    public function getAllActive()
    {
    return Produk::with([
        'kategori',
        'beratProduks',
        'variants',
    ])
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

// Menghapus produk permanen beserta seluruh relasinya
    public function delete(Produk $produk)
    {
        return DB::transaction(function () use ($produk) {
            $produk->variants()->delete();
            $produk->atributProduks()->delete();
            $produk->ukuranProduks()->delete();
            $produk->warnaProduks()->delete();
            $produk->beratProduks()->delete();

            return $produk->delete();
        });
    }


    // Menonaktifkan produk (fungsi lama dipertahankan)
    public function deactivate(Produk $produk)
    {
        return $produk->update([
            'aktif' => false,
        ]);
    }
}

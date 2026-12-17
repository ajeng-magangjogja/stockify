<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\StockOpname;

class StockOpnameRepository
{
    // Mengambil seluruh data Stock Opname
    public function getAll()
    {
        return StockOpname::with(['produk', 'user'])
            ->latest()
            ->get();
    }

    // Mengambil barang yang masih aktif
    public function getActiveProducts()
    {
        return Produk::where('aktif', true)
            ->orderBy('nama_produk')
            ->get();
    }

    // Mengambil Stock Opname berdasarkan ID
    public function findById($id)
    {
        return StockOpname::with(['produk', 'user'])
            ->findOrFail($id);
    }

    // Mengambil barang dan mengunci datanya
    public function findProductForUpdate($id)
    {
        return Produk::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Mengambil Stock Opname dan mengunci datanya
    public function findStockOpnameForUpdate($id)
    {
        return StockOpname::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Menyimpan Stock Opname baru
    public function create(array $data)
    {
        return StockOpname::create($data);
    }

    // Memperbarui Stock Opname
    public function update(StockOpname $stockOpname, array $data)
    {
        return $stockOpname->update($data);
    }

    // Memperbarui stok barang
    public function updateProductStock(Produk $produk, int $stok)
    {
        return $produk->update([
            'stok' => $stok,
        ]);
    }

    // Menghapus Stock Opname
    public function delete(StockOpname $stockOpname)
    {
        return $stockOpname->delete();
    }
}

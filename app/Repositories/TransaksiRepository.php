<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\Transaksi;

class TransaksiRepository
{
    // Mengambil seluruh transaksi beserta relasinya
    public function getAll()
    {
        return Transaksi::with(['produk', 'user'])
            ->latest()
            ->get();
    }

    // Mengambil produk yang masih aktif
    public function getActiveProducts()
    {
        return Produk::where('aktif', true)->get();
    }

    // Mengambil produk dan mengunci datanya selama transaksi database
    public function findProductForUpdate($id)
    {
        return Produk::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Mengambil transaksi dan mengunci datanya
    public function findTransactionForUpdate($id)
    {
        return Transaksi::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Menyimpan transaksi baru
    public function create(array $data)
    {
        return Transaksi::create($data);
    }

    // Menambah stok barang
    public function increaseStock(Produk $produk, int $jumlah)
    {
        return $produk->increment('stok', $jumlah);
    }

    // Mengurangi stok barang
    public function decreaseStock(Produk $produk, int $jumlah)
    {
        return $produk->decrement('stok', $jumlah);
    }

    // Memperbarui status transaksi
    public function updateStatus(Transaksi $transaksi, string $status)
    {
        return $transaksi->update([
            'status' => $status,
        ]);
    }
}

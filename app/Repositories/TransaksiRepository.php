<?php

namespace App\Repositories;

use App\Models\Produk;
use App\Models\ProdukVariant;
use App\Models\Transaksi;

class TransaksiRepository
{
    // Mengambil transaksi beserta produk, varian, dan pengguna
    public function getAll()
    {
        return Transaksi::with(['produk', 'variant', 'user'])
            ->latest()
            ->get();
    }

    // Mengambil produk aktif beserta seluruh variannya
    public function getActiveProducts()
    {
        return Produk::with('variants')
            ->where('aktif', true)
            ->orderBy('nama_produk')
            ->get();
    }

    // Mengunci produk selama transaksi database
    public function findProductForUpdate($id)
    {
        return Produk::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Mengunci varian dan memastikan varian milik produk yang dipilih
    public function findVariantForUpdate($variantId, $produkId)
    {
        return ProdukVariant::where('id', $variantId)
            ->where('produk_id', $produkId)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Mengunci transaksi
    public function findTransactionForUpdate($id)
    {
        return Transaksi::where('id', $id)
            ->lockForUpdate()
            ->firstOrFail();
    }

    // Menyimpan transaksi
    public function create(array $data)
    {
        return Transaksi::create($data);
    }

    // Menambah stok varian
    public function increaseVariantStock(ProdukVariant $variant, int $jumlah)
    {
        return $variant->increment('stok', $jumlah);
    }

    // Mengurangi stok varian
    public function decreaseVariantStock(ProdukVariant $variant, int $jumlah)
    {
        return $variant->decrement('stok', $jumlah);
    }

    // Menyamakan stok utama produk dengan total stok seluruh varian
    public function syncProductStock(Produk $produk)
    {
        $totalStok = $produk->variants()->sum('stok');

        return $produk->update([
            'stok' => $totalStok,
        ]);
    }

    // Memperbarui status transaksi
    public function updateStatus(Transaksi $transaksi, string $status)
    {
        return $transaksi->update([
            'status' => $status,
        ]);
    }
}
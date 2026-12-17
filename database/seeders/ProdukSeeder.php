<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProdukSeeder extends Seeder
{
    public function run(): void
    {
        $kategoriFashion = DB::table('kategoris')
            ->where('nama_kategori', 'Fashion')
            ->value('id');

        $kategoriAccessories = DB::table('kategoris')
            ->where('nama_kategori', 'Accessories')
            ->value('id');

        $kategoriSports = DB::table('kategoris')
            ->where('nama_kategori', 'Sports')
            ->value('id');

        $produks = [
            [
                'nama_produk' => 'Kaos Polos',
                'kode_produk' => 'FASH001',
                'kategori_id' => $kategoriFashion,
                'stok' => 50,
                'aktif' => true,
                'stok_minimum' => 5,
                'satuan' => 'pcs',
                'harga' => 75000,
                'ukuran' => 'M',
                'warna' => 'Hitam',
                'berat' => 200,
            ],
            [
                'nama_produk' => 'Topi Casual',
                'kode_produk' => 'ACC001',
                'kategori_id' => $kategoriAccessories,
                'stok' => 30,
                'aktif' => true,
                'stok_minimum' => 5,
                'satuan' => 'pcs',
                'harga' => 45000,
                'ukuran' => 'All Size',
                'warna' => 'Putih',
                'berat' => 100,
            ],
            [
                'nama_produk' => 'Bola Sepak',
                'kode_produk' => 'SPT001',
                'kategori_id' => $kategoriSports,
                'stok' => 20,
                'aktif' => true,
                'stok_minimum' => 3,
                'satuan' => 'pcs',
                'harga' => 150000,
                'ukuran' => 'Standar',
                'warna' => 'Putih',
                'berat' => 450,
            ],
        ];

        foreach ($produks as $produk) {
            DB::table('produks')->updateOrInsert(
                ['kode_produk' => $produk['kode_produk']],
                array_merge($produk, [
                    'updated_at' => now(),
                ])
            );
        }
    }
}

<?php

namespace App\Services;

use App\Models\StockOpname;
use App\Repositories\StockOpnameRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;

class StockOpnameService
{
    protected $stockOpnameRepository;

    public function __construct(StockOpnameRepository $stockOpnameRepository)
    {
        $this->stockOpnameRepository = $stockOpnameRepository;
    }

    public function getAll()
    {
        return $this->stockOpnameRepository->getAll();
    }

    public function getActiveProducts()
    {
        return $this->stockOpnameRepository->getActiveProducts();
    }

    // Menyimpan Stock Opname baru
    public function store(array $data, int $userId)
    {
        $validated = Validator::make($data, [
            'produk_id' => [
                'required',
                Rule::exists('produks', 'id')->where('aktif', true),
            ],
            'stok_fisik' => 'required|integer|min:0',
            'tanggal_opname' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'produk_id.exists' => 'Barang tidak ditemukan atau sudah dinonaktifkan.',
        ])->validate();

        return DB::transaction(function () use ($validated, $userId) {
            $produk = $this->stockOpnameRepository
                ->findProductForUpdate($validated['produk_id']);

            $stokSistem = $produk->stok;
            $stokFisik = $validated['stok_fisik'];

            $this->stockOpnameRepository->create([
                'kode_opname' => 'OP-' . now()->format('YmdHis'),
                'produk_id' => $produk->id,
                'stok_sistem' => $stokSistem,
                'stok_fisik' => $stokFisik,
                'selisih' => $stokFisik - $stokSistem,
                'tanggal_opname' => $validated['tanggal_opname'],
                'keterangan' => $validated['keterangan'] ?? null,
                'user_id' => $userId,
                'status' => 'menunggu',
            ]);

            return true;
        });
    }

    // Mengambil data untuk diedit
    public function findById($id)
    {
        return $this->stockOpnameRepository->findById($id);
    }

    // Mengedit dan mengonfirmasi Stock Opname
    public function confirm($id, array $data)
    {
        $validated = Validator::make($data, [
            'stok_fisik' => 'required|integer|min:0',
            'tanggal_opname' => 'required|date',
            'keterangan' => 'nullable|string',
        ])->validate();

        return DB::transaction(function () use ($id, $validated) {
            $stockOpname = $this->stockOpnameRepository
                ->findStockOpnameForUpdate($id);

            if ($stockOpname->status !== 'menunggu') {
                return [
                    'success' => false,
                    'message' => 'Stock Opname sudah dikonfirmasi.',
                ];
            }

            $produk = $this->stockOpnameRepository
                ->findProductForUpdate($stockOpname->produk_id);

            $stokFisik = $validated['stok_fisik'];

            $this->stockOpnameRepository->update($stockOpname, [
                'stok_fisik' => $stokFisik,
                'selisih' => $stokFisik - $stockOpname->stok_sistem,
                'tanggal_opname' => $validated['tanggal_opname'],
                'keterangan' => $validated['keterangan'] ?? null,
                'status' => 'selesai',
            ]);

            $this->stockOpnameRepository->updateProductStock(
                $produk,
                $stokFisik
            );

            return [
                'success' => true,
                'message' => 'Stock Opname berhasil dikonfirmasi.',
            ];
        });
    }

    // Menghapus Stock Opname yang masih menunggu
    public function delete($id)
    {
        return DB::transaction(function () use ($id) {
            $stockOpname = $this->stockOpnameRepository
                ->findStockOpnameForUpdate($id);

            if ($stockOpname->status !== 'menunggu') {
                return [
                    'success' => false,
                    'message' => 'Stock Opname yang sudah selesai tidak dapat dihapus.',
                ];
            }

            $this->stockOpnameRepository->delete($stockOpname);

            return [
                'success' => true,
                'message' => 'Data Stock Opname berhasil dihapus.',
            ];
        });
    }
}


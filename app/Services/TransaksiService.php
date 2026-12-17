<?php

namespace App\Services;

use App\Repositories\TransaksiRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class TransaksiService
{
    protected $transaksiRepository;

    public function __construct(TransaksiRepository $transaksiRepository)
    {
        $this->transaksiRepository = $transaksiRepository;
    }

    public function getAll()
    {
        return $this->transaksiRepository->getAll();
    }

    public function getActiveProducts()
    {
        return $this->transaksiRepository->getActiveProducts();
    }

    // Menyimpan transaksi baru
    public function store(array $data, int $userId)
    {
        $validated = Validator::make($data, [
            'produk_id' => [
                'required',
                Rule::exists('produks', 'id')->where('aktif', true),
            ],
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'produk_id.exists' => 'Barang tidak ditemukan atau sudah dinonaktifkan.',
        ])->validate();

        return DB::transaction(function () use ($validated, $userId) {
            $produk = $this->transaksiRepository
                ->findProductForUpdate($validated['produk_id']);

            if (
                $validated['jenis_transaksi'] === 'keluar' &&
                $produk->stok < $validated['jumlah']
            ) {
                return [
                    'success' => false,
                    'message' => 'Stok barang tidak mencukupi.',
                ];
            }

            if ($validated['jenis_transaksi'] === 'masuk') {
                $this->transaksiRepository->increaseStock(
                    $produk,
                    $validated['jumlah']
                );

                $status = 'dikonfirmasi';
            } else {
                $status = 'persiapan';
            }

            $this->transaksiRepository->create([
                'kode_transaksi' => 'TRX-' . now()->format('YmdHis'),
                'produk_id' => $validated['produk_id'],
                'jenis_transaksi' => $validated['jenis_transaksi'],
                'jumlah' => $validated['jumlah'],
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'keterangan' => $validated['keterangan'] ?? null,
                'user_id' => $userId,
                'status' => $status,
            ]);

            return [
                'success' => true,
                'message' => 'Transaksi berhasil disimpan.',
            ];
        });
    }

    // Konfirmasi transaksi keluar oleh Manager
    public function confirm($id)
    {
        return DB::transaction(function () use ($id) {
            $transaksi = $this->transaksiRepository
                ->findTransactionForUpdate($id);

            if ($transaksi->status !== 'persiapan') {
                return [
                    'success' => false,
                    'message' => 'Transaksi sudah diproses.',
                ];
            }

            $produk = $this->transaksiRepository
                ->findProductForUpdate($transaksi->produk_id);

            if ($produk->stok < $transaksi->jumlah) {
                return [
                    'success' => false,
                    'message' => 'Stok tidak mencukupi untuk konfirmasi.',
                ];
            }

            $this->transaksiRepository->decreaseStock(
                $produk,
                $transaksi->jumlah
            );

            $this->transaksiRepository->updateStatus(
                $transaksi,
                'dikonfirmasi'
            );

            return [
                'success' => true,
                'message' => 'Transaksi berhasil dikonfirmasi.',
            ];
        });
    }
}

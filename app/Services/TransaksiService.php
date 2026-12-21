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
            'variant_id' => [
                'required',
                Rule::exists('produk_variants', 'id'),
            ],
            'jenis_transaksi' => 'required|in:masuk,keluar',
            'jumlah' => 'required|integer|min:1',
            'tanggal_transaksi' => 'required|date',
            'keterangan' => 'nullable|string',
        ], [
            'produk_id.exists' => 'Barang tidak ditemukan atau sudah dinonaktifkan.',
            'variant_id.required' => 'Silakan pilih varian produk.',
            'variant_id.exists' => 'Varian produk tidak ditemukan.',
        ])->validate();

        return DB::transaction(function () use ($validated, $userId) {
            $produk = $this->transaksiRepository
                ->findProductForUpdate($validated['produk_id']);

            $variant = $this->transaksiRepository
                ->findVariantForUpdate(
                    $validated['variant_id'],
                    $produk->id
                );

            if (
                $validated['jenis_transaksi'] === 'keluar' &&
                $variant->stok < $validated['jumlah']
            ) {
                return [
                    'success' => false,
                    'message' => 'Stok varian tidak mencukupi.',
                ];
            }

            $this->transaksiRepository->create([
                'kode_transaksi' => 'TRX-' . now()->format('YmdHis') . '-' . random_int(100, 999),
                'produk_id' => $produk->id,
                'variant_id' => $variant->id,
                'jenis_transaksi' => $validated['jenis_transaksi'],
                'jumlah' => $validated['jumlah'],
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'keterangan' => $validated['keterangan'] ?? null,
                'user_id' => $userId,
                'status' => 'persiapan',
            ]);

            return [
                'success' => true,
                'message' => 'Transaksi berhasil disimpan dan menunggu konfirmasi Manager.',
            ];
        });
    }

    // Konfirmasi transaksi oleh Manager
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

            $variant = $this->transaksiRepository
                ->findVariantForUpdate(
                    $transaksi->variant_id,
                    $produk->id
                );

            if ($transaksi->jenis_transaksi === 'masuk') {
                $this->transaksiRepository->increaseVariantStock(
                    $variant,
                    $transaksi->jumlah
                );
            } else {
                if ($variant->stok < $transaksi->jumlah) {
                    return [
                        'success' => false,
                        'message' => 'Stok varian tidak mencukupi untuk konfirmasi.',
                    ];
                }

                $this->transaksiRepository->decreaseVariantStock(
                    $variant,
                    $transaksi->jumlah
                );
            }

            $this->transaksiRepository->syncProductStock($produk);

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
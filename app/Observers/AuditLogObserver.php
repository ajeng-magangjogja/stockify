<?php

namespace App\Observers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class AuditLogObserver
{
    // =========================
    // AKTIVITAS PRODUK
    // =========================

    public function created(Produk $produk): void
    {
        $this->catat(
            'Tambah Produk',
            'Menambahkan produk: ' . $produk->nama_produk
        );
    }

    public function updated(Produk $produk): void
    {
        $this->catat(
            'Ubah Produk',
            'Memperbarui produk: ' . $produk->nama_produk
        );
    }

    public function deleted(Produk $produk): void
    {
        $this->catat(
            'Hapus Produk',
            'Menghapus produk: ' . $produk->nama_produk
        );
    }

    // =========================
    // AKTIVITAS TRANSAKSI
    // =========================

    public function createdTransaksi(Transaksi $transaksi): void
    {
        $jenis = $transaksi->jenis_transaksi === 'masuk'
            ? 'Barang Masuk'
            : 'Barang Keluar';

        $this->catat(
            'Transaksi ' . $jenis,
            'Membuat transaksi ' . $transaksi->kode_transaksi .
            ' sebanyak ' . $transaksi->jumlah . ' unit.'
        );
    }

    public function updatedTransaksi(Transaksi $transaksi): void
    {
        if ($transaksi->wasChanged('status')) {
            $this->catat(
                'Konfirmasi Transaksi',
                'Status transaksi ' . $transaksi->kode_transaksi .
                ' berubah menjadi ' . $transaksi->status . '.'
            );
        }
    }

    // =========================
    // FUNGSI PENCATATAN
    // =========================

    private function catat(string $aktivitas, string $deskripsi): void
    {
        AuditLog::create([
            'user_id' => Auth::id(),
            'aktivitas' => $aktivitas,
            'deskripsi' => $deskripsi,
        ]);
    }
}

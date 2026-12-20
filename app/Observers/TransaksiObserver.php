<?php

namespace App\Observers;

use App\Models\Transaksi;
use App\Models\AuditLog;
use Illuminate\Support\Facades\Auth;

class TransaksiObserver
{
    // Ketika transaksi dibuat
    public function created(Transaksi $transaksi): void
    {
        $jenis = $transaksi->jenis_transaksi === 'masuk'
            ? 'Barang Masuk'
            : 'Barang Keluar';

        AuditLog::create([
            'user_id' => Auth::id() ?? $transaksi->user_id,
            'aktivitas' => 'Transaksi ' . $jenis,
            'deskripsi' => 'Membuat transaksi ' .
                $transaksi->kode_transaksi .
                ' sebanyak ' . $transaksi->jumlah . ' unit.',
        ]);
    }

    // Ketika status transaksi berubah
    public function updated(Transaksi $transaksi): void
    {
        if ($transaksi->wasChanged('status')) {
            AuditLog::create([
                'user_id' => Auth::id(),
                'aktivitas' => 'Konfirmasi Transaksi',
                'deskripsi' => 'Status transaksi ' .
                    $transaksi->kode_transaksi .
                    ' berubah menjadi ' . $transaksi->status . '.',
            ]);
        }
    }
}

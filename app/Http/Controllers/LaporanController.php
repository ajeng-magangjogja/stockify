<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    public function index(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalAkhir = $request->tanggal_akhir;

        $queryMasuk = Transaksi::where('jenis_transaksi', 'masuk')
            ->where('status', 'dikonfirmasi');

        $queryKeluar = Transaksi::where('jenis_transaksi', 'keluar')
            ->where('status', 'dikonfirmasi');

        $queryTransaksi = Transaksi::with(['produk', 'user']);

        if ($tanggalMulai) {
            $queryMasuk->whereDate('tanggal_transaksi', '>=', $tanggalMulai);
            $queryKeluar->whereDate('tanggal_transaksi', '>=', $tanggalMulai);
            $queryTransaksi->whereDate('tanggal_transaksi', '>=', $tanggalMulai);
        }

        if ($tanggalAkhir) {
            $queryMasuk->whereDate('tanggal_transaksi', '<=', $tanggalAkhir);
            $queryKeluar->whereDate('tanggal_transaksi', '<=', $tanggalAkhir);
            $queryTransaksi->whereDate('tanggal_transaksi', '<=', $tanggalAkhir);
        }

        $totalMasuk = $queryMasuk->sum('jumlah');
        $totalKeluar = $queryKeluar->sum('jumlah');

        $totalProduk = Produk::count();

        $stokMenipis = Produk::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->get();

        $transaksis = $queryTransaksi->latest()->get();

        return view('laporan.index', compact(
            'totalMasuk',
            'totalKeluar',
            'totalProduk',
            'transaksis',
            'stokMenipis',
            'tanggalMulai',
            'tanggalAkhir'
        ));
    }
    public function export(Request $request)
{
    $query = Transaksi::with(['produk', 'user']);

    if ($request->tanggal_mulai) {
        $query->whereDate(
            'tanggal_transaksi',
            '>=',
            $request->tanggal_mulai
        );
    }

    if ($request->tanggal_akhir) {
        $query->whereDate(
            'tanggal_transaksi',
            '<=',
            $request->tanggal_akhir
        );
    }

    $transaksis = $query->latest()->get();

    return response()->streamDownload(function () use ($transaksis) {
        $file = fopen('php://output', 'w');

        // BOM agar karakter UTF-8 terbaca dengan baik di Excel
        fwrite($file, "\xEF\xBB\xBF");

        fputcsv($file, [
            'No',
            'Kode Transaksi',
            'Nama Barang',
            'Jenis Transaksi',
            'Jumlah',
            'Tanggal',
            'Pengguna',
            'Status'
        ], ';');

        foreach ($transaksis as $index => $transaksi) {
            fputcsv($file, [
                $index + 1,
                $transaksi->kode_transaksi,
                $transaksi->produk->nama_produk ?? '-',
                $transaksi->jenis_transaksi,
                $transaksi->jumlah,
                $transaksi->tanggal_transaksi,
                $transaksi->user->name ?? '-',
                $transaksi->status
            ], ';');
        }

        fclose($file);

    }, 'laporan-stockify.csv');
}

public function exportPdf(Request $request)
{
    $query = Transaksi::with(['produk', 'user']);

    $queryMasuk = Transaksi::where('jenis_transaksi', 'masuk')
        ->where('status', 'dikonfirmasi');

    $queryKeluar = Transaksi::where('jenis_transaksi', 'keluar')
        ->where('status', 'dikonfirmasi');

    if ($request->tanggal_mulai) {
        $query->whereDate('tanggal_transaksi', '>=', $request->tanggal_mulai);
        $queryMasuk->whereDate('tanggal_transaksi', '>=', $request->tanggal_mulai);
        $queryKeluar->whereDate('tanggal_transaksi', '>=', $request->tanggal_mulai);
    }

    if ($request->tanggal_akhir) {
        $query->whereDate('tanggal_transaksi', '<=', $request->tanggal_akhir);
        $queryMasuk->whereDate('tanggal_transaksi', '<=', $request->tanggal_akhir);
        $queryKeluar->whereDate('tanggal_transaksi', '<=', $request->tanggal_akhir);
    }

    $transaksis = $query->latest()->get();

    $totalMasuk = $queryMasuk->sum('jumlah');
    $totalKeluar = $queryKeluar->sum('jumlah');
    $jumlahTransaksi = $transaksis->count();

    $tanggalMulai = $request->tanggal_mulai;
    $tanggalAkhir = $request->tanggal_akhir;
    $tanggalCetak = now()->format('d/m/Y');

    $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView(
        'laporan.pdf',
        compact(
            'transaksis',
            'totalMasuk',
            'totalKeluar',
            'jumlahTransaksi',
            'tanggalMulai',
            'tanggalAkhir',
            'tanggalCetak'
        )
    );

    $pdf->setPaper('a4', 'landscape');

    return $pdf->download('laporan-stockify.pdf');
}
}
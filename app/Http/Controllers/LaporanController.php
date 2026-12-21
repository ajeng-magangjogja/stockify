<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\AuditLog;
use Illuminate\Http\Request;

class LaporanController extends Controller
{
    /**
     * Menampilkan laporan stok, transaksi, produk, dan aktivitas pengguna.
     */
    public function index(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $tanggalMulai = $validated['tanggal_mulai'] ?? null;
        $tanggalAkhir = $validated['tanggal_akhir'] ?? null;

        $queryMasuk = Transaksi::where('jenis_transaksi', 'masuk')
            ->where('status', 'dikonfirmasi');

        $queryKeluar = Transaksi::where('jenis_transaksi', 'keluar')
            ->where('status', 'dikonfirmasi');

        $queryTransaksi = Transaksi::with(['produk', 'user']);

        $this->filterTanggal($queryMasuk, $tanggalMulai, $tanggalAkhir);
        $this->filterTanggal($queryKeluar, $tanggalMulai, $tanggalAkhir);
        $this->filterTanggal($queryTransaksi, $tanggalMulai, $tanggalAkhir);

        $totalMasuk = $queryMasuk->sum('jumlah');
        $totalKeluar = $queryKeluar->sum('jumlah');
        $totalProduk = Produk::count();

        $stokMenipis = Produk::whereColumn(
            'stok',
            '<=',
            'stok_minimum'
        )->get();

        $transaksis = $queryTransaksi->latest()->get();

        // Mengambil semua data produk beserta kategorinya
        $produks = Produk::with('kategori')
            ->latest()
            ->get();

        // Mengambil riwayat aktivitas pengguna
        $auditLogs = auth()->user()->role === 'admin'
        ? AuditLog::with('user')
        ->latest()
        ->paginate(10, ['*'], 'aktivitas_page')
        : null;

        return view('laporan.index', compact(
            'totalMasuk',
            'totalKeluar',
            'totalProduk',
            'transaksis',
            'stokMenipis',
            'produks',
            'tanggalMulai',
            'tanggalAkhir',
            'auditLogs'
        ));
    }

    /**
     * Export laporan transaksi ke CSV.
     */
    public function export(Request $request)
    {
        $validated = $request->validate([
            'tanggal_mulai' => 'nullable|date',
            'tanggal_akhir' => 'nullable|date|after_or_equal:tanggal_mulai',
        ]);

        $query = Transaksi::with(['produk', 'user']);

        $this->filterTanggal(
            $query,
            $validated['tanggal_mulai'] ?? null,
            $validated['tanggal_akhir'] ?? null
        );

        $transaksis = $query->latest()->get();

        return response()->streamDownload(function () use ($transaksis) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'No',
                'Kode Transaksi',
                'Nama Barang',
                'Jenis Transaksi',
                'Jumlah',
                'Tanggal',
                'Pengguna',
                'Status',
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
                    $transaksi->status,
                ], ';');
            }

            fclose($file);
        }, 'laporan-stockify.csv');
    }

    /**
     * Export data produk aktif ke CSV.
     */
    public function exportCsv()
    {
        $produks = Produk::with(['kategori', 'beratProduks'])
            ->where('aktif', true)
            ->orderBy('nama_produk')
            ->get();

        return response()->streamDownload(function () use ($produks) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'kode_produk',
                'nama_produk',
                'kategori_id',
                'stok',
                'stok_minimum',
                'satuan',
                'harga',
                'ukuran',
                'warna',
                'berat',
            ], ';');

            foreach ($produks as $produk) {
            $berat = $produk->beratProduks
                ->where('aktif', true)
                ->map(function ($item) {
                    return $item
                    ->nilai_berat . ' ' . $item->satuan;
                })
                ->implode(', ');

                fputcsv($file, [
                    $produk->kode_produk,
                    $produk->nama_produk,
                    $produk->kategori_id,
                    $produk->stok,
                    $produk->stok_minimum,
                    $produk->satuan,
                    $produk->harga,
                    $produk->ukuran,
                    $produk->warna,
                    $berat ?: '-',
                ], ';');
            }

            fclose($file);
        }, 'data-produk-stockify.csv');
    }

    /**
     * Filter tanggal transaksi.
     */
    private function filterTanggal($query, $tanggalMulai, $tanggalAkhir)
    {
        if ($tanggalMulai) {
            $query->whereDate('tanggal_transaksi', '>=', $tanggalMulai);
        }

        if ($tanggalAkhir) {
            $query->whereDate('tanggal_transaksi', '<=', $tanggalAkhir);
        }

        return $query;
    }
}

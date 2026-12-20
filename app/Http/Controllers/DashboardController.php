<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\StockOpname;
use App\Models\AuditLog;

class DashboardController extends Controller
{
    public function index()
    {
        $role = auth()->user()->role;

        // DATA UMUM
        $totalProduk = Produk::where('aktif', true)->count();

        // DATA ADMIN
        if ($role === 'admin') {

            $totalMasuk = Transaksi::where('jenis_transaksi', 'masuk')
                ->where('status', 'dikonfirmasi')
                ->sum('jumlah');

            $totalKeluar = Transaksi::where('jenis_transaksi', 'keluar')
                ->where('status', 'dikonfirmasi')
                ->sum('jumlah');

            $auditLogs = AuditLog::with('user')
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.admin', compact(
                'totalProduk',
                'totalMasuk',
                'totalKeluar',
                'auditLogs'
            ));
        }

        // DATA MANAGER
        if ($role === 'manager') {

            // PRODUK DENGAN STOK MENIPIS
            $stokMenipis = Produk::where('aktif', true)
                ->whereColumn('stok', '<=', 'stok_minimum')
                ->with('kategori')
                ->get();

            // TRANSAKSI MASUK HARI INI (DIKONFIRMASI)
            $transaksiMasukHariIni = Transaksi::whereDate(
                'tanggal_transaksi',
                today()
            )
                ->where('jenis_transaksi', 'masuk')
                ->where('status', 'dikonfirmasi')
                ->count();

            // TRANSAKSI KELUAR HARI INI (DIKONFIRMASI)
            $transaksiKeluarHariIni = Transaksi::whereDate(
                'tanggal_transaksi',
                today()
            )
                ->where('jenis_transaksi', 'keluar')
                ->where('status', 'dikonfirmasi')
                ->count();

            // JUMLAH BARANG MASUK HARI INI
            $jumlahMasukHariIni = Transaksi::whereDate(
                'tanggal_transaksi',
                today()
            )
                ->where('jenis_transaksi', 'masuk')
                ->where('status', 'dikonfirmasi')
                ->sum('jumlah');

            // JUMLAH BARANG KELUAR HARI INI
            $jumlahKeluarHariIni = Transaksi::whereDate(
                'tanggal_transaksi',
                today()
            )
                ->where('jenis_transaksi', 'keluar')
                ->where('status', 'dikonfirmasi')
                ->sum('jumlah');

            // STOCK OPNAME YANG MENUNGGU
            $opnameMenunggu = StockOpname::with(['produk', 'user'])
                ->where('status', 'menunggu')
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.manager', compact(
                'totalProduk',
                'stokMenipis',
                'transaksiMasukHariIni',
                'transaksiKeluarHariIni',
                'jumlahMasukHariIni',
                'jumlahKeluarHariIni',
                'opnameMenunggu'
            ));
        }

        // DATA STAFF
        if ($role === 'staff') {

            $tugasPemeriksaan = StockOpname::with(['produk', 'user'])
                ->where('status', 'menunggu')
                ->latest()
                ->take(5)
                ->get();

            $tugasPenyiapan = Transaksi::with(['produk', 'user'])
                ->where('jenis_transaksi', 'keluar')
                ->where('status', 'persiapan')
                ->latest()
                ->take(5)
                ->get();

            return view('dashboard.staff', compact(
                'tugasPemeriksaan',
                'tugasPenyiapan'
            ));
        }

        abort(403, 'Role pengguna tidak dikenali.');
    }
}
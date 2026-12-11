<?php

namespace App\Http\Controllers;

use App\Models\Transaksi;
use App\Models\Produk;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    public function index()
    {
        $transaksis = Transaksi::with(['produk', 'user'])
            ->latest()
            ->get();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $produks = Produk::all();

        return view('transaksi.create', compact('produks'));
    }

    
public function store(Request $request)
{
    $request->validate([
        'produk_id' => 'required|exists:produks,id',
        'jenis_transaksi' => 'required|in:masuk,keluar',
        'jumlah' => 'required|integer|min:1',
        'tanggal_transaksi' => 'required|date',
        'keterangan' => 'nullable|string',
    ]);

    $produk = Produk::findOrFail($request->produk_id);

    if ($request->jenis_transaksi == 'keluar' && $produk->stok < $request->jumlah) {
        return back()
            ->withInput()
            ->withErrors(['jumlah' => 'Stok barang tidak mencukupi.']);
    }

    // Barang masuk langsung menambah stok.
    if ($request->jenis_transaksi == 'masuk') {
        $produk->increment('stok', $request->jumlah);
        $status = 'dikonfirmasi';
    } else {
        // Barang keluar menunggu konfirmasi manajer.
        // Stok belum dikurangi.
        $status = 'persiapan';
    }

    Transaksi::create([
        'kode_transaksi' => 'TRX-' . date('YmdHis'),
        'produk_id' => $request->produk_id,
        'jenis_transaksi' => $request->jenis_transaksi,
        'jumlah' => $request->jumlah,
        'tanggal_transaksi' => $request->tanggal_transaksi,
        'keterangan' => $request->keterangan,
        'user_id' => Auth::id(),
        'status' => $status,
    ]);

    return redirect()->route('transaksi.index')
        ->with('success', 'Transaksi berhasil disimpan.');
}
public function konfirmasi($id)
{
    // Hanya Admin dan Manajer yang boleh mengonfirmasi.
    if (!in_array(Auth::user()->role, ['admin', 'manager'])) {
        abort(403, 'Kamu tidak memiliki izin untuk mengonfirmasi transaksi.');
    }

    $transaksi = Transaksi::findOrFail($id);

    if ($transaksi->status != 'persiapan') {
        return back()->with('error', 'Transaksi sudah diproses.');
    }

    $produk = Produk::findOrFail($transaksi->produk_id);

    if ($produk->stok < $transaksi->jumlah) {
        return back()->with('error', 'Stok tidak mencukupi untuk konfirmasi.');
    }

    $produk->decrement('stok', $transaksi->jumlah);

    $transaksi->update([
        'status' => 'dikonfirmasi'
    ]);

    return back()->with('success', 'Transaksi berhasil dikonfirmasi.');

}
}
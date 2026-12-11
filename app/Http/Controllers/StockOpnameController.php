<?php

namespace App\Http\Controllers;

use App\Models\StockOpname;
use App\Models\Produk;
use Illuminate\Http\Request;

class StockOpnameController extends Controller
{
    public function index()
    {
        $stockOpnames = StockOpname::with(['produk', 'user'])
            ->latest()
            ->get();

        return view('stock-opname.index', compact('stockOpnames'));
    }

    
public function create()
{
    if (!in_array(auth()->user()->role, ['manager', 'staff', 'server'])) {
        abort(403, 'Kamu tidak memiliki hak akses.');
    }

    $produks = Produk::orderBy('nama_produk')->get();

    return view('stock-opname.create', compact('produks'));
}

public function store(Request $request)
{
    if (!in_array(auth()->user()->role, ['manager', 'staff', 'server'])) {
        abort(403, 'Kamu tidak memiliki hak akses.');
    }

    $request->validate([
        'produk_id' => 'required|exists:produks,id',
        'stok_fisik' => 'required|integer|min:0',
        'tanggal_opname' => 'required|date',
        'keterangan' => 'nullable|string',
    ]);

    $produk = Produk::findOrFail($request->produk_id);

    $stokSistem = $produk->stok;
    $stokFisik = $request->stok_fisik;

    StockOpname::create([
        'kode_opname' => 'OP-' . now()->format('YmdHis'),
        'produk_id' => $produk->id,
        'stok_sistem' => $stokSistem,
        'stok_fisik' => $stokFisik,
        'selisih' => $stokFisik - $stokSistem,
        'tanggal_opname' => $request->tanggal_opname,
        'keterangan' => $request->keterangan,
        'user_id' => auth()->id(),
        'status' => 'menunggu',
    ]);

    return redirect()
        ->route('stock-opname.index')
        ->with('success', 'Data Stock Opname berhasil disimpan.');
}

        
public function edit($id)
{
    $stockOpname = StockOpname::with('produk', 'user')->findOrFail($id);

    // Hanya Manager yang boleh mengedit
    if (auth()->user()->role !== ['manager','server']) {
        abort(403, 'Kamu tidak memiliki hak akses.');
    }

    // Data yang sudah selesai tidak boleh diedit lagi
    if ($stockOpname->status !== 'menunggu') {
        return redirect()->route('stock-opname.index')
            ->with('error', 'Stock Opname sudah dikonfirmasi.');
    }

    return view('stock-opname.edit', compact('stockOpname'));
}

public function update(Request $request, $id)
{
    // Hanya Manager yang boleh mengonfirmasi
    if (auth()->user()->role !== ['manager', 'server']) {
        abort(403, 'Kamu tidak memiliki hak akses.');
    }

    $stockOpname = StockOpname::findOrFail($id);

    if ($stockOpname->status !== 'menunggu') {
        return redirect()->route('stock-opname.index')
            ->with('error', 'Stock Opname sudah dikonfirmasi.');
    }

    $request->validate([
        'stok_fisik' => 'required|integer|min:0',
        'tanggal_opname' => 'required|date',
        'keterangan' => 'nullable|string',
    ]);

    $selisih = $request->stok_fisik - $stockOpname->stok_sistem;

    $stockOpname->update([
        'stok_fisik' => $request->stok_fisik,
        'selisih' => $selisih,
        'tanggal_opname' => $request->tanggal_opname,
        'keterangan' => $request->keterangan,
        'status' => 'selesai',
    ]);

    $stockOpname->produk->update([
        'stok' => $request->stok_fisik,
    ]);

    return redirect()->route('stock-opname.index')
        ->with('success', 'Stock Opname berhasil dikonfirmasi!');
}

public function destroy($id)
{
    if (auth()->user()->role !== ['manager', 'server']) {
        abort(403, 'Kamu tidak memiliki hak akses.');
    }

    $stockOpname = StockOpname::findOrFail($id);

    if ($stockOpname->status !== 'menunggu') {
        return redirect()->route('stock-opname.index')
            ->with('error', 'Stock Opname yang sudah selesai tidak dapat dihapus.');
    }

    $stockOpname->delete();

    return redirect()->route('stock-opname.index')
        ->with('success', 'Data Stock Opname berhasil dihapus.');
}

}
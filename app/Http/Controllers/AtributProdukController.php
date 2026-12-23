<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\UkuranProduk;
use App\Models\WarnaProduk;
use App\Models\BeratProduk;

class AtributProdukController extends Controller
{
    /**
     * Halaman daftar produk untuk pengelolaan atribut.
     */
    public function index()
    {
        $produks = Produk::withCount([
            'ukuranProduks',
            'warnaProduks',
            'beratProduks',
        ])
            ->orderBy('nama_produk')
            ->paginate(10);

        $totalProduk = Produk::count();

        $produkMemilikiAtribut = Produk::where(function ($query) {
            $query->whereHas('ukuranProduks')
                ->orWhereHas('warnaProduks')
                ->orWhereHas('beratProduks');
        })->count();

        $totalAtribut =
            UkuranProduk::count()
            + WarnaProduk::count()
            + BeratProduk::count();

        return view('produk.atribut.index', compact(
            'produks',
            'totalProduk',
            'produkMemilikiAtribut',
            'totalAtribut'
        ));
    }

    /**
     * Halaman detail dan pengelolaan atribut satu produk.
     */
    public function show(Produk $produk)
    {
        $produk->load([
            'kategori',
            'ukuranProduks',
            'beratProduks',
        ]);

        $warnaProduks = WarnaProduk::where('produk_id', $produk->id)
            ->orderBy('nama_warna')
            ->paginate(10);

        return view('atribut-produk.show', compact(
            'produk',
            'warnaProduks'
        ));
    }

    /**
     * Export seluruh atribut produk ke CSV.
     */
    public function export()
    {
        $ukuran = UkuranProduk::with('produk')->get();
        $warna = WarnaProduk::with('produk')->get();
        $berat = BeratProduk::with('produk')->get();

        $semuaAtribut = collect();

        foreach ($ukuran as $item) {
            $semuaAtribut->push([
                $item->produk->kode_produk ?? '-',
                $item->produk->nama_produk ?? '-',
                'Ukuran',
                $item->nama_ukuran,
                trim(($item->nilai_ukuran ?? '') . ' ' . ($item->satuan ?? '')),
                $item->aktif ? 'Aktif' : 'Tidak Aktif',
            ]);
        }

        foreach ($warna as $item) {
            $semuaAtribut->push([
                $item->produk->kode_produk ?? '-',
                $item->produk->nama_produk ?? '-',
                'Warna',
                $item->nama_warna,
                $item->kode_warna ?? '-',
                $item->aktif ? 'Aktif' : 'Tidak Aktif',
            ]);
        }

        foreach ($berat as $item) {
            $semuaAtribut->push([
                $item->produk->kode_produk ?? '-',
                $item->produk->nama_produk ?? '-',
                'Berat',
                'Berat',
                trim(($item->nilai_berat ?? '') . ' ' . ($item->satuan ?? '')),
                $item->aktif ? 'Aktif' : 'Tidak Aktif',
            ]);
        }

        return response()->streamDownload(function () use ($semuaAtribut) {
            $file = fopen('php://output', 'w');

            // BOM agar CSV terbaca dengan benar di Excel
            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode Produk',
                'Nama Produk',
                'Jenis Atribut',
                'Nama Atribut',
                'Nilai',
                'Status',
            ], ';');

            foreach ($semuaAtribut as $atribut) {
                fputcsv($file, $atribut, ';');
            }

            fclose($file);
        }, 'atribut-produk-stockify.csv');
    }
}

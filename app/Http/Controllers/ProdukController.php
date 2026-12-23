<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\StockOpname;
use App\Models\UkuranProduk;
use App\Models\WarnaProduk;
use App\Models\BeratProduk;
use App\Services\ProdukService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Illuminate\Pagination\LengthAwarePaginator;

class ProdukController extends Controller
{
    protected $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    // Menampilkan Produk Utama atau Atribut Produk
    public function index()
    {
        $tab = request()->query('tab', 'utama');

        // TAB ATRIBUT PRODUK
        if ($tab === 'atribut') {

            $ukuran = UkuranProduk::with('produk')
                ->get()
                ->map(function ($item) {
                    return [
                        'produk' => $item->produk->nama_produk ?? '-',
                        'kode_produk' => $item->produk->kode_produk ?? '-',
                        'jenis' => 'Ukuran',
                        'nama_atribut' => $item->nama_ukuran,
                        'nilai' => $item->nilai_ukuran . ' ' . ($item->satuan ?? ''),
                        'aktif' => $item->aktif,
                    ];
                });

            $warna = WarnaProduk::with('produk')
                ->get()
                ->map(function ($item) {
                    return [
                        'produk' => $item->produk->nama_produk ?? '-',
                        'kode_produk' => $item->produk->kode_produk ?? '-',
                        'jenis' => 'Warna',
                        'nama_atribut' => $item->nama_warna,
                        'nilai' => $item->kode_warna ?? '-',
                        'aktif' => $item->aktif,
                    ];
                });

            $berat = BeratProduk::with('produk')
                ->get()
                ->map(function ($item) {
                    return [
                        'produk' => $item->produk->nama_produk ?? '-',
                        'kode_produk' => $item->produk->kode_produk ?? '-',
                        'jenis' => 'Berat',
                        'nama_atribut' => 'Berat',
                        'nilai' => $item->nilai_berat . ' ' . ($item->satuan ?? ''),
                        'aktif' => $item->aktif,
                    ];
                });

            $semuaAtribut = $ukuran
                ->merge($warna)
                ->merge($berat)
                ->sortBy([
                    ['produk', 'asc'],
                    ['jenis', 'asc'],
                ])
                ->values();

            $perPage = 10;
            $halaman = LengthAwarePaginator::resolveCurrentPage();

            $atributs = new LengthAwarePaginator(
                $semuaAtribut->forPage($halaman, $perPage),
                $semuaAtribut->count(),
                $perPage,
                $halaman,
                [
                    'path' => request()->url(),
                    'query' => request()->query(),
                ]
            );

            $totalProduk = Produk::count();
            $totalAtribut = $semuaAtribut->count();

            return view('produk.produk.index', compact(
                'tab',
                'atributs',
                'totalProduk',
                'totalAtribut'
            ));
        }

        // TAB PRODUK UTAMA
        $produks = $this->produkService->getAllActive();

        return view('produk.produk.index', compact('produks', 'tab'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $this->authorizeManagerOrStaff();

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.produk.create', compact('kategoris'));
    }

    // Menyimpan produk baru
    public function store(Request $request)
    {
        $this->authorizeManagerOrStaff();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        $this->produkService->create($data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil ditambahkan.');
    }

    // Menampilkan form edit produk
    public function edit(Produk $produk)
    {
        $this->authorizeManager();

        $produk->load([
            'kategori',
            'beratProduks',
        ]);

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.produk.edit', compact('produk', 'kategoris'));
    }

    // Memperbarui produk
    public function update(Request $request, Produk $produk)
    {
        $this->authorizeManager();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $fotoLama = $produk->foto;

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        $this->produkService->update($produk, $data);

        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil diperbarui.');
    }

    // Menghapus produk
    public function destroy(Produk $produk)
    {
        $this->authorizeManager();

        $adaTransaksi = Transaksi::where('produk_id', $produk->id)
            ->exists();

        $adaOpname = StockOpname::where('produk_id', $produk->id)
            ->exists();

        if ($adaTransaksi || $adaOpname) {
            return redirect()
                ->route('produk.index')
                ->with(
                    'error',
                    'Produk tidak dapat dihapus karena sudah memiliki riwayat transaksi atau Stock Opname.'
                );
        }

        $foto = $produk->foto;

        $this->produkService->delete($produk);

        if ($foto) {
            Storage::disk('public')->delete($foto);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk berhasil dihapus secara permanen.');
    }

    // Export data produk ke CSV
    public function exportCsv()
    {
        $this->authorizeManager();

        $produks = Produk::with([
            'kategori',
            'beratProduks',
        ])
            ->where('aktif', true)
            ->orderBy('nama_produk')
            ->get();

        return response()->streamDownload(function () use ($produks) {
            $file = fopen('php://output', 'w');

            fwrite($file, "\xEF\xBB\xBF");

            fputcsv($file, [
                'Kode_Produk',
                'Nama_Produk',
                'Kategori_id',
                'Stok',
                'Stok_minimum',
                'Satuan',
                'Harga',
                'Berat',
                'Satuan_Berat',
                'Foto',
            ]);

            foreach ($produks as $produk) {
                $beratAktif = $produk->beratProduks
                    ->firstWhere('aktif', true);

                $fotoUrl = $produk->foto
                    ? Storage::disk('public')->url($produk->foto)
                    : '';

                fputcsv($file, [
                    $produk->kode_produk,
                    $produk->nama_produk,
                    $produk->kategori_id,
                    $produk->stok,
                    $produk->stok_minimum,
                    $produk->satuan,
                    $produk->harga,
                    $beratAktif ? $beratAktif->nilai_berat : '',
                    $beratAktif ? $beratAktif->satuan : '',
                    $fotoUrl,
                ]);
            }

            fclose($file);
        }, 'data-produk-stockify.csv');
    }

    // Import data produk dari CSV
    public function importCsv(Request $request)
    {
        $this->authorizeManager();

        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048',
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');

        if (!$file) {
            return redirect()
                ->route('produk.index')
                ->with('error', 'File CSV gagal dibaca.');
        }

        try {
            $barisPertama = fgets($file);

            if ($barisPertama === false) {
                fclose($file);

                return redirect()
                    ->route('produk.index')
                    ->with('error', 'File CSV kosong.');
            }

            $jumlahKoma = substr_count($barisPertama, ',');
            $jumlahTitikKoma = substr_count($barisPertama, ';');

            $delimiter = $jumlahTitikKoma > $jumlahKoma ? ';' : ',';

            rewind($file);

            $header = fgetcsv($file, 0, $delimiter);

            if (!$header) {
                fclose($file);

                return redirect()
                    ->route('produk.index')
                    ->with('error', 'Header CSV tidak ditemukan.');
            }

            $header = array_map(function ($kolom) {
                return strtolower(trim(
                    str_replace("\xEF\xBB\xBF", '', $kolom)
                ));
            }, $header);

            $kolomWajib = [
                'kode_produk',
                'nama_produk',
                'kategori_id',
                'stok',
                'stok_minimum',
                'satuan',
                'harga',
            ];

            foreach ($kolomWajib as $kolom) {
                if (!in_array($kolom, $header)) {
                    fclose($file);

                    return redirect()
                        ->route('produk.index')
                        ->with(
                            'error',
                            "Kolom {$kolom} tidak ditemukan dalam CSV."
                        );
                }
            }

            $jumlahBerhasil = 0;
            $jumlahDilewati = 0;

            while (($row = fgetcsv($file, 0, $delimiter)) !== false) {
                if (count($row) !== count($header)) {
                    $jumlahDilewati++;
                    continue;
                }

                $data = array_combine($header, $row);

                if (
                    empty($data['kode_produk']) ||
                    empty($data['nama_produk']) ||
                    empty($data['kategori_id'])
                ) {
                    $jumlahDilewati++;
                    continue;
                }

                DB::transaction(function () use (
                    $data,
                    &$jumlahBerhasil
                ) {
                    $nilaiBerat = trim($data['berat'] ?? '');
                    $satuanBerat = strtolower(
                        trim($data['satuan_berat'] ?? '')
                    );

                    $produkData = [
                        'kode_produk' => trim($data['kode_produk']),
                        'nama_produk' => trim($data['nama_produk']),
                        'kategori_id' => trim($data['kategori_id']),
                        'stok' => max(0, (int) ($data['stok'] ?? 0)),
                        'stok_minimum' => max(
                            0,
                            (int) ($data['stok_minimum'] ?? 0)
                        ),
                        'satuan' => trim($data['satuan'] ?? 'pcs'),
                        'harga' => max(0, (float) ($data['harga'] ?? 0)),
                    ];

                    if ($nilaiBerat !== '' && $satuanBerat !== '') {
                        $produkData['berat'] = $nilaiBerat;
                        $produkData['satuan_berat'] = $satuanBerat;
                    }

                    $this->produkService->create($produkData);

                    $jumlahBerhasil++;
                });
            }

            fclose($file);

            $pesan = $jumlahBerhasil . ' produk berhasil diimpor.';

            if ($jumlahDilewati > 0) {
                $pesan .= ' ' . $jumlahDilewati . ' baris dilewati.';
            }

            return redirect()
                ->route('produk.index')
                ->with('success', $pesan);

        } catch (\Throwable $e) {
            if (is_resource($file)) {
                fclose($file);
            }

            return redirect()
                ->route('produk.index')
                ->with('error', 'Import gagal: ' . $e->getMessage());
        }
    }

    // Hanya Manager
    private function authorizeManager()
    {
        abort_unless(
            auth()->check() &&
            auth()->user()->role === 'manager',
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }

    // Manager dan Staff
    private function authorizeManagerOrStaff()
    {
        abort_unless(
            auth()->check() &&
            in_array(auth()->user()->role, ['manager', 'staff']),
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }
}

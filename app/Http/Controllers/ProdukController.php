<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Models\Transaksi;
use App\Models\StockOpname;
use App\Services\ProdukService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;

class ProdukController extends Controller
{
    protected $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    // Menampilkan daftar produk
    public function index()
    {
        $produks = $this->produkService->getAllActive();

        return view('produk.index', compact('produks'));
    }

    // Menampilkan form tambah produk
    public function create()
    {
        $this->authorizeManager();

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.create', compact('kategoris'));
    }

    // Menyimpan produk baru beserta seluruh kombinasi ukuran dan warna
    public function store(Request $request)
    {
        $this->authorizeManager();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
            'ukuran' => 'nullable|array',
            'ukuran.*' => 'nullable|string|max:100',
            'warna' => 'nullable|array',
            'warna.*' => 'nullable|string|max:100',
        ]);

        $data = $request->except([
            'foto',
            'ukuran',
            'warna',
        ]);

        // Pecah ukuran berdasarkan koma
        $ukurans = collect($request->input('ukuran', []))
            ->flatMap(function ($item) {
                return explode(',', (string) $item);
            })
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        // Pecah warna berdasarkan koma
        $warnas = collect($request->input('warna', []))
            ->flatMap(function ($item) {
                return explode(',', (string) $item);
            })
            ->map(fn ($item) => trim($item))
            ->filter()
            ->unique()
            ->values();

        // Jika ukuran tidak diisi
        if ($ukurans->isEmpty()) {
            $ukurans = collect(['Reguler']);
        }

        // Jika warna tidak diisi
        if ($warnas->isEmpty()) {
            $warnas = collect([null]);
        }

        // Membuat seluruh kombinasi ukuran dan warna
        $variants = [];
        $nomor = 1;

        foreach ($warnas as $warna) {
            foreach ($ukurans as $ukuran) {
                $variants[] = [
                    'kode_varian' => $request->kode_produk . '-V' . $nomor,
                    'ukuran' => $ukuran,
                    'warna' => $warna,
                    'stok' => 0,
                    'harga' => $request->harga,
                ];

                $nomor++;
            }
        }

        $data['variants'] = $variants;

        // Simpan foto produk
        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        // Simpan produk, atribut, dan varian melalui service
        $this->produkService->create($data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk dan seluruh variannya berhasil ditambahkan.');
    }

    // Menampilkan form edit produk
    public function edit(Produk $produk)
    {
        $this->authorizeManager();

        $produk->load([
            'kategori',
            'variants',
            'beratProduks',
        ]);

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.edit', compact('produk', 'kategoris'));
    }

    // Memperbarui produk beserta variannya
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

        // Hapus foto lama setelah produk berhasil diperbarui
        if ($request->hasFile('foto') && $fotoLama) {
            Storage::disk('public')->delete($fotoLama);
        }

        return redirect()
            ->route('produk.index')
            ->with('success', 'Produk dan variannya berhasil diperbarui.');
    }

    // Menghapus produk secara permanen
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
        $produks = Produk::with([
            'kategori',
            'beratProduks',
            'variants',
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
                'Ukuran',
                'Warna',
                'Berat',
                'Satuan_Berat',
            ]);

            foreach ($produks as $produk) {
                $beratAktif = $produk->beratProduks
                    ->firstWhere('aktif', true);

                fputcsv($file, [
                    $produk->kode_produk,
                    $produk->nama_produk,
                    $produk->kategori_id,
                    $produk->variants->sum('stok'),
                    $produk->stok_minimum,
                    $produk->satuan,
                    $produk->harga,
                    $produk->ukuran,
                    $produk->warna,
                    $beratAktif ? $beratAktif->nilai_berat : '',
                    $beratAktif ? $beratAktif->satuan : '',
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
                        ->with('error', "Kolom {$kolom} tidak ditemukan dalam CSV.");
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
                    $kodeProduk = trim($data['kode_produk']);

                    $stok = max(0, (int) ($data['stok'] ?? 0));
                    $harga = max(0, (float) ($data['harga'] ?? 0));

                    $produk = $this->produkService->create([
                        'kode_produk' => $kodeProduk,
                        'nama_produk' => trim($data['nama_produk']),
                        'kategori_id' => trim($data['kategori_id']),
                        'stok_minimum' => max(
                            0,
                            (int) ($data['stok_minimum'] ?? 0)
                        ),
                        'satuan' => trim($data['satuan'] ?? 'pcs'),
                        'harga' => $harga,
                        'ukuran' => $data['ukuran'] ?? null,
                        'warna' => $data['warna'] ?? null,

                        'variants' => [
                            [
                                'kode_varian' => $kodeProduk . '-V1',
                                'ukuran' => $data['ukuran'] ?? 'Reguler',
                                'warna' => $data['warna'] ?? null,
                                'stok' => $stok,
                                'harga' => $harga,
                            ],
                        ],
                    ]);

                    $nilaiBerat = trim($data['berat'] ?? '');

                    $satuanBerat = strtolower(
                        trim($data['satuan_berat'] ?? '')
                    );

                    if ($nilaiBerat !== '' && $satuanBerat !== '') {
                        $produk->beratProduks()->create([
                            'nilai_berat' => $nilaiBerat,
                            'satuan' => $satuanBerat,
                            'aktif' => true,
                        ]);
                    }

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

    // Memastikan hanya Manager yang dapat mengelola produk
    private function authorizeManager()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'manager',
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }
}

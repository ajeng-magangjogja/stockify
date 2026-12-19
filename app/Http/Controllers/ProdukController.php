<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use App\Services\ProdukService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProdukController extends Controller
{
    protected $produkService;

    public function __construct(ProdukService $produkService)
    {
        $this->produkService = $produkService;
    }

    // Menampilkan daftar barang
    public function index()
    {
        $produks = $this->produkService->getAllActive();

        return view('produk.index', compact('produks'));
    }

    // Menampilkan form tambah barang
    public function create()
    {
        $this->authorizeManager();

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.create', compact('kategoris'));
    }

    // Menyimpan barang baru
    public function store(Request $request)
    {
        $this->authorizeManager();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->except('foto');

        if ($request->hasFile('foto')) {
            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');
        }

        $this->produkService->create($data);

        return redirect()->route('produk.index')
            ->with('success', 'Barang berhasil ditambahkan.');
    }

    // Menampilkan form edit barang
    public function edit(Produk $produk)
    {
        $this->authorizeManager();

        abort_unless($produk->aktif, 404);

        $kategoris = $this->produkService->getAllCategories();

        return view('produk.edit', compact('produk', 'kategoris'));
    }

    // Memperbarui data barang
    public function update(Request $request, Produk $produk)
    {
        $this->authorizeManager();

        $request->validate([
            'foto' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('foto')) {
            if ($produk->foto) {
                Storage::disk('public')->delete($produk->foto);
            }

            $data['foto'] = $request->file('foto')
                ->store('produk', 'public');
        } else {
            $data['foto'] = $produk->foto;
        }

        $this->produkService->update($produk, $data);

        return redirect()
            ->route('produk.index')
            ->with('success', 'Barang berhasil diperbarui.');
    }

    // Menonaktifkan barang tanpa menghapus riwayat
    public function destroy(Produk $produk)
    {
        $this->authorizeManager();

        abort_unless($produk->aktif, 404);

        $this->produkService->deactivate($produk);

        return redirect()
            ->route('produk.index')
            ->with(
                'success',
                'Barang berhasil dinonaktifkan. Riwayat transaksi dan stock opname tetap tersimpan.'
            );
    }

    // Download data produk aktif dalam format CSV
    public function exportCsv()
    {
        $produks = Produk::with('kategori')
            ->where('aktif', true)
            ->orderBy('nama_produk')
            ->get();

        return response()->streamDownload(function () use ($produks) {
            $file = fopen('php://output', 'w');

            // BOM agar terbaca dengan baik di Excel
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
                    $produk->berat,
                ], ';');
            }

            fclose($file);
        }, 'data-produk-stockify.csv');
    }

    // Import data produk dari CSV
    public function importCsv(Request $request)
    {
        $this->authorizeManager();

        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:5120',
        ], [
            'file.required' => 'Silakan pilih file CSV terlebih dahulu.',
            'file.mimes' => 'File harus berformat CSV.',
            'file.max' => 'Ukuran file maksimal 5 MB.',
        ]);

        $file = fopen($request->file('file')->getRealPath(), 'r');

        if (!$file) {
            return back()->withErrors([
                'file' => 'File CSV tidak dapat dibaca.',
            ]);
        }

        // Mendeteksi pemisah kolom
        $firstLine = fgets($file);

        $delimiter = substr_count($firstLine, ';') >= substr_count($firstLine, ',')
            ? ';'
            : ',';

        rewind($file);

        $headers = fgetcsv($file, 0, $delimiter, '"', '\\');

        if (!$headers) {
            fclose($file);

            return back()->withErrors([
                'file' => 'File CSV kosong atau tidak memiliki judul kolom.',
            ]);
        }

        // Menghapus BOM
        $headers[0] = preg_replace('/^\xEF\xBB\xBF/', '', $headers[0]);

        $headers = array_map(function ($header) {
            return strtolower(trim($header));
        }, $headers);

        $requiredHeaders = [
            'kode_produk',
            'nama_produk',
            'kategori_id',
            'stok',
            'stok_minimum',
            'satuan',
            'harga',
        ];

        $missingHeaders = array_diff($requiredHeaders, $headers);

        if (!empty($missingHeaders)) {
            fclose($file);

            return back()->withErrors([
                'file' => 'Kolom CSV tidak lengkap. Kolom wajib: '
                    . implode(', ', $requiredHeaders),
            ]);
        }

        $berhasil = 0;
        $gagal = [];
        $nomorBaris = 1;

        while (($row = fgetcsv($file, 0, $delimiter, '"', '\\')) !== false) {
            $nomorBaris++;

            if (count(array_filter($row, function ($value) {
                return trim((string) $value) !== '';
            })) === 0) {
                continue;
            }

            $data = [];

            foreach ($headers as $index => $header) {
                $data[$header] = isset($row[$index])
                    ? trim($row[$index])
                    : null;
            }

            $data['foto'] = null;

            foreach (['ukuran', 'warna', 'berat'] as $field) {
                if (empty($data[$field])) {
                    $data[$field] = null;
                }
            }

            try {
                $this->produkService->create($data);

                $berhasil++;
            } catch (ValidationException $exception) {
                $pesan = implode(
                    ', ',
                    collect($exception->errors())->flatten()->all()
                );

                $gagal[] = "Baris {$nomorBaris}: {$pesan}";
            }
        }

        fclose($file);

        return redirect()
            ->route('produk.index')
            ->with('success', "Import selesai. {$berhasil} produk berhasil ditambahkan.")
            ->with('import_errors', $gagal);
    }

    // Memastikan hanya Manager yang dapat mengelola barang
    private function authorizeManager()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'manager',
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }
}

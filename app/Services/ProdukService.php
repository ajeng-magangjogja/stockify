<?php

namespace App\Services;

use App\Models\Produk;
use App\Models\UkuranProduk;
use App\Models\WarnaProduk;
use App\Repositories\ProdukRepository;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class ProdukService
{
    protected $produkRepository;

    public function __construct(ProdukRepository $produkRepository)
    {
        $this->produkRepository = $produkRepository;
    }

    public function getAllActive()
    {
        return $this->produkRepository->getAllActive();
    }

    public function getAllCategories()
    {
        return $this->produkRepository->getAllCategories();
    }

    /**
     * Sinkronisasi atribut ukuran dan warna dari varian.
     * Atribut lama yang tidak digunakan dinonaktifkan,
     * bukan dihapus.
     */
    private function syncAtribut(Produk $produk, array $variants): void
    {
        $daftarUkuran = collect($variants)
            ->pluck('ukuran')
            ->filter(fn ($value) => $value !== null && trim($value) !== '')
            ->map(fn ($value) => trim($value))
            ->unique()
            ->values();

        foreach ($daftarUkuran as $ukuran) {
            UkuranProduk::updateOrCreate(
                [
                    'produk_id' => $produk->id,
                    'nilai_ukuran' => $ukuran,
                ],
                [
                    'nama_ukuran' => $ukuran,
                    'satuan' => null,
                    'aktif' => true,
                ]
            );
        }

        $produk->ukuranProduks()
            ->where('aktif', true)
            ->whereNotIn('nilai_ukuran', $daftarUkuran->all())
            ->update(['aktif' => false]);

        $daftarWarna = collect($variants)
            ->pluck('warna')
            ->filter(fn ($value) => $value !== null && trim($value) !== '')
            ->map(fn ($value) => trim($value))
            ->unique()
            ->values();

        foreach ($daftarWarna as $warna) {
            WarnaProduk::updateOrCreate(
                [
                    'produk_id' => $produk->id,
                    'nama_warna' => $warna,
                ],
                [
                    'kode_warna' => null,
                    'aktif' => true,
                ]
            );
        }

        $produk->warnaProduks()
            ->where('aktif', true)
            ->whereNotIn('nama_warna', $daftarWarna->all())
            ->update(['aktif' => false]);
    }

    public function create(array $data)
    {
        $validated = Validator::make($data, [
            'nama_produk' => 'required|string|max:255',
            'foto' => 'nullable|string|max:255',
            'kode_produk' => 'required|string|max:255|unique:produks,kode_produk',
            'kategori_id' => 'required|exists:kategoris,id',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',
            'stok_minimum' => 'required|integer|min:0',

            'berat' => 'nullable|numeric|min:0',
            'satuan_berat' => 'required_with:berat|nullable|in:gram,kg,mg',

            'variants' => 'required|array|min:1',
            'variants.*.kode_varian' => 'required|string|max:255|distinct|unique:produk_variants,kode_varian',
            'variants.*.warna' => 'nullable|string|max:100',
            'variants.*.ukuran' => 'nullable|string|max:100',
            'variants.*.stok' => 'required|integer|min:0',
            'variants.*.harga' => 'required|numeric|min:0',
        ])->validate();

        return DB::transaction(function () use ($validated) {

            $nilaiBerat = $validated['berat'] ?? null;
            $satuanBerat = $validated['satuan_berat'] ?? null;
            $variants = $validated['variants'];

            $totalStok = collect($variants)->sum('stok');

            unset(
                $validated['berat'],
                $validated['satuan_berat'],
                $validated['variants']
            );

            $validated['stok'] = $totalStok;
            $validated['aktif'] = true;

            $produk = $this->produkRepository->create($validated);

            foreach ($variants as $variantData) {
                $produk->variants()->create($variantData);
            }

            $this->syncAtribut($produk, $variants);

            app(ProdukVariantGenerator::class)->generate($produk);

            if ($nilaiBerat !== null && $nilaiBerat !== '') {
                $produk->beratProduks()->create([
                    'nilai_berat' => $nilaiBerat,
                    'satuan' => $satuanBerat,
                    'aktif' => true,
                ]);
            }

            return $produk->load([
                'variants',
                'beratProduks',
                'ukuranProduks',
                'warnaProduks',
            ]);
        });
    }

    public function update(Produk $produk, array $data)
    {
        $variantsInput = $data['variants'] ?? [];

        $rules = [
            'nama_produk' => 'required|string|max:255',
            'foto' => 'nullable|string|max:255',

            'kode_produk' => [
                'required',
                'string',
                'max:255',
                Rule::unique('produks', 'kode_produk')->ignore($produk->id),
            ],

            'kategori_id' => 'required|exists:kategoris,id',
            'stok_minimum' => 'required|integer|min:0',
            'satuan' => 'required|string|max:50',
            'harga' => 'required|numeric|min:0',

            'berat' => 'nullable|numeric|min:0',
            'satuan_berat' => 'required_with:berat|nullable|in:gram,kg,mg',

            'variants' => 'required|array|min:1',
            'variants.*.id' => 'nullable|integer|distinct',
            'variants.*.kode_varian' => 'required|string|max:255|distinct',
            'variants.*.warna' => 'nullable|string|max:100',
            'variants.*.ukuran' => 'nullable|string|max:100',
            'variants.*.stok' => 'required|integer|min:0',
            'variants.*.harga' => 'required|numeric|min:0',
        ];

        foreach ($variantsInput as $index => $variant) {

            $variantId = $variant['id'] ?? null;

            if ($variantId) {
                $rules["variants.$index.id"] = [
                    'required',
                    'integer',
                    'distinct',
                    Rule::exists('produk_variants', 'id')
                        ->where('produk_id', $produk->id),
                ];
            }

            $kodeRule = Rule::unique('produk_variants', 'kode_varian');

            if ($variantId) {
                $kodeRule->ignore($variantId);
            }

            $rules["variants.$index.kode_varian"] = [
                'required',
                'string',
                'max:255',
                'distinct',
                $kodeRule,
            ];
        }

        $validated = Validator::make($data, $rules)->validate();

        return DB::transaction(function () use ($produk, $validated) {

            $nilaiBerat = $validated['berat'] ?? null;
            $satuanBerat = $validated['satuan_berat'] ?? null;
            $variants = $validated['variants'];

            $totalStok = collect($variants)->sum('stok');

            unset(
                $validated['berat'],
                $validated['satuan_berat'],
                $validated['variants']
            );

            $validated['stok'] = $totalStok;

            $this->produkRepository->update($produk, $validated);

            $variantIds = [];

            foreach ($variants as $variantData) {

                $variantId = $variantData['id'] ?? null;

                unset($variantData['id']);

                if ($variantId) {
                    $variant = $produk->variants()
                        ->where('id', $variantId)
                        ->firstOrFail();

                    $variant->update($variantData);
                } else {
                    $variant = $produk->variants()
                        ->create($variantData);
                }

                $variantIds[] = $variant->id;
            }

            $produk->variants()
                ->whereNotIn('id', $variantIds)
                ->delete();

            // Sinkronkan atribut ukuran dan warna
            $this->syncAtribut($produk, $variants);

            // Perbarui berat
            $beratAktif = $produk->beratProduks()
                ->where('aktif', true)
                ->first();

            if ($nilaiBerat !== null && $nilaiBerat !== '') {

                if ($beratAktif) {
                    $beratAktif->update([
                        'nilai_berat' => $nilaiBerat,
                        'satuan' => $satuanBerat,
                        'aktif' => true,
                    ]);
                } else {
                    $produk->beratProduks()->create([
                        'nilai_berat' => $nilaiBerat,
                        'satuan' => $satuanBerat,
                        'aktif' => true,
                    ]);
                }

            } else {
                $produk->beratProduks()
                    ->where('aktif', true)
                    ->update(['aktif' => false]);
            }

            // Lengkapi kombinasi varian tanpa menimpa stok lama
            app(ProdukVariantGenerator::class)->generate($produk);

            return $produk->fresh([
                'variants',
                'beratProduks',
                'ukuranProduks',
                'warnaProduks',
            ]);
        });
    }

    public function delete(Produk $produk)
    {
        return $this->produkRepository->delete($produk);
    }

    public function deactivate(Produk $produk)
    {
        return $this->produkRepository->deactivate($produk);
    }
}

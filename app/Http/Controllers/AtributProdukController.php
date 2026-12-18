<?php

namespace App\Http\Controllers;

use App\Models\AtributProduk;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class AtributProdukController extends Controller
{
    // Menampilkan seluruh atribut
    public function index()
    {
        $atributs = AtributProduk::orderBy('jenis')
            ->orderBy('nama_atribut')
            ->paginate(10);

        return view('atribut-produk.index', compact('atributs'));
    }

    // Form tambah atribut
    public function create()
    {
        return view('atribut-produk.create');
    }

    // Menyimpan atribut baru
    public function store(Request $request)
    {
        $validated = $request->validate([
            'jenis' => [
                'required',
                Rule::in(['ukuran', 'warna', 'berat']),
            ],
            'nama_atribut' => [
                'required',
                'string',
                'max:100',
                Rule::unique('atribut_produks', 'nama_atribut')
                    ->where('jenis', $request->jenis),
            ],
            'nilai_berat' => [
                Rule::requiredIf($request->jenis === 'berat'),
                'nullable',
                'numeric',
                'gt:0',
            ],
            'satuan' => [
                Rule::requiredIf($request->jenis === 'berat'),
                'nullable',
                'string',
                'max:20',
            ],
        ]);

        if ($validated['jenis'] !== 'berat') {
            $validated['nilai_berat'] = null;
            $validated['satuan'] = null;
        }

        $validated['aktif'] = true;

        AtributProduk::create($validated);

        return redirect()
            ->route('atribut-produk.index')
            ->with('success', 'Atribut produk berhasil ditambahkan.');
    }

    // Form edit atribut
    public function edit(string $id)
    {
        $atribut = AtributProduk::findOrFail($id);

        return view('atribut-produk.edit', compact('atribut'));
    }

    // Memperbarui atribut
    public function update(Request $request, string $id)
    {
        $atribut = AtributProduk::findOrFail($id);

        $validated = $request->validate([
            'jenis' => [
                'required',
                Rule::in(['ukuran', 'warna', 'berat']),
            ],
            'nama_atribut' => [
                'required',
                'string',
                'max:100',
                Rule::unique('atribut_produks', 'nama_atribut')
                    ->where('jenis', $request->jenis)
                    ->ignore($atribut->id),
            ],
            'nilai_berat' => [
                Rule::requiredIf($request->jenis === 'berat'),
                'nullable',
                'numeric',
                'gt:0',
            ],
            'satuan' => [
                Rule::requiredIf($request->jenis === 'berat'),
                'nullable',
                'string',
                'max:20',
            ],
            'aktif' => [
                'required',
                'boolean',
            ],
        ]);

        if ($validated['jenis'] !== 'berat') {
            $validated['nilai_berat'] = null;
            $validated['satuan'] = null;
        }

        $atribut->update($validated);

        return redirect()
            ->route('atribut-produk.index')
            ->with('success', 'Atribut produk berhasil diperbarui.');
    }

    // Menonaktifkan atribut
    public function destroy(string $id)
    {
        $atribut = AtributProduk::findOrFail($id);

        $atribut->update([
            'aktif' => false,
        ]);

        return redirect()
            ->route('atribut-produk.index')
            ->with('success', 'Atribut berhasil dinonaktifkan.');
    }
}

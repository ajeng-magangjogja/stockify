<?php

namespace App\Http\Controllers;

use App\Services\KategoriService;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    protected $kategoriService;

    public function __construct(KategoriService $kategoriService)
    {
        $this->kategoriService = $kategoriService;
    }

    public function index()
    {
        $kategoris = $this->kategoriService->getAll();
        return view('kategori.index', compact('kategoris'));
    }

    public function create()
    {
        $this->authorizeAdmin();
        return view('kategori.create');
    }

    public function store(Request $request)
    {
        $this->authorizeAdmin();
        $this->kategoriService->create($request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $this->authorizeAdmin();
        $kategori = $this->kategoriService->findById($id);

        return view('kategori.edit', compact('kategori'));
    }

    public function update(Request $request, $id)
    {
        $this->authorizeAdmin();
        $this->kategoriService->update($id, $request->all());

        return redirect()->route('kategori.index')
            ->with('success', 'Kategori berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $this->authorizeAdmin();
        $result = $this->kategoriService->delete($id);

        return redirect()->route('kategori.index')
            ->with($result['success'] ? 'success' : 'error', $result['message']);
    }

    private function authorizeAdmin()
    {
        abort_unless(
            auth()->check() && auth()->user()->role === 'admin',
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }
}

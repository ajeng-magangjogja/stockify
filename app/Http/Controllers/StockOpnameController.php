<?php

namespace App\Http\Controllers;

use App\Services\StockOpnameService;
use Illuminate\Http\Request;

class StockOpnameController extends Controller
{
    protected $stockOpnameService;

    public function __construct(StockOpnameService $stockOpnameService)
    {
        $this->stockOpnameService = $stockOpnameService;
    }

    // Menampilkan daftar Stock Opname
    public function index()
    {
        $stockOpnames = $this->stockOpnameService->getAll();

        return view('stock-opname.index', compact('stockOpnames'));
    }

    // Menampilkan form tambah
    public function create()
    {
        $this->authorizeRoles(['manager', 'staff']);

        $produks = $this->stockOpnameService->getActiveProducts();

        return view('stock-opname.create', compact('produks'));
    }

    // Menyimpan Stock Opname
    public function store(Request $request)
    {
        $this->authorizeRoles(['manager', 'staff']);

        $this->stockOpnameService->store(
            $request->all(),
            auth()->id()
        );

        return redirect()->route('stock-opname.index')
            ->with('success', 'Data Stock Opname berhasil disimpan.');
    }

    // Menampilkan form edit
    public function edit($id)
    {
        $this->authorizeRoles(['manager']);

        $stockOpname = $this->stockOpnameService->findById($id);

        if ($stockOpname->status !== 'menunggu') {
            return redirect()->route('stock-opname.index')
                ->with('error', 'Stock Opname sudah dikonfirmasi.');
        }

        return view('stock-opname.edit', compact('stockOpname'));
    }

    // Memperbarui dan mengonfirmasi Stock Opname
    public function update(Request $request, $id)
    {
        $this->authorizeRoles(['manager']);

        $result = $this->stockOpnameService->confirm(
            $id,
            $request->all()
        );

        return redirect()->route('stock-opname.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }

    // Menghapus Stock Opname
    public function destroy($id)
    {
        $this->authorizeRoles(['manager']);

        $result = $this->stockOpnameService->delete($id);

        return redirect()->route('stock-opname.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }

    // Memeriksa hak akses
    private function authorizeRoles(array $roles)
    {
        abort_unless(
            auth()->check() && in_array(auth()->user()->role, $roles),
            403,
            'Anda tidak memiliki akses untuk melakukan tindakan ini.'
        );
    }
}

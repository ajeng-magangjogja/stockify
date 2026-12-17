<?php

namespace App\Http\Controllers;

use App\Services\TransaksiService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TransaksiController extends Controller
{
    protected $transaksiService;

    public function __construct(TransaksiService $transaksiService)
    {
        $this->transaksiService = $transaksiService;
    }

    public function index()
    {
        $transaksis = $this->transaksiService->getAll();

        return view('transaksi.index', compact('transaksis'));
    }

    public function create()
    {
        $produks = $this->transaksiService->getActiveProducts();

        return view('transaksi.create', compact('produks'));
    }

    public function store(Request $request)
    {
        $result = $this->transaksiService->store(
            $request->all(),
            Auth::id()
        );

        if (!$result['success']) {
            return back()->withInput()->with('error', $result['message']);
        }

        return redirect()->route('transaksi.index')
            ->with('success', $result['message']);
    }

    public function konfirmasi($id)
    {
        if (Auth::user()->role !== 'manager') {
            abort(403, 'Anda tidak memiliki akses untuk mengonfirmasi transaksi.');
        }

        $result = $this->transaksiService->confirm($id);

        return back()->with(
            $result['success'] ? 'success' : 'error',
            $result['message']
        );
    }
}

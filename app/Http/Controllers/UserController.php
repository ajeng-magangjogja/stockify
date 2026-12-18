<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Services\UserService;
use Illuminate\Http\Request;

class UserController extends Controller
{
    protected $userService;

    public function __construct(UserService $userService)
    {
        $this->userService = $userService;

        // Khusus Admin
        $this->middleware(function ($request, $next) {
            if (!auth()->check() || auth()->user()->role !== 'admin') {
                abort(403, 'Anda tidak memiliki akses.');
            }

            return $next($request);
        });
    }

    // Menampilkan halaman User / Manajemen Pengguna
   public function index()
    {
    $users = $this->userService->getAll();

    return view('users.index', compact('users'));
    }

    // Form tambah pengguna
    public function create()
    {
        return view('users.create');
    }

    // Menyimpan pengguna baru
    public function store(Request $request)
    {
        $this->userService->create($request->all());

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil ditambahkan.');
    }

    // Form edit pengguna
    public function edit(User $user)
    {
        return view('users.edit', compact('user'));
    }

    // Memperbarui pengguna
    public function update(Request $request, User $user)
    {
        $this->userService->update($user, $request->all());

        return redirect()->route('users.index')
            ->with('success', 'Pengguna berhasil diperbarui.');
    }

    // Menghapus pengguna
    public function destroy(User $user)
    {
        $result = $this->userService->delete(
            $user,
            auth()->id()
        );

        return redirect()->route('users.index')
            ->with(
                $result['success'] ? 'success' : 'error',
                $result['message']
            );
    }
}

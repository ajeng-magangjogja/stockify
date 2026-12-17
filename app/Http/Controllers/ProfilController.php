<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class ProfilController extends Controller
{
    /**
     * Membatasi akses profil hanya untuk Admin.
     */
    public function __construct()
    {
        $this->middleware(function ($request, $next) {
            abort_unless(
                Auth::check() && Auth::user()->role === 'admin',
                403,
                'Anda tidak memiliki akses untuk membuka halaman ini.'
            );

            return $next($request);
        });
    }

    /**
     * Menampilkan halaman profil pengguna.
     */
    public function index()
    {
        $user = Auth::user();

        return view('profil.index', compact('user'));
    }

    /**
     * Memperbarui data profil pengguna.
     */
    public function update(Request $request)
    {
        $user = Auth::user();

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'password' => 'nullable|string|min:8|confirmed',
        ]);

        $user->name = $validated['name'];
        $user->email = $validated['email'];

        if (!empty($validated['password'])) {
            $user->password = Hash::make($validated['password']);
        }

        $user->save();

        return redirect()->route('profil.index')
            ->with('success', 'Profil berhasil diperbarui.');
    }
}

<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountSwitchController extends Controller
{
    public function switch(User $user, Request $request)
    {
        // Pastikan pengguna sudah login
        if (!Auth::check()) {
            abort(403, 'Silakan login terlebih dahulu.');
        }

        // Berpindah ke akun yang dipilih
        Auth::login($user);

        // Perbarui session
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil berganti akun.');
    }
}

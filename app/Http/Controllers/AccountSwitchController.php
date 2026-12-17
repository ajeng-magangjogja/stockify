<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AccountSwitchController extends Controller
{
    // Berpindah akun pengguna
    public function switch(User $user, Request $request)
    {
        // Pastikan pengguna sudah login
        abort_unless(
            Auth::check(),
            403,
            'Silakan login terlebih dahulu.'
        );

        // Pastikan role akun tujuan valid
        abort_unless(
            in_array($user->role, ['admin', 'manager', 'staff']),
            403,
            'Akun yang dipilih tidak valid.'
        );

        // Berpindah akun
        Auth::login($user);

        // Perbarui session
        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Berhasil berganti akun.');
    }
}

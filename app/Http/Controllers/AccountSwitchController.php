<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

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

        // Simpan halaman sebelumnya
        $previousUrl = url()->previous();

        // Berpindah akun
        Auth::login($user);

        // Perbarui session
        $request->session()->regenerate();

        // Ambil nama route halaman sebelumnya
        $previousRoute = app('router')
            ->getRoutes()
            ->match(
                \Illuminate\Http\Request::create($previousUrl)
            );

        $routeName = $previousRoute->getName();

        // Jika halaman sebelumnya tidak memiliki route,
        // arahkan ke Dashboard
        if (!$routeName) {
            return redirect()->route('dashboard')
                ->with('success', 'Berhasil berganti akun.');
        }

        // Cek middleware role pada halaman sebelumnya
        $middleware = $previousRoute->gatherMiddleware();

        foreach ($middleware as $item) {
            if (str_starts_with($item, 'role:')) {
                $allowedRoles = explode(',', substr($item, 5));

                if (!in_array($user->role, $allowedRoles)) {
                    return redirect()->route('dashboard')
                        ->with('success', 'Berhasil berganti akun.');
                }
            }
        }

        // Jika punya akses, tetap di halaman sebelumnya
        return redirect($previousUrl)
            ->with('success', 'Berhasil berganti akun.');
    }
}

<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class RoleMiddleware
{
    public function handle(Request $request, Closure $next, ...$roles)
    {
        if (!Auth::check()) {
            return redirect()->route('login');
        }

        // Server boleh mengakses semua fitur
        if (Auth::user()->role === 'server') {
            return $next($request);
        }

        // Jika role tidak memiliki izin, kembali ke Dashboard
        if (!in_array(Auth::user()->role, $roles)) {
        return redirect()->back()
        ->with('error', 'Anda tidak memiliki akses untuk membuka halaman ini.');
        }
        return $next($request);
    }
}
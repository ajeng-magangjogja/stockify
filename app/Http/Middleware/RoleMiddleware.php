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

        // Periksa hak akses berdasarkan role pengguna
        if (!in_array(Auth::user()->role, $roles)) {
            return redirect()->back()
                ->with('error', 'Anda tidak memiliki akses untuk membuka halaman ini.');
        }

        return $next($request);
    }
}

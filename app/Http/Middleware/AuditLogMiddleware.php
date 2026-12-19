<?php

namespace App\Http\Middleware;

use App\Models\AuditLog;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class AuditLogMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        $response = $next($request);

        // Catat hanya aktivitas pengguna yang sudah login.
        if (!auth()->check()) {
            return $response;
        }

        // Hanya catat permintaan yang mengubah data.
        if (!in_array($request->method(), ['POST', 'PUT', 'PATCH', 'DELETE'])) {
            return $response;
        }

        // Jangan catat permintaan yang gagal.
        if ($response->getStatusCode() >= 400) {
            return $response;
        }

        // Jangan catat proses yang menghasilkan error validasi.
        if (session()->has('errors')) {
            return $response;
        }

        $routeName = $request->route()?->getName();

        // Abaikan proses login, logout, dan pergantian akun.
        if (in_array($routeName, [
            'login',
            'logout',
            'account.switch',
        ])) {
            return $response;
        }

        $aktivitas = $this->getActivityName($routeName);

        AuditLog::create([
            'user_id' => auth()->id(),
            'aktivitas' => $aktivitas,
            'deskripsi' => 'Melakukan aktivitas melalui fitur ' .
                ($routeName ?? 'aplikasi Stockify'),
        ]);

        return $response;
    }

    private function getActivityName(?string $routeName): string
    {
        $activities = [
            'produk.store' => 'Menambahkan produk',
            'produk.update' => 'Mengubah produk',
            'produk.destroy' => 'Menonaktifkan produk',
            'produk.import-csv' => 'Mengimpor data produk',

            'kategori.store' => 'Menambahkan kategori',
            'kategori.update' => 'Mengubah kategori',
            'kategori.destroy' => 'Menghapus kategori',

            'supplier.store' => 'Menambahkan supplier',
            'supplier.update' => 'Mengubah supplier',
            'supplier.destroy' => 'Menghapus supplier',

            'transaksi.store' => 'Menambahkan transaksi',
            'transaksi.konfirmasi' => 'Mengonfirmasi transaksi',

            'stock-opname.store' => 'Menambahkan stock opname',
            'stock-opname.update' => 'Mengubah stock opname',
            'stock-opname.destroy' => 'Menghapus stock opname',

            'users.store' => 'Menambahkan pengguna',
            'users.update' => 'Mengubah pengguna',
            'users.destroy' => 'Menghapus pengguna',

            'atribut-produk.store' => 'Menambahkan atribut produk',
            'atribut-produk.update' => 'Mengubah atribut produk',
            'atribut-produk.destroy' => 'Menghapus atribut produk',
        ];

        return $activities[$routeName] ?? 'Melakukan aktivitas';
    }
}

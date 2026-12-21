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

        // Abaikan aktivitas yang sudah dicatat oleh Observer.
        if (in_array($routeName, [
            'login',
            'logout',
            'account.switch',

            // Produk dicatat oleh AuditLogObserver
            'produk.store',
            'produk.update',
            'produk.destroy',

            // Transaksi dicatat oleh TransaksiObserver
            'transaksi.store',
            'transaksi.konfirmasi',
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
            // PRODUK
            'produk.store' => 'Menambahkan produk',
            'produk.update' => 'Mengubah produk',
            'produk.destroy' => 'Menonaktifkan produk',
            'produk.import-csv' => 'Mengimpor data produk',

            // KATEGORI
            'kategori.store' => 'Menambahkan kategori',
            'kategori.update' => 'Mengubah kategori',
            'kategori.destroy' => 'Menghapus kategori',

            // SUPPLIER
            'supplier.store' => 'Menambahkan supplier',
            'supplier.update' => 'Mengubah supplier',
            'supplier.destroy' => 'Menghapus supplier',

            // TRANSAKSI
            'transaksi.store' => 'Menambahkan transaksi',
            'transaksi.konfirmasi' => 'Mengonfirmasi transaksi',

            // STOCK OPNAME
            'stock-opname.store' => 'Menambahkan stock opname',
            'stock-opname.update' => 'Mengubah stock opname',
            'stock-opname.destroy' => 'Menghapus stock opname',

            // PENGGUNA
            'users.store' => 'Menambahkan pengguna',
            'users.update' => 'Mengubah pengguna',
            'users.destroy' => 'Menghapus pengguna',

            // UKURAN PRODUK
            'ukuran-produk.store' => 'Menambahkan ukuran produk',
            'ukuran-produk.update' => 'Mengubah ukuran produk',
            'ukuran-produk.destroy' => 'Menghapus ukuran produk',

            // BERAT PRODUK
            'berat-produk.store' => 'Menambahkan berat produk',
            'berat-produk.update' => 'Mengubah berat produk',
            'berat-produk.destroy' => 'Menghapus berat produk',

            // WARNA PRODUK
            'warna-produk.store' => 'Menambahkan warna produk',
            'warna-produk.update' => 'Mengubah warna produk',
            'warna-produk.destroy' => 'Menghapus warna produk',
        ];

        return $activities[$routeName] ?? 'Melakukan aktivitas';
    }
}

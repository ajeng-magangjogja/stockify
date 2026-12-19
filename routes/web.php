<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

use App\Models\Produk;

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountSwitchController;
use App\Http\Controllers\AtributProdukController;
use App\Http\Controllers\AuditLogController;


// ======================================
// HALAMAN UTAMA
// ======================================

Route::get('/', function () {
    return redirect('/login');
});


// ======================================
// LOGIN DAN REGISTER
// ======================================

Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);



// ======================================
// RESET PASSWORD KHUSUS LOKAL
// ======================================

Route::get('/forgot-password', function () {
    abort_unless(app()->environment('local'), 404);

    return view('auth.reset-password');
})->name('password.request');

Route::post('/reset-password', function (Request $request) {

    abort_unless(app()->environment('local'), 404);

    if (auth()->check()) {
        $validated = $request->validate([
            'password' => 'required|min:8|confirmed',
        ]);

        $user = auth()->user();

    } else {
        $validated = $request->validate([
            'email' => 'required|email|exists:users,email',
            'password' => 'required|min:8|confirmed',
        ]);

        $user = \App\Models\User::where('email', $validated['email'])
            ->firstOrFail();
    }

    $user->update([
        'password' => Hash::make($validated['password']),
    ]);

    return redirect()->route('login')
        ->with('status', 'Password berhasil diperbarui. Silakan login.');

})->name('password.update');


// ======================================
// DASHBOARD
// ======================================

Route::get('/dashboard', function () {

    $totalKategori = DB::table('kategoris')->count();

    $totalBarang = DB::table('produks')->count();

    $totalMasuk = DB::table('transaksis')
        ->where('jenis_transaksi', 'masuk')
        ->sum('jumlah');

    $totalKeluar = DB::table('transaksis')
        ->where('jenis_transaksi', 'keluar')
        ->sum('jumlah');

    $barangTerbaru = Produk::with('kategori')
        ->latest()
        ->take(5)
        ->get();

    $stokMenipis = Produk::whereColumn(
        'stok',
        '<=',
        'stok_minimum'
    )->get();

    return view('dashboard', compact(
        'totalKategori',
        'totalBarang',
        'totalMasuk',
        'totalKeluar',
        'barangTerbaru',
        'stokMenipis'
    ));

})->middleware('auth')->name('dashboard');


// ======================================
// LOGOUT
// ======================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');



 // ======================================
 // DATA BARANG
 // ======================================

 // Download CSV: Admin, Manager, dan Staff
 Route::get('/produk/export-csv', [ProdukController::class, 'exportCsv'])
     ->middleware(['auth', 'role:admin,manager,staff'])
     ->name('produk.export-csv');

 // Import CSV: hanya Manager
 Route::post('/produk/import-csv', [ProdukController::class, 'importCsv'])
     ->middleware(['auth', 'role:manager'])
     ->name('produk.import-csv');

 // Tambah, simpan, edit, update, nonaktifkan: Manager
 Route::resource('produk', ProdukController::class)
     ->except(['index', 'show'])
     ->middleware(['auth', 'role:manager']);

 // Lihat data barang: semua role
 Route::resource('produk', ProdukController::class)
     ->only(['index', 'show'])
     ->middleware(['auth', 'role:admin,manager,staff']);



// ======================================
// DATA KATEGORI
// ======================================

Route::middleware('auth')->group(function () {

    // Admin dan Manager boleh melihat
    Route::get('/kategori', [KategoriController::class, 'index'])
        ->middleware('role:admin,manager')
        ->name('kategori.index');

    // Hanya Admin boleh mengelola
    Route::resource('kategori', KategoriController::class)
        ->except(['index'])
        ->middleware('role:admin');

});


// ======================================
// DATA SUPPLIER
// ======================================

Route::middleware('auth')->group(function () {

    // Admin dan Manager boleh melihat
    Route::get('/supplier', [SupplierController::class, 'index'])
        ->middleware('role:admin,manager')
        ->name('supplier.index');

    // Hanya Admin boleh mengelola
    Route::resource('supplier', SupplierController::class)
        ->except(['index'])
        ->middleware('role:admin');

});


// ======================================
// TRANSAKSI
// ======================================

Route::middleware('auth')->group(function () {

    // Semua role boleh melihat transaksi
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->middleware('role:admin,manager,staff')
        ->name('transaksi.index');

    // Manager dan Staff boleh menambah
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])
        ->middleware('role:manager,staff')
        ->name('transaksi.create');

    Route::post('/transaksi', [TransaksiController::class, 'store'])
        ->middleware('role:manager,staff')
        ->name('transaksi.store');

    // Hanya Manager boleh mengonfirmasi
    Route::post('/transaksi/{id}/konfirmasi', [TransaksiController::class, 'konfirmasi'])
        ->middleware('role:manager')
        ->name('transaksi.konfirmasi');

    // Semua role boleh melihat detail
    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])
        ->middleware('role:admin,manager,staff')
        ->name('transaksi.show');

});


// ======================================
// LAPORAN
// ======================================

Route::middleware(['auth', 'role:admin,manager,staff'])->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/export', [LaporanController::class, 'export'])
        ->name('laporan.export');

});

// ======================================
// AUDIT LOG
// ======================================

Route::middleware(['auth', 'role:admin,manager,staff'])->group(function () {

    Route::get('/audit-log', [AuditLogController::class, 'index'])
        ->name('audit-log.index');

});

// ======================================
// STOCK OPNAME
// ======================================

Route::middleware('auth')->group(function () {

    // Semua role boleh melihat
    Route::get('/stock-opname', [StockOpnameController::class, 'index'])
        ->middleware('role:admin,manager,staff')
        ->name('stock-opname.index');

    // Manager dan Staff boleh menambah
    Route::get('/stock-opname/create', [StockOpnameController::class, 'create'])
        ->middleware('role:manager,staff')
        ->name('stock-opname.create');

    Route::post('/stock-opname', [StockOpnameController::class, 'store'])
        ->middleware('role:manager,staff')
        ->name('stock-opname.store');

    // Hanya Manager boleh mengedit
    Route::get('/stock-opname/{stock_opname}/edit', [StockOpnameController::class, 'edit'])
        ->middleware('role:manager')
        ->name('stock-opname.edit');

    Route::put('/stock-opname/{stock_opname}', [StockOpnameController::class, 'update'])
        ->middleware('role:manager')
        ->name('stock-opname.update');

    // Hanya Manager boleh menghapus
    Route::delete('/stock-opname/{stock_opname}', [StockOpnameController::class, 'destroy'])
        ->middleware('role:manager')
        ->name('stock-opname.destroy');

});



// ======================================
// MANAJEMEN PENGGUNA
// ======================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::resource('users', UserController::class)
        ->except(['show']);

    Route::get('/user', [UserController::class, 'index'])
        ->name('user.index');

});


// ======================================
// ATRIBUT PRODUK
// ======================================

Route::middleware('auth')->group(function () {

    // Admin dan Manager boleh melihat
    Route::get('/atribut-produk', [AtributProdukController::class, 'index'])
        ->middleware('role:admin,manager')
        ->name('atribut-produk.index');

    // Manager boleh mengelola
    Route::resource('atribut-produk', AtributProdukController::class)
        ->except(['index', 'show'])
        ->middleware('role:manager');

});


// ======================================
// GANTI AKUN
// ======================================

Route::post('/switch-account/{user}', [AccountSwitchController::class, 'switch'])
    ->middleware('auth')
    ->name('account.switch');


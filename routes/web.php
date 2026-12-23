<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Hash;
use Illuminate\Http\Request;

use App\Http\Controllers\DashboardController;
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
use App\Http\Controllers\UkuranProdukController;
use App\Http\Controllers\WarnaProdukController;
use App\Http\Controllers\BeratProdukController;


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

Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');


// ======================================
// LOGOUT
// ======================================

Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// ======================================
// HALAMAN DATA PRODUK
// ======================================
// Hanya Manager

Route::get('/data-produk', function () {
    return redirect()->route('produk.index');
})
    ->middleware(['auth', 'role:manager'])
    ->name('data-produk.index');


// ======================================
// DATA PRODUK - PRODUK UTAMA
// ======================================

// Import CSV: hanya Manager
Route::post('/produk/import-csv', [ProdukController::class, 'importCsv'])
    ->middleware(['auth', 'role:manager'])
    ->name('produk.import-csv');

// Tambah produk: hanya Manager
Route::get('/produk/create', [ProdukController::class, 'create'])
    ->middleware(['auth', 'role:manager'])
    ->name('produk.create');

Route::post('/produk', [ProdukController::class, 'store'])
    ->middleware(['auth', 'role:manager'])
    ->name('produk.store');

// Edit produk: hanya Manager
Route::get('/produk/{produk}/edit', [ProdukController::class, 'edit'])
    ->middleware(['auth', 'role:manager'])
    ->name('produk.edit');

Route::put('/produk/{produk}', [ProdukController::class, 'update'])
    ->middleware(['auth', 'role:manager'])
    ->name('produk.update');

Route::delete('/produk/{produk}', [ProdukController::class, 'destroy'])
    ->middleware(['auth', 'role:manager'])
    ->name('produk.destroy');

// Daftar dan detail produk: Admin dan Manager
Route::resource('produk', ProdukController::class)
    ->only(['index', 'show'])
    ->middleware(['auth', 'role:admin,manager,staff']);


// ======================================
// DATA KATEGORI
// ======================================

Route::middleware('auth')->group(function () {

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->middleware('role:admin,manager')
        ->name('kategori.index');

    Route::resource('kategori', KategoriController::class)
        ->except(['index'])
        ->middleware('role:admin');

});


// ======================================
// DATA SUPPLIER
// ======================================

Route::middleware('auth')->group(function () {

    Route::get('/supplier', [SupplierController::class, 'index'])
        ->middleware('role:admin,manager')
        ->name('supplier.index');

    Route::resource('supplier', SupplierController::class)
        ->except(['index'])
        ->middleware('role:admin');

});


// ======================================
// TRANSAKSI
// ======================================

Route::middleware('auth')->group(function () {

    // Semua role boleh melihat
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
// MODUL LAPORAN
// ======================================

Route::middleware(['auth', 'role:admin,manager'])->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/export', [LaporanController::class, 'export'])
        ->name('laporan.export');

    Route::get('/laporan/export-produk', [LaporanController::class, 'exportCsv'])
        ->name('laporan.export-produk');

});


// ======================================
// AUDIT LOG
// ======================================

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/audit-log', [AuditLogController::class, 'index'])
        ->name('audit-log.index');

});


// ======================================
// STOCK OPNAME
// ======================================

Route::middleware('auth')->group(function () {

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

// Admin dan Manager boleh melihat serta export
Route::middleware(['auth', 'role:admin,manager'])->group(function () {

    // Daftar produk untuk melihat atribut
    Route::get('/atribut-produk', [AtributProdukController::class, 'index'])
        ->name('atribut-produk.index');

    // Export atribut
    Route::get('/atribut-produk/export', [AtributProdukController::class, 'export'])
        ->name('atribut-produk.export');

    // Detail atribut produk
    Route::get('/atribut-produk/{produk}', [AtributProdukController::class, 'show'])
        ->name('atribut-produk.show');

});


// ======================================
// KELOLA ATRIBUT PRODUK
// ======================================
// Hanya Admin yang boleh tambah, edit, dan hapus.
// Manager hanya bisa melihat.

// ---------- UKURAN PRODUK ----------

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/produk/{produk}/ukuran/create', [UkuranProdukController::class, 'create'])
        ->name('ukuran-produk.create');

    Route::post('/produk/{produk}/ukuran', [UkuranProdukController::class, 'store'])
        ->name('ukuran-produk.store');

    Route::get('/ukuran-produk/{ukuran}/edit', [UkuranProdukController::class, 'edit'])
        ->name('ukuran-produk.edit');

    Route::put('/ukuran-produk/{ukuran}', [UkuranProdukController::class, 'update'])
        ->name('ukuran-produk.update');

    Route::delete('/ukuran-produk/{ukuran}', [UkuranProdukController::class, 'destroy'])
        ->name('ukuran-produk.destroy');

});


// ---------- WARNA PRODUK ----------

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/produk/{produk}/warna/create', [WarnaProdukController::class, 'create'])
        ->name('warna-produk.create');

    Route::post('/produk/{produk}/warna', [WarnaProdukController::class, 'store'])
        ->name('warna-produk.store');

    Route::get('/warna-produk/{warna}/edit', [WarnaProdukController::class, 'edit'])
        ->name('warna-produk.edit');

    Route::put('/warna-produk/{warna}', [WarnaProdukController::class, 'update'])
        ->name('warna-produk.update');

    Route::delete('/warna-produk/{warna}', [WarnaProdukController::class, 'destroy'])
        ->name('warna-produk.destroy');

});


// ---------- BERAT PRODUK ----------

Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/produk/{produk}/berat/create', [BeratProdukController::class, 'create'])
        ->name('berat-produk.create');

    Route::post('/produk/{produk}/berat', [BeratProdukController::class, 'store'])
        ->name('berat-produk.store');

    Route::get('/berat-produk/{berat}/edit', [BeratProdukController::class, 'edit'])
        ->name('berat-produk.edit');

    Route::put('/berat-produk/{berat}', [BeratProdukController::class, 'update'])
        ->name('berat-produk.update');

    Route::delete('/berat-produk/{berat}', [BeratProdukController::class, 'destroy'])
        ->name('berat-produk.destroy');

});


// ======================================
// GANTI AKUN
// ======================================

Route::post('/switch-account/{user}', [AccountSwitchController::class, 'switch'])
    ->middleware('auth')
    ->name('account.switch');

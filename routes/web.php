<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ProdukController;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\StockOpnameController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AccountSwitchController;

Route::get('/', function () {
    return redirect('/login');
});

    // Login
Route::get('/login', [AuthController::class, 'showLogin'])
    ->name('login');

Route::post('/login', [AuthController::class, 'login']);

    // Register
Route::get('/register', [AuthController::class, 'showRegister'])
    ->name('register');

Route::post('/register', [AuthController::class, 'register']);

    // Dashboard hanya untuk pengguna yang sudah login
Route::get('/dashboard', function () {

    $totalKategori = \Illuminate\Support\Facades\DB::table('kategoris')->count();

    $totalBarang = \Illuminate\Support\Facades\DB::table('produks')->count();

    $totalMasuk = \Illuminate\Support\Facades\DB::table('transaksis')
        ->where('jenis_transaksi', 'masuk')
        ->sum('jumlah');

    $totalKeluar = \Illuminate\Support\Facades\DB::table('transaksis')
        ->where('jenis_transaksi', 'keluar')
        ->sum('jumlah');

    $barangTerbaru = \App\Models\Produk::with('kategori')
        ->latest()
        ->take(5)
        ->get();

        $stokMenipis = \App\Models\Produk::whereColumn(
    'stok',
    '<=',
    'stok_minimum'
)->get();

    return view('dashboard', compact(
        'totalKategori',
        'totalBarang',
        'totalMasuk',
        'totalKeluar',
        'barangTerbaru'
    ));

})->middleware('auth')->name('dashboard');

    // Logout
Route::post('/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');

    
    // Data Barang
Route::middleware(['auth'])->group(function () {

    // Semua role boleh melihat daftar produk
    Route::resource('produk', ProdukController::class)
        ->only(['index'])
        ->middleware('role:admin,manager,server,staff');

    // Hanya Manager yang boleh mengelola produk
    Route::resource('produk', ProdukController::class)
        ->except(['index', 'show'])
        ->middleware('role:manager,server');

});

    // Data Kategori
Route::middleware(['auth'])->group(function () {

    Route::get('/kategori', [KategoriController::class, 'index'])
        ->middleware('role:admin,manager,server')
        ->name('kategori.index');

    Route::resource('kategori', KategoriController::class)
        ->except(['index'])
        ->middleware('role:admin,server');

});

    

// Data Supplier
Route::middleware(['auth'])->group(function () {

    // Admin, Manager, dan Server boleh melihat supplier
    Route::get('/supplier', [SupplierController::class, 'index'])
        ->middleware('role:admin,manager,server')
        ->name('supplier.index');

    // Admin dan Server boleh menambah supplier
    Route::get('/supplier/create', [SupplierController::class, 'create'])
        ->middleware('role:admin,server')
        ->name('supplier.create');

    Route::post('/supplier', [SupplierController::class, 'store'])
        ->middleware('role:admin,server')
        ->name('supplier.store');

    // Admin dan Server boleh mengedit supplier
    Route::get('/supplier/{supplier}/edit', [SupplierController::class, 'edit'])
        ->middleware('role:admin,server')
        ->name('supplier.edit');

    Route::put('/supplier/{supplier}', [SupplierController::class, 'update'])
        ->middleware('role:admin,server')
        ->name('supplier.update');

    // Admin dan Server boleh menghapus supplier
    Route::delete('/supplier/{supplier}', [SupplierController::class, 'destroy'])
        ->middleware('role:admin,server')
        ->name('supplier.destroy');

});


// Transaksi
Route::middleware(['auth'])->group(function () {
    Route::get('/transaksi', [TransaksiController::class, 'index'])
        ->middleware('role:admin,manager,staff,server')
        ->name('transaksi.index');

    // Tambah transaksi harus diletakkan sebelum route detail
    Route::get('/transaksi/create', [TransaksiController::class, 'create'])
        ->middleware('role:manager,staff,server')
        ->name('transaksi.create');

    Route::post('/transaksi', [TransaksiController::class, 'store'])
        ->middleware('role:manager,staff,server')
        ->name('transaksi.store');

    Route::post('/transaksi/{id}/konfirmasi', [TransaksiController::class, 'konfirmasi'])
        ->middleware('role:manager,staff,server')
        ->name('transaksi.konfirmasi');

    Route::get('/transaksi/{transaksi}', [TransaksiController::class, 'show'])
        ->middleware('role:admin,manager,staff,server')
        ->name('transaksi.show');
});
   
// Laporan - Admin dan Manager
Route::middleware(['auth', 'role:admin,server,manager,staff'])->group(function () {

    Route::get('/laporan', [LaporanController::class, 'index'])
        ->name('laporan.index');

    Route::get('/laporan/export', [LaporanController::class, 'export'])
        ->name('laporan.export');

    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])
        ->name('laporan.pdf');

});


// Stock Opname
Route::middleware(['auth'])->group(function () {

    // Semua role boleh melihat
    Route::get('/stock-opname', [StockOpnameController::class, 'index'])
        ->middleware('role:server,admin,manager,staff')
        ->name('stock-opname.index');

    // Manager, Staff, dan Server boleh menambah
    Route::get('/stock-opname/create', [StockOpnameController::class, 'create'])
        ->middleware('role:server,manager,staff')
        ->name('stock-opname.create');

    Route::post('/stock-opname', [StockOpnameController::class, 'store'])
        ->middleware('role:server,manager,staff')
        ->name('stock-opname.store');

    // Manager dan Server boleh mengedit
    Route::get('/stock-opname/{stock_opname}/edit', [StockOpnameController::class, 'edit'])
        ->middleware('role:manager,server')
        ->name('stock-opname.edit');

    Route::put('/stock-opname/{stock_opname}', [StockOpnameController::class, 'update'])
        ->middleware('role:manager,server')
        ->name('stock-opname.update');

    // Manager dan Server boleh menghapus
    Route::delete('/stock-opname/{stock_opname}', [StockOpnameController::class, 'destroy'])
        ->middleware('role:manager,server')
        ->name('stock-opname.destroy');

});


// Manajemen Pengguna - khusus Admin
Route::middleware(['auth', 'role:admin,server'])->group(function () {
    Route::resource('users', UserController::class)
        ->except(['show']);
});

    // User
Route::middleware(['auth'])->post(
    '/switch-account/{user}',
    [AccountSwitchController::class, 'switch']
)->name('account.switch');

// Profil - khusus Admin
Route::middleware(['auth', 'role:admin'])->group(function () {

    Route::get('/profil', [ProfilController::class, 'index'])
        ->name('profil.index');

    Route::put('/profil', [ProfilController::class, 'update'])
        ->name('profil.update');

});
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\{
    BarangController,
    LaporanController,
    AuthController,
    BarangKeluarController,
    BarangMasukController,
    UserController,
    EmployeesController,
    DepartemenController,
    DashboardController
};
use App\Http\Middleware\RoleCheck;
use App\Http\Middleware\RestrictPetugasActions;

// ==========================================================
// 🔑 LOGIN & LOGOUT
// ==========================================================
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login'])->name('login.proses');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// ==========================================================
// 🧭 DASHBOARD (semua role bisa buka)
// ==========================================================
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->middleware('auth')
    ->name('dashboard');

// ==========================================================
// 📦 BARANG (admin only)
// ==========================================================
Route::middleware([RoleCheck::class . ':admin'])->group(function () {
    Route::resource('/barang', BarangController::class);
});

// ==========================================================
// 📥 BARANG MASUK (petugas bisa lihat, tapi tidak bisa tambah/edit/hapus)
// ==========================================================
Route::middleware(['auth', RestrictPetugasActions::class])->group(function () {
    Route::resource('/barang_masuk', BarangMasukController::class);
});

// ==========================================================
// 📤 BARANG KELUAR (petugas bisa lihat, tapi tidak bisa tambah/edit/hapus)
// ==========================================================
Route::middleware(['auth', RestrictPetugasActions::class])->group(function () {
    Route::resource('/barang_keluar', BarangKeluarController::class);

    // ✅ Tambahan route untuk cetak struk multiple
    Route::get('/barang_keluar/strukMultiple', [BarangKeluarController::class, 'strukMultiple'])
        ->name('barang_keluar.strukMultiple');
});

// ==========================================================
// 👤 USER MANAGEMENT (admin only)
// ==========================================================
Route::middleware([RoleCheck::class . ':admin'])->group(function () {
    Route::get('/user', [UserController::class, 'index'])->name('user.index');
    Route::get('/user/create', [UserController::class, 'create'])->name('user.create');
    Route::post('/user/store', [UserController::class, 'store'])->name('user.store');
    Route::get('/user/{id}/edit', [UserController::class, 'edit'])->name('user.edit');
    Route::put('/user/{id}', [UserController::class, 'update'])->name('user.update');
    Route::delete('/user/{id}', [UserController::class, 'destroy'])->name('user.destroy');
});

// ==========================================================
// 🧑‍💼 EMPLOYEES & DEPARTEMEN (admin only)
// ==========================================================
Route::middleware([RoleCheck::class . ':admin'])->group(function () {
    Route::get('/employees', [EmployeesController::class, 'index'])->name('employees.index');
    Route::get('/employees/create', [EmployeesController::class, 'create'])->name('employees.create');
    Route::post('/employees', [EmployeesController::class, 'store'])->name('employees.store');
    Route::delete('/employees/{id}', [EmployeesController::class, 'destroy'])->name('employees.destroy');

    Route::get('/departemen', [DepartemenController::class, 'index'])->name('departemen.index');
    Route::get('/departemen/show', [DepartemenController::class, 'show'])->name('departemen.show');
});

// 📊 LAPORAN (semua bisa lihat, petugas tidak bisa hapus)
Route::middleware(['auth', RestrictPetugasActions::class])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/masuk', [LaporanController::class, 'laporanMasuk'])->name('laporan.masuk');
    Route::get('/laporan/keluar', [LaporanController::class, 'laporanKeluar'])->name('laporan.keluar');
    Route::get('/laporan/tanggal/{tanggal}', [LaporanController::class, 'laporanTanggal'])->name('laporan.tanggal');
});

// ℹ️ ABOUT & DEFAULT
Route::get('/about', fn() => view('about'))->name('about');
Route::get('/', fn() => view('welcome'));

// ==========================================================
// 📦 SCAN PAGE BARANG KELUAR
// ==========================================================
Route::get('/barangkeluar/scan', [BarangKeluarController::class, 'scanPage'])->name('barangkeluar.scanPage');
Route::get('/barang/print-qr/{id}', [BarangController::class, 'printQr'])->name('barang.print.qr');
Route::get('/barang/print-barcode/{id}', [BarangController::class, 'printBarcode'])->name('barang.printBarcode');
Route::get('/barang_keluar/strukMultiple/{kode}', [BarangKeluarController::class, 'strukMultiple'])
    ->name('barang_keluar.strukMultiple');
Route::get('/barang_keluar/create/{id?}', [BarangKeluarController::class, 'create'])->name('barang_keluar.create');
Route::get('/barang-keluar/struk-multiple/download/{kode}', [BarangKeluarController::class, 'downloadStrukMultiple'])
    ->name('barang_keluar.downloadStrukMultiple');
Route::delete('/barang-keluar/transaksi/{kode}', [BarangKeluarController::class, 'destroyTransaksi'])
    ->name('barang_keluar.destroyTransaksi');
Route::get('/barang_masuk/strukMultiple/{kode}', [BarangMasukController::class, 'strukMultiple'])
    ->name('barang_masuk.strukMultiple');
Route::get('barang_masuk/downloadStrukMultiple/{kode_transaksi}', [BarangMasukController::class, 'downloadStrukMultiple'])->name('barang_masuk.downloadStrukMultiple');
Route::delete('barang_masuk/destroyTransaksi/{kode_transaksi}', [BarangMasukController::class, 'destroyTransaksi'])->name('barang_masuk.destroyTransaksi');
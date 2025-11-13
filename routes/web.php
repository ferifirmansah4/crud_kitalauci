<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BarangController;
use App\Http\Controllers\PelangganController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\Detail_TransaksiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\LoginController;


use App\Http\Controllers\ProfileController;
// ---------------- Authentication ----------------
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'actionLogin'])->name('actionLogin');
Route::post('/logout', [LoginController::class, 'actionLogout'])->name('logout');

// ---------------- Logout Manual ----------------
Route::get('/logout', function () {
    Auth::logout();
    request()->session()->invalidate();
    request()->session()->regenerateToken();
    return redirect('/login');
});



Route::middleware('auth')->group(function() {
    Route::get('/profil', [ProfileController::class, 'index'])->name('profil.index');
    Route::get('/profil/edit', [ProfileController::class, 'edit'])->name('profil.edit');
    Route::put('/profil/update', [ProfileController::class, 'update'])->name('profil.update');

    Route::get('/password/change', [ProfileController::class, 'changePassword'])->name('password.change');
    Route::put('/password/update', [ProfileController::class, 'updatePassword'])->name('password.update');
});



Route::get('/', function () {
    return view('login');
});





Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');



// ---------------- User ----------------
Route::get('/user', [UserController::class, 'index'])->name('user.index');
Route::get('/user/edit/{id}', [UserController::class, 'edit'])->name('user.edit');
Route::put('/user/update/{id}', [UserController::class, 'update'])->name('user.update');
Route::get('/user/tambah', [UserController::class, 'create'])->name('user.create');
Route::post('/user/simpan', [UserController::class, 'store'])->name('user.store');
Route::delete('/user/hapus/{id}', [UserController::class, 'destroy'])->name('user.destroy');

// ---------------- Barang ----------------
Route::get('/barang', [BarangController::class, 'index'])->name('barang.index');
Route::get('/barang/edit/{id}', [BarangController::class, 'edit'])->name('barang.edit');
Route::post('/barang/update/{id}', [BarangController::class, 'update'])->name('barang.update');
Route::get('/barang/tambah', [BarangController::class, 'create'])->name('barang.create');
Route::post('/barang/simpan', [BarangController::class, 'store'])->name('barang.store');
Route::delete('/barang/hapus/{id}', [BarangController::class, 'destroy'])->name('barang.destroy');

// ---------------- pelanggan ----------------
Route::get('/pelanggan', [pelangganController::class, 'index'])->name('pelanggan.index');
Route::get('/pelanggan/edit/{id}', [pelangganController::class, 'edit'])->name('pelanggan.edit');
Route::put('/pelanggan/update/{id}', [pelangganController::class, 'update'])->name('pelanggan.update');
Route::get('/pelanggan/tambah', [pelangganController::class, 'create'])->name('pelanggan.create');
Route::post('/pelanggan/simpan', [pelangganController::class, 'store'])->name('pelanggan.store');
Route::delete('/pelanggan/hapus/{id}', [pelangganController::class, 'destroy'])->name('pelanggan.destroy');

// ---------------- transaksi ----------------
Route::get('/transaksi', [transaksiController::class, 'index'])->name('transaksi.index');
Route::get('/transaksi/edit/{id}', [transaksiController::class, 'edit'])->name('transaksi.edit');
Route::put('/transaksi/update/{id}', [transaksiController::class, 'update'])->name('transaksi.update');
Route::get('/transaksi/tambah', [transaksiController::class, 'create'])->name('transaksi.create');
Route::post('/transaksi/simpan', [transaksiController::class, 'store'])->name('transaksi.store');
Route::delete('/transaksi/hapus/{id}', [transaksiController::class, 'destroy'])->name('transaksi.destroy');

// ---------------- detail_transaksi ----------------
Route::get('/detail_transaksi', [detail_transaksiController::class, 'index'])->name('detail_transaksi.index');
Route::get('/detail_transaksi/edit/{id}', [detail_transaksiController::class, 'edit'])->name('detail_transaksi.edit');
Route::put('/detail_transaksi/update/{id}', [detail_transaksiController::class, 'update'])->name('detail_transaksi.update');
Route::get('/detail_transaksi/tambah', [detail_transaksiController::class, 'create'])->name('detail_transaksi.create');
Route::post('/detail_transaksi/simpan', [detail_transaksiController::class, 'store'])->name('detail_transaksi.store');
Route::delete('/detail_transaksi/hapus/{id}', [detail_transaksiController::class, 'destroy'])->name('detail_transaksi.destroy');
Route::get('/detail_transaksi/{id}', [TransaksiController::class, 'show'])->name('detail_transaksi.show');


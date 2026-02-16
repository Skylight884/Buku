<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\BukuController;
use App\Http\Controllers\TransaksiController;

// Guest routes
Route::get('/', function () {
    return view('welcome');
});

Route::get('/login', [AuthController::class, 'login'])->name('login');
Route::post('/login', [AuthController::class, 'authenticate']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

Route::get('/register', [AuthController::class, 'register'])->name('register');
Route::post('/register', [AuthController::class, 'storeRegistration'])->name('register.store');

// Authenticated routes
Route::middleware(['auth'])->group(function () {
    
    // Admin routes
    Route::middleware(['role:admin'])->group(function () {
        Route::get('/admin/dashboard', [AdminController::class, 'dashboard'])->name('admin.dashboard');
        Route::resource('/admin/buku', BukuController::class) -> names('admin.buku');
        Route::get('/admin/transaksi/create', [TransaksiController::class, 'create'])->name('admin.transaksi.create');
        Route::get('/admin/transaksi/{id}/edit', [TransaksiController::class, 'edit'])->name('admin.transaksi.edit');
        Route::get('/admin/transaksi/{id}/destroy', [TransaksiController::class, 'destroy'])->name('admin.transaksi.destroy');
        Route::post('/admin/transaksi', [TransaksiController::class, 'store'])->name('admin.transaksi.store');
        Route::get('/admin/transaksi', [TransaksiController::class, 'index'])->name('admin.transaksi.index');
        Route::put('/admin/transaksi/{id}', [TransaksiController::class, 'update'])->name('admin.transaksi.update');
        Route::get('/admin/anggota', [AdminController::class, 'anggota'])->name('admin.anggota');
        Route::get('/admin/anggota/{id}/edit', [AdminController::class, 'editAnggota'])->name('admin.anggota.edit');
        Route::put('/admin/anggota/{id}', [AdminController::class, 'updateAnggota'])->name('admin.anggota.update');
        Route::get('/admin/anggota/{id}', [AdminController::class, 'destroy'])->name('admin.anggota.destroy');
        Route::put('/admin/transaksi/{id}/update-status', [TransaksiController::class, 'updateStatus'])->name('admin.transaksi.updateStatus');
    });
    
    // Student routes
    Route::middleware(['role:student'])->group(function () {
        Route::get('/siswa/dashboard', [AnggotaController::class, 'dashboard'])->name('siswa.dashboard');
        Route::get('/siswa/peminjaman', [AnggotaController::class, 'peminjaman'])->name('siswa.peminjaman');
        Route::get('/siswa/pengembalian', [AnggotaController::class, 'pengembalian'])->name('siswa.pengembalian');
        Route::post('/siswa/peminjaman/store', [AnggotaController::class, 'storePeminjaman'])->name('siswa.peminjaman.store');
        Route::post('/siswa/pengembalian/{id}', [AnggotaController::class, 'updatePengembalian'])->name('siswa.pengembalian.update');
        Route::post('/test-post', function() { return 'POST route works!'; });
        Route::get('/siswa/profile', [AnggotaController::class, 'profile'])->name('siswa.profile');
        Route::put('/siswa/profile', [AnggotaController::class, 'updateProfile'])->name('siswa.profile.update');
        Route::get('/siswa/history', [AnggotaController::class, 'history'])->name('siswa.history');
    });
});
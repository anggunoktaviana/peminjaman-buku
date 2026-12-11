<?php

use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\BookController;
use App\Http\Controllers\PeminjamanController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\SiswaPortalController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KatalogController;
use App\Http\Controllers\PeminjamanSiswaController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\Admin\UserApprovalController;
use Illuminate\Support\Facades\Route;

// ============= PUBLIC =============
Route::get('/', [LandingPageController::class, 'index'])->name('landing');

// ============= ADMIN =============
Route::middleware(['auth', 'admin'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Buku
    Route::resource('books', BookController::class);

    // Peminjaman
    Route::resource('peminjamen', PeminjamanController::class);
    Route::patch('peminjamen/{peminjaman}/bayar-denda', [PeminjamanController::class, 'markFinePaid'])
        ->name('peminjamen.pay-fine');
    Route::patch('peminjamen/{peminjaman}/kembalikan', [PeminjamanController::class, 'markReturned'])
        ->name('peminjamen.return');
    Route::patch('peminjamen/{peminjaman}/setujui', [PeminjamanController::class, 'approve'])
        ->name('peminjamen.approve');
    Route::patch('peminjamen/{peminjaman}/tolak', [PeminjamanController::class, 'reject'])
        ->name('peminjamen.reject');

    // Siswa
    Route::get('siswa/search', [SiswaController::class, 'search'])->name('siswa.search');
    Route::resource('siswa', SiswaController::class);

    // Log Aktivitas
    Route::get('/logs', [LogController::class, 'index'])->name('logs.index');
    Route::delete('/logs/clear', [LogController::class, 'clear'])->name('logs.clear');

    // Persetujuan pendaftaran siswa
    Route::get('/pendaftaran', [UserApprovalController::class, 'index'])->name('admin.registrations.index');
    Route::patch('/pendaftaran/{user}/setujui', [UserApprovalController::class, 'approve'])
        ->name('admin.registrations.approve');
    Route::patch('/pendaftaran/{user}/tolak', [UserApprovalController::class, 'reject'])
        ->name('admin.registrations.reject');

});

// ============= SISWA =============
Route::middleware(['auth', 'siswa'])->prefix('portal')->group(function () {
    Route::get('/', [SiswaPortalController::class, 'index'])->name('siswa.portal');
    Route::get('/books', [SiswaPortalController::class, 'books'])->name('siswa.books');
    Route::get('/riwayat', [SiswaPortalController::class, 'riwayat'])->name('siswa.riwayat');

    // Peminjaman Siswa
    Route::get('/peminjaman', [PeminjamanSiswaController::class, 'index'])->name('siswa.peminjaman');
    Route::post('/pinjam/{book}', [PeminjamanSiswaController::class, 'store'])->name('siswa.pinjam');
});

// ============= KATALOG PUBLIK =============
Route::get('/katalog', [KatalogController::class, 'index'])->name('katalog');
Route::get('/katalog/{book}', [KatalogController::class, 'show'])->name('katalog.show');

// routes/web.php
Route::middleware(['auth', 'approved'])->group(function () {
    // Semua route peminjaman buku ada di sini
    Route::resource('peminjaman', PeminjamanController::class);
});
// ============= AUTH =============
require __DIR__.'/auth.php';
<?php

use App\Http\Controllers\DashboardController;
use App\Http\Controllers\MemberController;
use Illuminate\Support\Facades\Route;

// Auth routes bawaan Laravel Breeze/Fortify akan di-include di sini
// (require __DIR__.'/auth.php';) — dijelaskan di catatan bawah.

Route::redirect('/', '/dashboard');

Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('member', MemberController::class);

    // Modul berikutnya (pengunjung, transaksi, kelas, stok, laporan, pengaturan)
    // akan didaftarkan dengan pola yang sama: Route::resource('pengunjung', PengunjungController::class);
});

require __DIR__.'/auth.php';

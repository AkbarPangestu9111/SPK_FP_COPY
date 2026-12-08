<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\RekomendasiController;
use App\Http\Controllers\AdminDashboardController;
use App\Http\Controllers\AdminRiwayatController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AdminSmartphoneController;
use App\Http\Controllers\FeedbackController; 
use App\Http\Controllers\AdminFeedbackController; // <-- TAMBAHKAN BARIS INI
// ===== BERANDA =====
Route::get('/', [HomeController::class, 'index'])->name('home');

// ===== AUTENTIKASI =====
Route::middleware('guest')->group(function () {
    Route::get('/login',    [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login',   [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register',[AuthController::class, 'register']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ===== REKOMENDASI BARU (AHP–SAW) =====
Route::middleware('auth')->prefix('rekomendasi')->name('rekomendasi.')->group(function () {
    Route::get('/',              [RekomendasiController::class, 'index'])->name('index');
    Route::post('/jenis',        [RekomendasiController::class, 'prosesJenis'])->name('jenis');
    Route::post('/kustom',       [RekomendasiController::class, 'prosesKustom'])->name('kustom');
    Route::get('/hasil/{id}',    [RekomendasiController::class, 'hasil'])->whereNumber('id')->name('hasil');
    Route::delete('/{id}',       [RekomendasiController::class, 'destroy'])->whereNumber('id')->name('hapus');
});

// ===== FEEDBACK / RATING HASIL REKOMENDASI =====
Route::middleware('auth')->group(function () {
    Route::post('/rekomendasi/{idProses}/feedback', [FeedbackController::class, 'store'])
        ->name('feedback.store');
});

// ===== ADMIN (Proteksi Langsung) =====
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function () {
    
    // Dashboard
    Route::get('/dashboard', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return app(AdminDashboardController::class)->index();
    })->name('dashboard');
    
    // Smartphone
       // Manajemen Smartphone
    Route::get('/smartphone', [AdminSmartphoneController::class, 'index'])->name('smartphone');
    Route::post('/smartphone', [AdminSmartphoneController::class, 'store'])->name('smartphone.store');
    Route::put('/smartphone/{id}', [AdminSmartphoneController::class, 'update'])->name('smartphone.update');
    Route::delete('/smartphone/{id}', [AdminSmartphoneController::class, 'destroy'])->name('smartphone.destroy');
    // Kriteria
    Route::get('/kriteria', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return view('admin.kriteria');
    })->name('kriteria');

    // Manajemen Pengguna
    Route::get('/pengguna', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return view('admin.pengguna');
    })->name('pengguna');
    
    // Profil AHP
    Route::get('/profil-ahp', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return view('admin.profil-ahp');
    })->name('profil-ahp');

    // Riwayat Rekomendasi (semua pengguna, dari database)
    Route::get('/riwayat',      [AdminRiwayatController::class, 'index'])->middleware('admin')->name('riwayat');
    Route::get('/riwayat/{id}', [AdminRiwayatController::class, 'show'])->whereNumber('id')->middleware('admin')->name('riwayat.detail');

    // Feedback Pengguna
Route::get('/feedback', function () {
    if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
    return app(AdminFeedbackController::class)->index(request());
})->name('feedback');

    // Laporan
    Route::get('/laporan', function () {
        if (auth()->user()->role !== 'admin') { abort(403, 'Akses Ditolak'); }
        return view('admin.laporan');
    })->name('laporan');
});
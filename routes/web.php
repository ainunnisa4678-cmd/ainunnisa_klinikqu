<?php

use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalDokterController;
use App\Http\Controllers\Admin\PasienController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('admin.dashboard')
        : redirect()->route('pasien.dashboard');
})->name('home');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');

    // Daftar poli, dokter, dan jadwal dapat dilihat oleh Admin dan Pasien
    Route::get('/polis', [PoliController::class, 'index'])->name('polis.index');
    Route::get('/dokters', [DokterController::class, 'index'])->name('dokters.index');
    Route::get('/jadwal-dokters', [JadwalDokterController::class, 'index'])->name('jadwal-dokters.index');

    // Reservasi
    Route::get('/reservasis', [ReservasiController::class, 'index'])->name('reservasis.index');

    Route::middleware('role:pasien')->group(function () {
        Route::get('/pasien/dashboard', [DashboardController::class, 'pasien'])->name('pasien.dashboard');
        Route::get('/reservasis/create', [ReservasiController::class, 'create'])->name('reservasis.create');
        Route::post('/reservasis', [ReservasiController::class, 'store'])->name('reservasis.store');
        Route::post('/reservasis/{reservasi}/cancel', [ReservasiController::class, 'cancel'])->name('reservasis.cancel');
    });

    Route::get('/reservasis/{reservasi}', [ReservasiController::class, 'show'])->name('reservasis.show');
    Route::get('/reservasis/{reservasi}/surat-rujukan', [ReservasiController::class, 'downloadSuratRujukan'])->name('reservasis.surat-rujukan');

    Route::middleware('role:admin')->group(function () {
        Route::get('/admin/dashboard', [DashboardController::class, 'admin'])->name('admin.dashboard');

        Route::patch('/reservasis/{reservasi}/status', [ReservasiController::class, 'updateStatus'])->name('reservasis.status');
        Route::delete('/reservasis/{reservasi}', [ReservasiController::class, 'destroy'])->name('reservasis.destroy');

        Route::prefix('admin')->name('admin.')->group(function () {
            Route::resource('polis', PoliController::class)->except(['index', 'show']);
            Route::resource('dokters', DokterController::class)->except(['index', 'show']);
            Route::resource('jadwal-dokters', JadwalDokterController::class)->except(['index', 'show']);
            Route::resource('pasiens', PasienController::class)->only(['index', 'edit', 'update', 'destroy']);
        });
    });
});

<?php

use App\Http\Controllers\{
    KasMasukController,
    KasKeluarController,
    LaporanController,
};
use App\Http\Controllers\Auth\LoginController;
use App\Models\KasMasuk;
use App\Models\KasKeluar;

Route::get('/', function () {
    return redirect('/login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [LoginController::class, 'login']);
    // register
    Route::get('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'showRegistrationForm'])->name('register');
    Route::post('/register', [\App\Http\Controllers\Auth\RegisterController::class, 'register']);
    // forgot password (simple flow)
    Route::get('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'showLinkRequestForm'])->name('password.request');
    Route::post('/forgot-password', [\App\Http\Controllers\Auth\ForgotPasswordController::class, 'sendResetLink'])->name('password.email');
});

Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', function () {
        $masuk  = KasMasuk::sum('jumlah');
        $keluar = KasKeluar::sum('jumlah');
        $saldo  = $masuk - $keluar;

        return view('Dashboard', compact('masuk','keluar','saldo'));
    })->name('dashboard');

    Route::resource('kas-masuk',KasMasukController::class)->except(['show']);
    Route::resource('kas-keluar',KasKeluarController::class)->except(['show']);

    Route::get('/laporan',[LaporanController::class,'index'])->name('laporan');
});

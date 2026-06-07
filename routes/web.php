<?php

use App\Http\Controllers\AnggotaController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\PembayaranController;
use App\Http\Controllers\UserDashboardController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (! auth()->check()) {
        return redirect()->route('login');
    }

    return auth()->user()->isAdmin()
        ? redirect()->route('dashboard')
        : redirect()->route('user.dashboard');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.store');
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.store');
    Route::get('/auth/google', [AuthController::class, 'redirectGoogle'])->name('google.login');
    Route::get('/auth/google/callback', [AuthController::class, 'handleGoogleCallback'])->name('google.callback');
});

Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('anggota', AnggotaController::class)->parameters(['anggota' => 'anggota']);

    Route::post('/kehadiran/bulk-create', [KehadiranController::class, 'bulkCreate'])->name('kehadiran.bulk-create');
    Route::resource('kehadiran', KehadiranController::class);

    Route::post('/pembayaran/auto-create', [PembayaranController::class, 'autoCreate'])->name('pembayaran.auto-create');
    Route::get('/pembayaran/export/excel', [PembayaranController::class, 'export'])->name('pembayaran.export');
    Route::patch('/pembayaran/{pembayaran}/mark-lunas', [PembayaranController::class, 'markLunas'])->name('pembayaran.mark-lunas');
    Route::resource('pembayaran', PembayaranController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/pengunjung', [UserDashboardController::class, 'dashboard'])->name('user.dashboard');
    Route::get('/user-dashboard', [UserDashboardController::class, 'dashboard']);
    Route::get('/user/pembayaran', [UserDashboardController::class, 'pembayaran'])->name('user.pembayaran');
    Route::get('/user/barcode', [UserDashboardController::class, 'barcode'])->name('user.barcode');
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
});

<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\ActivityLogController;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

Route::get('/', fn() => redirect('/login'));

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (satu route)
Route::get('/dashboard', [App\Http\Controllers\DashboardController::class, 'index'
])->name('dashboard');

// CRUD Admin Only
Route::middleware(['auth','role:admin'])->group(function () {
    Route::resource('members', MemberController::class);
    Route::resource('outlets', OutletController::class);
    Route::resource('pakets', PaketController::class);
    Route::resource('users', UserController::class);
    Route::get('/activity-logs', [ActivityLogController::class, 'index'])->name('logs.index');
});

// CRUD Transaksi (Admin + Kasir)
Route::middleware(['auth','role:admin,kasir'])->group(function () {
        Route::resource('transaksis', TransaksiController::class);
    Route::get('/transaksis/{transaksi}/cetak', [TransaksiController::class, 'cetak'])->name('transaksis.cetak');
});

// Laporan (Admin + Kasir + Owner)
Route::middleware(['auth','role:admin,kasir,owner'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});
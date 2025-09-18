<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\OutletController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\PaketController;
use App\Http\Controllers\TransaksiController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return redirect('/login');
});

// Auth
Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
Route::post('/login', [AuthController::class, 'login']);
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Dashboard (protected)
Route::middleware('auth')->group(function () {
    Route::get('/admin/dashboard', [HomeController::class, 'adminDashboard'])->middleware('role:admin');
    Route::get('/kasir/dashboard', [HomeController::class, 'kasirDashboard'])->middleware('role:kasir');
    Route::get('/owner/dashboard', [HomeController::class, 'ownerDashboard'])->middleware('role:owner');
});

Route::middleware(['auth','role:admin'])->group(function () {
    Route::resource('members', MemberController::class);
    Route::resource('outlets', OutletController::class);
    Route::resource('pakets', PaketController::class);
    Route::resource('users', UserController::class);
});

Route::middleware(['auth','role:admin,kasir'])->group(function () {
    Route::resource('transaksis', TransaksiController::class);
});

Route::middleware(['auth','role:admin,kasir,owner'])->group(function () {
    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/cetak', [LaporanController::class, 'cetak'])->name('laporan.cetak');
});

Route::middleware(['auth','role:admin'])->get('/activity-logs', function() {
    $logs = \App\Models\ActivityLog::with('user')->latest()->paginate(20);
    return view('logs.index', compact('logs'));
});
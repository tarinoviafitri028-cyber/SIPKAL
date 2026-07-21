<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KapalController;
use App\Http\Controllers\LaporanController;
use App\Http\Controllers\PergerakanController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

Route::get('/', [App\Http\Controllers\LandingController::class, 'index']);

Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('kapal', KapalController::class)->except('show');
    Route::get('/api/kapal/search', [KapalController::class, 'search'])->name('kapal.search');

    Route::get('/pergerakan', [PergerakanController::class, 'index'])->name('pergerakan.index');
    Route::get('/pergerakan/create', [PergerakanController::class, 'create'])->name('pergerakan.create');
    Route::post('/pergerakan', [PergerakanController::class, 'store'])->name('pergerakan.store');
    Route::get('/pergerakan/{pergerakan}', [PergerakanController::class, 'show'])->name('pergerakan.show');

    Route::get('/laporan', [LaporanController::class, 'index'])->name('laporan.index');
    Route::get('/laporan/pdf', [LaporanController::class, 'exportPdf'])->name('laporan.pdf');
    Route::get('/laporan/excel', [LaporanController::class, 'exportExcel'])->name('laporan.excel');

    Route::middleware('role:admin')->group(function () {
        Route::resource('user', UserController::class)->except('show');
    });
});

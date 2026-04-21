<?php

use Illuminate\Support\Facades\Route;

// Controllers
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\KRSController;
use App\Http\Controllers\KHSController;
use App\Http\Controllers\BebasTeoriController;
use App\Http\Controllers\LaporanKehadiranController;
use App\Http\Controllers\DaftarYudisiumController;
use App\Http\Controllers\ELayananController;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// 🔓 Public Route
Route::get('/', function () {
    return view('welcome');
});

// 🔐 Protected Route (harus login)
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->name('dashboard');

    // Akademik
    Route::resource('krs', KRSController::class);
    Route::resource('khs', KHSController::class);

    // DHS (static view)
    Route::prefix('dhs')->name('dhs.')->group(function () {
        Route::view('/idn', 'dhs.idn')->name('idn');
        Route::view('/eng', 'dhs.eng')->name('eng');
    });

    // Layanan Akademik
    Route::resource('bebas-teori', BebasTeoriController::class);
    Route::resource('daftar-yudisium', DaftarYudisiumController::class);
    Route::resource('laporan-kehadiran', LaporanKehadiranController::class);
    Route::resource('e-layanan', ELayananController::class);
});

// Auth Routes (login, register, dll)
require __DIR__ . '/auth.php';
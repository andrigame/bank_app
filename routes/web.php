
<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\NasabahController;
use App\Http\Controllers\JenisRekeningController;

// Halaman utama diarahkan ke Dashboard Bank
Route::get('/', function () {
    return redirect()->route('dashboard');
});

// Dashboard Bank
Route::get('/dashboard', [DashboardController::class, 'index'])
    ->name('dashboard');

// Master Nasabah
Route::resource('nasabah', NasabahController::class);

// Master Jenis Rekening
Route::resource('jenis-rekening', JenisRekeningController::class);

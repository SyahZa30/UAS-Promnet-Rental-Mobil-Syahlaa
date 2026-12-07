<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\JenisKendaraanController;   


// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-mobil', [HomeController::class, 'katalogMobil'])->name('user.katalog-mobil');

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('mobil', MobilController::class);
    Route::resource('jenis-kendaraan', JenisKendaraanController::class)->except('show');
});

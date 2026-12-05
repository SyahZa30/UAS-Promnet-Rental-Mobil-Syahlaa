<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;


// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');

Route::get('/katalog-mobil', [HomeController::class, 'katalogMobil'])->name('user.katalog-mobil');

// ===== POV ADMIN ===== //
Route::get('/admin/dashboard', [DashboardController::class, 'index'])->name('admin.dashboard');

Route::get('/admin/data-mobil', [MobilController::class, 'index'])->name('admin.data-mobil');

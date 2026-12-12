<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\JenisKendaraanController; 
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookingController;  

// ===== POV USER ===== //
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda');
Route::get('/katalog-mobil', [HomeController::class, 'katalogMobil'])->name('user.katalog-mobil');

// === BAWAAN BREEZE === //
// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    return redirect()->route('user.beranda');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store');
    Route::get('/booking', [BookingController::class, 'userIndex'])->name('booking.user');
});

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('mobil', MobilController::class);
    Route::resource('jenis-kendaraan', JenisKendaraanController::class)->except('show');
    Route::get('/pesanan', [BookingController::class, 'adminIndex'])->name('pesanan.index');
    Route::patch('/pesanan/{id}/status', [BookingController::class, 'updateStatus'])->name('pesanan.updateStatus');
});

require __DIR__.'/auth.php';
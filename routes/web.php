<?php
 //Mengimpor seluruh class Controller serta Route dan Auth
use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MobilController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Admin\JenisKendaraanController; 
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\BookingController;  

// ===== POV USER ===== // 
Route::get('/', [HomeController::class, 'beranda'])->name('user.beranda'); //Saat pengunjung membuka alamat utama website maka ke method beranda di hoemcontroller, rute user beranda.
Route::get('/katalog-mobil', [HomeController::class, 'katalogMobil'])->name('user.katalog-mobil'); //Saat membuka /katalog-mobil, diarahkan ke method katalogMobil di HomeController dengan nama user.katalog-mobil

// === BAWAAN BREEZE === //
// ===== PENGARAH SETELAH LOGIN / REGISTER ===== //
Route::get('/dashboard', function () {
    if (Auth::user()->isAdmin()) {
        return redirect()->route('admin.dashboard'); //buat arahin klo admin maka ke admin dashboard
    }
    return redirect()->route('user.beranda'); //klo bukan maka ke user beranda
})->middleware(['auth', 'verified'])->name('dashboard'); //pengguna baru selesai Login atau Register

Route::middleware('auth')->group(function () { //rute wajib login
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update'); //halaman edit profil (GET), memperbarui data profil (PATCH), dan menghapus akun (DELETE)
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/booking', [BookingController::class, 'store'])->name('booking.store'); //Menerima pengiriman formulir pemesanan mobil (POST) dari pelanggan dan menyimpannya ke database lewat BookingController@store
    Route::get('/booking', [BookingController::class, 'userIndex'])->name('booking.user'); //Menampilkan halaman riwayat pesanan milik user yang sedang login lewat BookingController@userIndex
});

// ===== POV ADMIN ===== //
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {  //mengatur rute admin, Semua URL otomatis diawali /admin/, Semua nama rute otomatis diawali admin, double ganda pake auth diliat dulu role admin nya
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard'); //memanggil DashboardController@index
    Route::resource('mobil', MobilController::class); //otomatis membuat 7 rute CRUD sekaligus untuk data mobil
    Route::resource('jenis-kendaraan', JenisKendaraanController::class)->except('show'); //Membuat rute CRUD lengkap untuk jenis kendaraan, kecuali (except) halaman show, krn dat sederhana dan sudha di index
    Route::get('/pesanan', [BookingController::class, 'adminIndex'])->name('pesanan.index'); //RL /admin/pesanan untuk menampilkan semua pesanan pelanggan ke admin
    Route::patch('/pesanan/{id}/status', [BookingController::class, 'updateStatus'])->name('pesanan.updateStatus'); //URL berparameter {id} dengan metode PATCH untuk mengubah status pesanan (disetujui / ditolak)
});

require __DIR__.'/auth.php'; //memuat seluruh rute autentikasi dari file routes/auth.php ke dalam web.php
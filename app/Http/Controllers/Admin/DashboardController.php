<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; //impor class induk
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\JenisKendaraan;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index() //method agregat ::count() pada masing-masing model
{
    //untuk menghitung total baris data di tiap tabel secara efisien tanpa perlu menarik seluruh isinya ke memori
    $totalMobil = Mobil::count(); 
    $totalJenis = JenisKendaraan::count();
    $totalPesanan = Booking::count();
    return view('admin.dashboard', compact('totalMobil', 'totalJenis', 'totalPesanan')); //Mengirim ketiga variabel angka tersebut ke halaman dashboard.blade.php menggunakan fungsi bawaan PHP compact()
}
}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\JenisKendaraan;
use App\Models\Booking;

class DashboardController extends Controller
{
    public function index()
{
    $totalMobil = Mobil::count(); 
    $totalJenis = JenisKendaraan::count();
    $totalPesanan = Booking::count();
    return view('admin.dashboard', compact('totalMobil', 'totalJenis', 'totalPesanan'));
}
}

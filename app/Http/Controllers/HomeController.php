<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class HomeController extends Controller
{
    public function beranda()
{
    $mobils = Mobil::all(); //Mengambil seluruh data armada lewat Mobil::all()
    return view('user.home', compact('mobils')); //mengirimkan ke tampilan halaman utama pengunjung
}
public function katalogMobil()
{
    $mobils = Mobil::all(); //Mengambil seluruh daftar mobil lewat Mobil::all()
    return view('user.mobil.katalog', compact('mobils')); //mengirimkannya ke halaman katalog lengkap
}
}

<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class HomeController extends Controller
{
    public function beranda()
{
    $mobils = Mobil::all();
    return view('user.home', compact('mobils'));
}
public function katalogMobil()
{
    $mobils = Mobil::all();
    return view('user.mobil.katalog', compact('mobils'));
}
}

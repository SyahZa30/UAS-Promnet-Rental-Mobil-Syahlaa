<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Mobil;

class HomeController extends Controller
{
    public function beranda()
{
    return view('user.home');
}
public function katalogMobil()
{
    $mobils = Mobil::all();
    return view('user.mobil.katalog', compact('mobils'));
}
}

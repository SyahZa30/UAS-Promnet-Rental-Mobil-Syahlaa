<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;

class MobilController extends Controller
{
    public function index()
{
    $mobils = Mobil::all();
    return view('admin.data-mobil', compact('mobils'));
}
}

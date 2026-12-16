<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\JenisKendaraan;

class JenisKendaraanController extends Controller
{
    /**
     * Display a listing of the resource.
     */
   public function index()
    {
        // Eloquent untuk menghitung jumlah unit mobil yang terhubung di setiap kategori secara otomatis dan menyimpannya ke kolom virtual mobil_count
        $jenisKendaraan = JenisKendaraan::withCount('mobil')->orderBy('nama_jenis_kendaraan')->get(); ////Mengurutkan kategori berdasarkan abjad A–Z lalu mengambil seluruh datanya
 
        return view('admin.jenis-kendaraan.index', compact('jenisKendaraan')); //Mengirim koleksi $jenisKendaraan ke tampilan admin.jenis-kendaraan.index
    }

    
    public function create()
    {
        $jenisKendaraan = new JenisKendaraan(); //Membuat objek kosong JenisKendaraan sebelum dikirim ke halaman create
 
        return view('admin.jenis-kendaraan.create', compact('jenisKendaraan')); //agar file parsial _form.blade.php tidak mengalami error saat membaca properti $jenisKendaraan->nama_jenis_kendaraan
    }


    public function store(Request $request)
    {
        JenisKendaraan::create($this->validasi($request)); //validasi input lewat $this->validasi($request) lalu langsung menyimpannya sebagai baris baru ke database lewat JenisKendaraan::create(...)
 
        return redirect()->route('admin.jenis-kendaraan.index')
            ->with('success', 'Jenis Kendaraan berhasil ditambahkan.');
    }

   
    public function edit(JenisKendaraan $jenisKendaraan)
    {
        return view('admin.jenis-kendaraan.edit', compact('jenisKendaraan')); //otomatis mencari data kategori di database sesuai ID pada URL lalu mengirimkannya ke view edit
    }


    public function update(Request $request, JenisKendaraan $jenisKendaraan)
    {
        $jenisKendaraan->update($this->validasi($request)); //validasi input terbaru,$jenisKendaraan->update(...), lalu mengalihkan ke halaman index dengan pesan sukses
 
        return redirect()->route('admin.jenis-kendaraan.index')
            ->with('success', 'Jenis Kendaraan berhasil diperbarui.');
    }

    
    public function destroy(JenisKendaraan $jenisKendaraan)
    {
        $jenisKendaraan->delete();   // mobil pada jenis kendaraan ini ikut terhapus (cascade)
 
        return redirect()->route('admin.jenis-kendaraan.index')
            ->with('success', 'Jenis Kendaraan "' . $jenisKendaraan->nama_jenis_kendaraan . '" berhasil dihapus.');
    }


    private function validasi(Request $request): array
    {
        return $request->validate([  //agar aturan validasi tidak ditulis dua kali di store() dan update()
            'nama_jenis_kendaraan' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama_jenis_kendaraan' => 'Nama jenis kendaraan',
        ]);
    }

}

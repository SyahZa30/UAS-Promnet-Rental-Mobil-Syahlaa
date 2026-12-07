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
        // withCount menambah kolom buku_count (jumlah buku per kategori)
        $jenisKendaraan = JenisKendaraan::withCount('mobil')->orderBy('nama_jenis_kendaraan')->get();
 
        return view('admin.jenis-kendaraan.index', compact('jenisKendaraan'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $jenisKendaraan = new JenisKendaraan();
 
        return view('admin.jenis-kendaraan.create', compact('jenisKendaraan'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        JenisKendaraan::create($this->validasi($request));
 
        return redirect()->route('admin.jenis-kendaraan.index')
            ->with('success', 'Jenis Kendaraan berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function edit(JenisKendaraan $jenisKendaraan)
    {
        return view('admin.jenis-kendaraan.edit', compact('jenisKendaraan'));
    }


    /**
     * Show the form for editing the specified resource.
     */
    public function update(Request $request, JenisKendaraan $jenisKendaraan)
    {
        $jenisKendaraan->update($this->validasi($request));
 
        return redirect()->route('admin.jenis-kendaraan.index')
            ->with('success', 'Jenis Kendaraan berhasil diperbarui.');
    }

    /**
     * Update the specified resource in storage.
     */
    public function destroy(JenisKendaraan $jenisKendaraan)
    {
        $jenisKendaraan->delete();   // mobil pada jenis kendaraan ini ikut terhapus (cascade)
 
        return redirect()->route('admin.jenis-kendaraan.index')
            ->with('success', 'Jenis Kendaraan "' . $jenisKendaraan->nama_jenis_kendaraan . '" berhasil dihapus.');
    }


    /**
     * Remove the specified resource from storage.
     */
    private function validasi(Request $request): array
    {
        return $request->validate([
            'nama_jenis_kendaraan' => 'required|string|max:100',
        ], [
            'required' => ':attribute wajib diisi.',
            'max'      => ':attribute terlalu panjang.',
        ], [
            'nama_jenis_kendaraan' => 'Nama jenis kendaraan',
        ]);
    }

}

<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\JenisKendaraan;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $mobils = Mobil::with('jenisKendaraan')
        ->when($request->q, fn ($query, $cari) => $query->where('nama_mobil', 'like', "%{$cari}%"))
        ->orderBy('nama_mobil')
        ->paginate(10)
        ->withQueryString();
 
    return view('admin.data-mobil', compact('mobils'));
    }
    public function create()
    {
        $jenisKendaraans = JenisKendaraan::all();
        $mobil = new Mobil();
        return view('admin.mobil.create', compact('mobil', 'jenisKendaraans'));
    }
 
    public function store(Request $request)
    {
        $data = $this->validasi($request);
        if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
    }

        Mobil::create($data);
 
    return redirect()->route('admin.mobil.index')
        ->with('success', 'Mobil berhasil ditambahkan.');
    }
     private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama_mobil' => 'required|string|max:100',
            'jenis_kendaraan_id' => 'required|exists:jenis_kendaraan,id',
            'tahun_keluaran' => 'required|integer|min:1900|max: 2026',
            'transmisi' => 'required|in:manual,matic',
            'kapasitas_penumpang' => 'required|integer|min:1',
            'harga_lepas_kunci' => 'required|integer|min:0',
            'harga_dengan_sopir' => 'required|integer|min:0',
            'harga_all_in' => 'required|integer|min:0',
            'harga_lk_luar_kota' => 'nullable|integer|min:0',
            'harga_ds_luar_kota' => 'nullable|integer|min:0',
            'harga_ai_luar_kota' => 'nullable|integer|min:0',
            'harga_lk_luar_pulau' => 'nullable|integer|min:0',
            'harga_ds_luar_pulau' => 'nullable|integer|min:0',
            'harga_ai_luar_pulau' => 'nullable|integer|min:0',
            'stok' => 'required|integer|min:0',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
        ]);
            // File cover diproses terpisah (lihat store dan update)
    unset($data['gambar']);
 
    return $data;

    }
 
    public function show(Mobil $mobil)
    {
        // diisi pada Langkah 10
        return view('admin.mobil.show', compact('mobil'));
    }
 
    public function edit(Mobil $mobil)
    {
            $jenisKendaraans = JenisKendaraan::orderBy('nama_jenis_kendaraan')->get();
 
        return view('admin.mobil.edit', compact('mobil', 'jenisKendaraans'));

    }
 
    public function update(Request $request, Mobil $mobil)
    {
            $data = $this->validasi($request);
            if ($request->hasFile('gambar')) {
        $this->hapusGambar($mobil);   // buang file lama
        $data['gambar'] = $request->file('gambar')->store('gambar', 'public');
        }
        $mobil->update($data);
 
        return redirect()->route('admin.mobil.index')
        ->with('success', 'Data mobil berhasil diperbarui.');

    }
 
    public function destroy(Mobil $mobil)
    {
        //langkah 9
        $this->hapusGambar($mobil);
        $mobil->delete();
 
    return redirect()->route('admin.mobil.index')
        ->with('success', 'Mobil "' . $mobil->nama_mobil . '" berhasil dihapus.');

    }
    private function hapusGambar(Mobil $mobil): void
    {
    // Hanya hapus file hasil upload, jangan hapus aset template (course/...)
    if ($mobil->gambar && ! str_starts_with($mobil->gambar, 'car-')) {
        Storage::disk('public')->delete($mobil->gambar);
    }
    }
}
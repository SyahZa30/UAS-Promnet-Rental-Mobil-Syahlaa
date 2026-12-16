<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller; //untuk mengelola penghapusan file gambar fisik di disk penyimpanan
use Illuminate\Http\Request;
use App\Models\Mobil;
use App\Models\JenisKendaraan;
use Illuminate\Support\Facades\Storage;

class MobilController extends Controller
{
    public function index(Request $request)
    {
        $mobils = Mobil::with('jenisKendaraan') //mengambil data relasi kategori kendaraan sekaligus di awal untuk mencegah masalah performa N+1 Query saat menampilkan daftar mobil di tabel
        ->when($request->q, fn ($query, $cari) => $query->where('nama_mobil', 'like', "%{$cari}%")) //Pencarian kondisional; jika kotak cari diisi
        ->orderBy('nama_mobil') //Mengurutkan nama mobil A–Z, membagi tampilan menjadi 10 data per halaman
        ->paginate(10)
        ->withQueryString(); //menjaga agar kata kunci pencarian ?q=... di URL tidak hilang saat admin berpindah ke halaman 2 atau 3
 
    return view('admin.data-mobil', compact('mobils')); 
    }
    public function create()
    {
        $jenisKendaraans = JenisKendaraan::all(); //Mengambil seluruh JenisKendaraan::all() untuk isi dropdown pilihan kategori
        $mobil = new Mobil(); //membuat objek kosong
        return view('admin.mobil.create', compact('mobil', 'jenisKendaraans')); //mengirim keduanya ke admin.mobil.create
    }
 
    public function store(Request $request)
    {
        $data = $this->validasi($request); //Memvalidasi input lewat rikues
        if ($request->hasFile('gambar')) {
        $data['gambar'] = $request->file('gambar')->store('gambar', 'public'); //file disimpan ke folder storage/app/public/gambar lewat ->store('gambar', 'public') dan alamat path-nya dimasukkan ke $data['gambar']
    }

        Mobil::create($data); //Menyimpan data mobil ke database (Mobil::create($data)
 
    return redirect()->route('admin.mobil.index')
        ->with('success', 'Mobil berhasil ditambahkan.'); //kembali ke halaman daftar mobil dengan notifikasi sukses
    }
     private function validasi(Request $request): array
    {
        $data = $request->validate([
            'nama_mobil' => 'required|string|max:100',
            'jenis_kendaraan_id' => 'required|exists:jenis_kendaraan,id', //emakai aturan exists:jenis_kendaraan,id untuk menjamin ID kategori benar-benar terdaftar di tabel jenis_kendaraan
            'tahun_keluaran' => 'required|integer|min:1900|max: 2026',
            'transmisi' => 'required|in:manual,matic', //memakai in:manual,matic agar nilainya hanya boleh salah satu dari dua pilihan tersebut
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
    unset($data['gambar']); //Menghapus elemen 'gambar' dari array hasil validasi mentah
 
    return $data;

    }
 
    public function show(Mobil $mobil)
    {
        // diisi pada Langkah 10
        return view('admin.mobil.show', compact('mobil')); //memanfaatkan route untuk mengirim detail satu unit $mobil ke tampilan admin.mobil.show
    }
 
    public function edit(Mobil $mobil)
    {
            $jenisKendaraans = JenisKendaraan::orderBy('nama_jenis_kendaraan')->get(); //Mengambil daftar JenisKendaraan terurut abjad dan mengirimnya bersama data $mobil yang akan diubah ke admin.mobil.edit
 
        return view('admin.mobil.edit', compact('mobil', 'jenisKendaraans'));

    }
 
    public function update(Request $request, Mobil $mobil)
    {
            $data = $this->validasi($request); //validasi input baru kemudian admin mengunggah foto pengganti (hasFile('gambar')), sistem memanggil $this->hapusGambar($mobil) untuk menghapus foto lama terlebih dahulu sebelum menyimpan foto baru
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
        $this->hapusGambar($mobil); //Menghapus file gambar fisik
        $mobil->delete(); //menghapus baris datanya di database lewat $mobil->delete()
 
    return redirect()->route('admin.mobil.index')
        ->with('success', 'Mobil "' . $mobil->nama_mobil . '" berhasil dihapus.');

    }
    private function hapusGambar(Mobil $mobil): void
    {
    // Mengecek apakah kolom gambar terisi dan tidak diawali teks 'car-'
    if ($mobil->gambar && ! str_starts_with($mobil->gambar, 'car-')) {
        Storage::disk('public')->delete($mobil->gambar);
    }
    }
}
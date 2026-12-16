<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use App\Models\Booking;
use App\Models\Mobil;
use Carbon\Carbon;

class BookingController extends Controller
{
    //
   public function store (Request $request) 
    {
        $request->validate(['mobil_id'=>['required', 'exists:mobil,id'], //Wajib ada dan ID-nya
        'paket_layanan'=>['required', 'in:harga_lepas_kunci,harga_dengan_sopir,harga_all_in,harga_lk_luar_kota,harga_ds_luar_kota,harga_ai_luar_kota,harga_lk_luar_pulau,harga_ds_luar_pulau,harga_ai_luar_pulau'], //Wajib diisi dan nilainya dibatasi hanya boleh salah satu dari 9
        'tanggal_mulai'=>['required', 'date'], //Wajib berformat tanggal valid
        'tanggal_selesai'=>['required', 'date', 'after_or_equal:tanggal_mulai'], //pelanggan tidak bisa memilih tanggal kembali sebelum tanggal berangkat
        'lokasi_jemput'=>['nullable', 'string'], //Bersifat opsional
        'lokasi_antar'=>['nullable', 'string'],
        'jam_mulai'=>['nullable', 'string'], //Bersifat opsional
        'jam_selesai'=>['nullable', 'string']]);
            //untuk Mengambil data mobil yang dipesan
            $mobil = Mobil::findOrFail($request->mobil_id);
            // Hitung jumlah hari sewa dengan variabel $hari
            $hari = max(1, Carbon::parse($request->tanggal_mulai)->diffInDays(Carbon::parse($request->tanggal_selesai))); 
            // $totalHarga untuk mengecek apakah kolom tarif paket yang dipilih pada mobil tersebut bernilai kosong/nol
            if (!$mobil->{$request->paket_layanan}){
            return back()->withErrors(['paket_layanan' => 'Paket layanan ini tidak tersedia untuk mobil yang dipilih!'])->withInput();
            }
            $totalHarga = $hari * $mobil->{$request->paket_layanan}; //Hitung total biaya ke variabel
            //panggil tabel bookings
            $bookings = Booking::create(['user_id'=>Auth::id(), //menyimpan transaksi baru ke tabel bookings
            'mobil_id'=>$request->mobil_id,
            'lokasi_jemput'=>$request->lokasi_jemput,
            'lokasi_antar'=>$request->lokasi_antar,
            'paket_layanan'=>$request->paket_layanan,
            'tanggal_mulai'=>$request->tanggal_mulai,
            'tanggal_selesai'=>$request->tanggal_selesai,
            'jam_mulai'=>$request->jam_mulai,
            'jam_selesai'=>$request->jam_selesai,
            'total_harga'=>$totalHarga,
            'status'=>'pending']);

            return redirect()->route('booking.user')->with('success', 'Pesanan berhasil dikirim, tunggu ya!'); //Mengalihkan pelanggan ke halaman riwayat pesanannya dan note wait
    }

    public function userIndex()
    {
        $bookings = Booking::with('mobil')->where('user_id', Auth::id())->latest()->get(); //Mengambil data pesanan khusus milik pengguna yang sedang login
        return view('user.pesanan', compact('bookings')); //dan lgsg mengurutkannya dari transaksi terbaru jika sudah selsai booking
    
    }

    public function adminIndex(Request $request)
    {
        $bookings = Booking::with(['user', 'mobil'])->when($request->search, function ($query, $search) {$query->where(function ($q) use ($search){$q->whereHas('user', function ($u) use ($search) { $u->where('name', 'like', "%{$search}%"); }); //mencari data berdasarkan nama pengguna yang berhubungan dengan data booking
        $q->orWhereHas('mobil', function ($m) use ($search) { $m->where('nama_mobil', 'like', "%{$search}%"); }); //mencari data booking berdasarkan nama mobil yang memiliki kata kunci pencarian
        $q->orWhere('status', 'like', "%{$search}%");});})->latest()->get();  //encari data booking berdasarkan nama pengguna yang melakukan pemesanan
        return view('admin.pesanan.index', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => ['required', 'in:pending,disetujui,selesai,ditolak']]); //validasi bahwa status baru wajib termasuk dalam daftar whitelist
        $booking = Booking::findOrFail($id); //Mencari data booking berdasarkan $id
        $booking->update(['status' => $request->status]); //memperbarui kolom status
        return back()->with('success', 'HIHUU! Status pesanan berhasil diperbarui!');
    }   
}

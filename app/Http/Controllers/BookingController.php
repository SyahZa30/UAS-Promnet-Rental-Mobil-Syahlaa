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
        $request->validate(['mobil_id'=>['required', 'exists:mobil,id'],
        'paket_layanan'=>['required', 'in:harga_lepas_kunci,harga_dengan_sopir,harga_all_in,harga_lk_luar_kota,harga_ds_luar_kota,harga_ai_luar_kota,harga_lk_luar_pulau,harga_ds_luar_pulau,harga_ai_luar_pulau'],
        'tanggal_mulai'=>['required', 'date'],
        'tanggal_selesai'=>['required', 'date', 'after_or_equal:tanggal_mulai'],
        'lokasi_jemput'=>['nullable', 'string'],
        'lokasi_antar'=>['nullable', 'string'],
        'jam_mulai'=>['nullable', 'string'],
        'jam_selesai'=>['nullable', 'string']]);
            //untuk menyimpan hasil perkalian
            $mobil = Mobil::findOrFail($request->mobil_id);
            // Hitung jumlah hari sewa dengan variabel $hari
            $hari = max(1, Carbon::parse($request->tanggal_mulai)->diffInDays(Carbon::parse($request->tanggal_selesai))); 
            //Hitung total biaya ke variabel $totalHarga
            if (!$mobil->{$request->paket_layanan}){
            return back()->withErrors(['paket_layanan' => 'Paket layanan ini tidak tersedia untuk mobil yang dipilih!'])->withInput();
            }
            $totalHarga = $hari * $mobil->{$request->paket_layanan};
            //panggil tabel bookings
            $bookings = Booking::create(['user_id'=>Auth::id(),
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

            return redirect()->route('booking.user')->with('success', 'Pesanan berhasil dikirim, tunggu ya!');
    }

    public function userIndex()
    {
        $bookings = Booking::with('mobil')->where('user_id', Auth::id())->latest()->get();
        return view('user.pesanan', compact('bookings'));
    
    }

    public function adminIndex(Request $request)
    {
        $bookings = Booking::with(['user', 'mobil'])->when($request->search, function ($query, $search) {$query->where(function ($q) use ($search){$q->whereHas('user', function ($u) use ($search) { $u->where('name', 'like', "%{$search}%"); });
        $q->orWhereHas('mobil', function ($m) use ($search) { $m->where('nama_mobil', 'like', "%{$search}%"); });
        $q->orWhere('status', 'like', "%{$search}%");});})->latest()->get();
        return view('admin.pesanan.index', compact('bookings'));
    }

    public function updateStatus(Request $request, $id)
    {
        $request->validate(['status' => ['required', 'in:pending,disetujui,selesai,ditolak']]);
        $booking = Booking::findOrFail($id);
        $booking->update(['status' => $request->status]);
        return back()->with('success', 'HIHUU! Status pesanan berhasil diperbarui!');
    }   
}

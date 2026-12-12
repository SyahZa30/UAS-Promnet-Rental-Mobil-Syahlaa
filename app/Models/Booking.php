<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Booking extends Model
{
    //
    protected $fillable = [ 
        'user_id',
        'mobil_id',
        'lokasi_jemput',
        'lokasi_antar',
        'paket_layanan',
        'tanggal_mulai',
        'tanggal_selesai',
        'jam_mulai',
        'jam_selesai',
        'total_harga',
        'status'

    ];

    //metode relasi user
    public function user()
    {
        return $this->belongsTo(User::class); //agar data akun pemesan (nama & email) bisa langsung dipanggil di dashboard admin
    }
    //metode relasi mobil
    public function mobil()
    {
        return $this->belongsTo(Mobil::class); //agar detail mobil yang disewa bisa langsung ditampilkan
    }
}

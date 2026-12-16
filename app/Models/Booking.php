<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model; //impor class induk

class Booking extends Model ////deklarasi booking, maka tidak mendefiniskan $table, maka diarahkan ke jamak bookings
{
    //keamanan untuk kolom-kolom yang diizinkan diisi secara massal lewat Booking::create(...), sehingga mencegah orang luar menyisipkan kolom liar melalui formulir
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

    //metode relasi user relasi Many-to-One ke model user
    public function user()
    {
        return $this->belongsTo(User::class); //agar data akun pemesan (nama & email) bisa langsung dipanggil di dashboard admin
    }
    //metode relasi mobil belongsTo ke model Mobil
    public function mobil() 
    {
        return $this->belongsTo(Mobil::class); //agar detail mobil yang disewa bisa langsung ditampilkan
    }
}

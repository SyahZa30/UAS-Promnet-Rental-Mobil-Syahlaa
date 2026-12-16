<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKendaraan extends Model
{
    protected $table = 'jenis_kendaraan'; //Eloquent selalu mencari nama tabel versi jamak maka dari itu bais ini sgt penting

    protected $fillable = ['nama_jenis_kendaraan']; //mengizinkan kolom nama_jenis_kendaraan untuk disimpan atau diperbarui secara massal melalui form admin

    public function mobil() //Mendefinisikan relasi One-to-Many ke model Mobil melalui kunci asing jenis_kendaraan_id
    {
        return $this->hasMany(Mobil::class, 'jenis_kendaraan_id');
    }
}

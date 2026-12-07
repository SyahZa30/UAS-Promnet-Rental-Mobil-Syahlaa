<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Mobil extends Model

{
    use HasFactory;
    protected $table = 'mobil';

    protected $fillable = [
        'jenis_kendaraan_id',
        'nama_mobil',
        'transmisi',
        'kapasitas_penumpang',
        'tahun_keluaran',
        'harga_lepas_kunci',
        'harga_dengan_sopir',
        'harga_all_in',
        'harga_lk_luar_kota',
        'harga_ds_luar_kota',
        'harga_ai_luar_kota',
        'harga_lk_luar_pulau',
        'harga_ds_luar_pulau',
        'harga_ai_luar_pulau',
        'stok',
        'gambar'
    ];

    public function jenisKendaraan()
    {
        return $this->belongsTo(JenisKendaraan::class, 'jenis_kendaraan_id');
    }
    public function getGambarUrlAttribute(): string
    {
        if (! $this->gambar) {
            return asset('assetsUser/img/car-1.png');   // gambar bawaan
        }
 
        return str_starts_with($this->gambar, 'car-')
            ? asset('assetsUser/img/' . $this->gambar)       // aset template
            : asset('storage/' . $this->gambar);             // hasil upload
    }
}



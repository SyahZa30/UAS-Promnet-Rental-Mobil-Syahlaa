<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class JenisKendaraan extends Model
{
    protected $table = 'jenis_kendaraan';

    protected $fillable = ['nama_jenis_kendaraan'];

    public function mobil()
    {
        return $this->hasMany(Mobil::class, 'jenis_kendaraan_id');
    }
}

<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory; //mendukung sistem autentikasi login, sesi, dan guard bawaan Laravel
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable 
{

    use HasFactory, Notifiable;

    protected $fillable = [ //endaftarkan kolom name, email, password, dan role agar nilai peran pengguna (admin atau user) bisa disimpan ke tabel users
        'name',
        'email',
        'password',
        'role',
    ];

    
    protected $hidden = [  //nyembunyikan kolom password dan remember_token secara otomatis apabila data user diubah ke bentuk array atau JSON, agar tidak bisa dilihat nnti nya oleh pengelola
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array 
    {
        return [
            'email_verified_at' => 'datetime', //mengubah string waktu menjadi objek tanggal Carbon
            'password' => 'hashed', //setiap pengisian password otomatis di-hash (dienkripsi satu arah) oleh Laravel
        ]; 
    }
    
    public function isAdmin(): bool //bantuan buatan sendiri yang membandingkan secara identik (===) apakah $this->role bernilai 'admin', lalu mengembalikan true atau false
    {
        return $this->role === 'admin';
    }
}

<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Mobil;

class MobilSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Mobil::create([
            'jenis_kendaraan_id' => 4,
            'nama_mobil' => 'Avanza',
            'transmisi' => 'manual',
            'kapasitas_penumpang' => 5,
            'tahun_keluaran' => 2025,
            'harga_lepas_kunci' => 350000,
            'harga_dengan_sopir' => 650000,
            'harga_all_in' => 900000,
            'harga_lk_luar_kota' => 400000,
            'harga_ds_luar_kota' => 700000,
            'harga_ai_luar_kota' => 1000000,
            'harga_lk_luar_pulau' => 500000,
            'harga_ds_luar_pulau' => 800000,
            'harga_ai_luar_pulau' => 1300000,
            'stok' => 4,
            'gambar' => null,
        ]);
        Mobil::create([
            'jenis_kendaraan_id' => 4,
            'nama_mobil' => 'Innova Reborn',
            'transmisi' => 'matic',
            'kapasitas_penumpang' => 7,
            'tahun_keluaran' => 2026,
            'harga_lepas_kunci' => 500000,
            'harga_dengan_sopir' => 800000,
            'harga_all_in' => 1200000,
            'harga_lk_luar_kota' => null,
            'harga_ds_luar_kota' => 1000000,
            'harga_ai_luar_kota' => 1300000,
            'harga_lk_luar_pulau' => null,
            'harga_ds_luar_pulau' => 1500000,
            'harga_ai_luar_pulau' => 1900000,
            'stok' => 3,
            'gambar' => null,
        ]);
        Mobil::create([
            'jenis_kendaraan_id' => 2,
            'nama_mobil' => 'Fortuner',
            'transmisi' => 'matic',
            'kapasitas_penumpang' => 7,
            'tahun_keluaran' => 2025,
            'harga_lepas_kunci' => 700000,
            'harga_dengan_sopir' => 1000000,
            'harga_all_in' => 1500000,
            'harga_lk_luar_kota' => null,
            'harga_ds_luar_kota' => 1200000,
            'harga_ai_luar_kota' => 1600000,
            'harga_lk_luar_pulau' => null,
            'harga_ds_luar_pulau' => 1500000,
            'harga_ai_luar_pulau' => 1900000,
            'stok' => 2,
            'gambar' => null,
        ]);
        Mobil::create([
            'jenis_kendaraan_id' => 2,
            'nama_mobil' => 'Pajero Sport',
            'transmisi' => 'matic',
            'kapasitas_penumpang' => 7,
            'tahun_keluaran' => 2025,
            'harga_lepas_kunci' => 700000,
            'harga_dengan_sopir' => 1000000,
            'harga_all_in' => 1500000,
            'harga_lk_luar_kota' => null,
            'harga_ds_luar_kota' => 1200000,
            'harga_ai_luar_kota' => 1600000,
            'harga_lk_luar_pulau' => null,
            'harga_ds_luar_pulau' => 1500000,
            'harga_ai_luar_pulau' => 1900000,
            'stok' => 2,
            'gambar' => null,
        ]);
        Mobil::create([
            'jenis_kendaraan_id' => 1,
            'nama_mobil' => 'Alphard',
            'transmisi' => 'matic',
            'kapasitas_penumpang' => 5,
            'tahun_keluaran' => 2025,
            'harga_lepas_kunci' => 2300000,
            'harga_dengan_sopir' => 2500000,
            'harga_all_in' => 3000000,
            'harga_lk_luar_kota' => null,
            'harga_ds_luar_kota' => 2700000,
            'harga_ai_luar_kota' => 3200000,
            'harga_lk_luar_pulau' => null,
            'harga_ds_luar_pulau' => 2800000,
            'harga_ai_luar_pulau' => 3500000,
            'stok' => 1,
            'gambar' => null,
        ]);
        Mobil::create([
            'jenis_kendaraan_id' => 5,
            'nama_mobil' => 'hiace Premio',
            'transmisi' => 'manual',
            'kapasitas_penumpang' => 12,
            'tahun_keluaran' => 2026,
            'harga_lepas_kunci' => 1300000,
            'harga_dengan_sopir' => 1800000,
            'harga_all_in' => 2300000,
            'harga_lk_luar_kota' => null,
            'harga_ds_luar_kota' => 2000000,
            'harga_ai_luar_kota' => 2500000,
            'harga_lk_luar_pulau' => null,
            'harga_ds_luar_pulau' => 2300000,
            'harga_ai_luar_pulau' => 3200000,
            'stok' => 2,
            'gambar' => null,
        ]);
        Mobil::factory(9)->create();
    }
}

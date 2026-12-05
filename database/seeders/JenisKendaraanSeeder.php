<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class JenisKendaraanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $jenisKendaraan = [
            ['nama_jenis_kendaraan' => 'Luxury Car'],
            ['nama_jenis_kendaraan' => 'SUV'],
            ['nama_jenis_kendaraan' => 'City Car'],
            ['nama_jenis_kendaraan' => 'MPV Keluarga'],
            ['nama_jenis_kendaraan' => 'Minibus Pariwisata'],
        
        ];

        foreach ($jenisKendaraan as $data) {
            \App\Models\JenisKendaraan::create($data);
        }
    }
}

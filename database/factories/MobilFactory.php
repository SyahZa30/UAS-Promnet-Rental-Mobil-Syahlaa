<?php

namespace Database\Factories;

use App\Models\Mobil;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Mobil>
 */
class MobilFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'jenis_kendaraan_id' => $this->faker->numberBetween(1, 5),
            'nama_mobil' => $this->faker->randomElement(['Avanza', 'Innova Reborn', 'Innova Zenix', 'Yaris', 'Camry', 'Fortuner', 'Pajero Sport', 'Xpander', 'Brio', 'Jazz', 'HR-V', 'CR-V', 'Alphard', 'Hiace Premio', 'Hiace Commuter', 'elf long', 'Xenia','Rush']),
            'transmisi' => $this->faker->randomElement(['manual', 'matic']),
            'kapasitas_penumpang' => $this->faker->numberBetween(2, 7),
            'tahun_keluaran' => $this->faker->numberBetween(2019, 2026),
            'harga_lepas_kunci' => $this->faker->numberBetween(300000, 1500000),
            'harga_dengan_sopir' => $this->faker->numberBetween(500000, 2000000),
            'harga_all_in' => $this->faker->numberBetween(1000000, 3000000),
            'harga_lk_luar_kota' => $this->faker->numberBetween(1000000, 3000000),
            'harga_ds_luar_kota' => $this->faker->numberBetween(1000000, 3000000),
            'harga_ai_luar_kota' => $this->faker->numberBetween(1000000, 3000000),
            'harga_lk_luar_pulau' => $this->faker->numberBetween(1000000, 3000000),
            'harga_ds_luar_pulau' => $this->faker->numberBetween(1000000, 3000000),
            'harga_ai_luar_pulau' => $this->faker->numberBetween(1000000, 3000000),
            'stok' => $this->faker->numberBetween(0, 10),
            'gambar' => null,
        ];
    }
}

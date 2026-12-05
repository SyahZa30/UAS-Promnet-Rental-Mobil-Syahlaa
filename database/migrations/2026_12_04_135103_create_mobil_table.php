<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('mobil', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_kendaraan_id')
            ->constrained('jenis_kendaraan')
            ->cascadeOnDelete();


            $table->string('nama_mobil', 100);
            $table->enum('transmisi', ['manual', 'matic']);
            $table->unsignedInteger('kapasitas_penumpang');
            $table->year('tahun_keluaran');
            $table->unsignedInteger('harga_lepas_kunci');
            $table->unsignedInteger('harga_dengan_sopir');
            $table->unsignedInteger('harga_all_in');
            $table->unsignedInteger('harga_lk_luar_kota')->nullable();
            $table->unsignedInteger('harga_ds_luar_kota')->nullable();
            $table->unsignedInteger('harga_ai_luar_kota')->nullable();
            $table->unsignedInteger('harga_lk_luar_pulau')->nullable();
            $table->unsignedInteger('harga_ds_luar_pulau')->nullable();
            $table->unsignedInteger('harga_ai_luar_pulau')->nullable();
            $table->unsignedInteger('stok')->default(0);
            $table->string('gambar')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mobil');
    }
};

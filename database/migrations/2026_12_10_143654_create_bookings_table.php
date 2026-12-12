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
        Schema::create('bookings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('mobil_id')->constrained('mobil')->onDelete('cascade');
            $table->string('lokasi_jemput')->nullable();
            $table->string('lokasi_antar')->nullable();
            $table->string('paket_layanan'); 
            $table->date('tanggal_mulai');
            $table->date('tanggal_selesai');
            $table->string('jam_mulai')->nullable();
            $table->string('jam_selesai')->nullable();
            $table->integer('total_harga');
            $table->enum('status', ['pending', 'disetujui', 'selesai', 'ditolak'])->default('pending');
             $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookings');
    }
};

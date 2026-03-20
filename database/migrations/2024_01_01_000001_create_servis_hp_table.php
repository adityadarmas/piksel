<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('servis_hp', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_tiket')->unique(); // Nomor unik untuk tracking
            $table->string('nama_pelanggan');
            $table->string('no_hp_pelanggan');
            $table->string('merk_hp');
            $table->string('model_hp');
            $table->string('warna_hp')->nullable();
            $table->text('keluhan');
            $table->text('catatan_teknisi')->nullable();
            $table->enum('status', ['diterima', 'proses', 'selesai'])->default('diterima');
            $table->decimal('estimasi_biaya', 10, 2)->nullable();
            $table->decimal('biaya_final', 10, 2)->nullable();
            $table->foreignId('user_layanan_id')->constrained('users');
            $table->foreignId('user_teknisi_id')->nullable()->constrained('users');
            $table->timestamp('tanggal_masuk')->useCurrent();
            $table->timestamp('tanggal_selesai')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('servis_hp');
    }
};

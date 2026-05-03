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
        Schema::table('riwayat_status', function (Blueprint $table) {
            $table->enum('status', [
                'diterima',
                'proses',
                'selesai',
                'antri', 
                'proses_cek', 
                'proses_perbaikan', 
                'selesai_ambil', 
                'selesai_belum_ambil', 
                'cancel_ambil', 
                'cancel_belum_ambil'
            ])->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('riwayat_status', function (Blueprint $table) {
            $table->enum('status', [
                'diterima',
                'proses',
                'selesai',
                'antri', 
                'proses_cek', 
                'proses_perbaikan', 
                'selesai_ambil', 
                'selesai_belum_ambil', 
                'cancel_ambil', 
                'cancel_belum_ambil'
            ])->change();
        });
    }
};

<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    DB::statement("ALTER TABLE servis_hp MODIFY COLUMN status ENUM(
        'diterima',
        'antri',
        'proses_cek',
        'proses_perbaikan',
        'proses',
        'selesai',
        'selesai_ambil',
        'selesai_belum_ambil',
        'cancel_ambil',
        'cancel_belum_ambil'
    ) NOT NULL DEFAULT 'diterima'");
}

    public function down(): void
    {
        DB::statement("ALTER TABLE servis_hp MODIFY COLUMN status ENUM(
            'diterima','proses','selesai'
        ) NOT NULL DEFAULT 'diterima'");
    }
};

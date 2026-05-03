<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servis_hp', function (Blueprint $table) {
            // Pelanggan
            $table->string('alamat')->nullable()->after('no_hp_pelanggan');

            // HP Detail
            $table->string('imei_sn')->nullable()->after('model_hp');

            // Kelengkapan (JSON array)
            $table->json('kelengkapan')->nullable()->after('imei_sn');
            $table->string('kelengkapan_lain')->nullable()->after('kelengkapan');

            // Riwayat kerusakan (JSON array)
            $table->json('riwayat_kerusakan')->nullable()->after('keluhan');
            $table->string('riwayat_kerusakan_lain')->nullable()->after('riwayat_kerusakan');

            // Sandi & biaya
            $table->string('sandi_layar')->nullable()->after('riwayat_kerusakan_lain');
            $table->string('garansi')->nullable()->after('estimasi_biaya');

            // Kondisi HP sebelum servis (JSON: key=>normal/abnormal)
            $table->json('kondisi_hp')->nullable()->after('garansi');

            // Catatan umum
            $table->text('catatan')->nullable()->after('kondisi_hp');

            // Teknisi yang ditugaskan (bisa multiple, JSON array of user ids)
            $table->json('teknisi_ids')->nullable()->after('user_teknisi_id');
        });
    }

    public function down(): void
    {
        Schema::table('servis_hp', function (Blueprint $table) {
            $table->dropColumn([
                'alamat', 'imei_sn', 'kelengkapan', 'kelengkapan_lain',
                'riwayat_kerusakan', 'riwayat_kerusakan_lain',
                'sandi_layar', 'garansi', 'kondisi_hp', 'catatan', 'teknisi_ids',
            ]);
        });
    }
};

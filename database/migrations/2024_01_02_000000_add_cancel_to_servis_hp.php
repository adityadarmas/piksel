<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('servis_hp', function (Blueprint $table) {
            $table->boolean('dibatalkan')->default(false)->after('status');
            $table->text('alasan_batal')->nullable()->after('dibatalkan');
            $table->timestamp('tanggal_batal')->nullable()->after('alasan_batal');
        });
    }

    public function down(): void
    {
        Schema::table('servis_hp', function (Blueprint $table) {
            $table->dropColumn(['dibatalkan', 'alasan_batal', 'tanggal_batal']);
        });
    }
};

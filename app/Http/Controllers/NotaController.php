<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;

class NotaController extends Controller
{
    /**
     * Satu halaman nota yang diakses oleh layanan maupun teknisi.
     * View tunggal: resources/views/nota/servis.blade.php
     */
    public function show(ServisHp $servis)
    {
        $servis->load('userLayanan', 'userTeknisi', 'riwayatStatus');
        return view('nota.servis', compact('servis'));
    }

    public function showLabel(ServisHp $servis)
    {
        return view('nota.label', compact('servis'));
    }
}

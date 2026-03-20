<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index()
    {
        return view('public.tracking');
    }

    public function cek(Request $request)
    {
        $request->validate([
            'nomor_tiket' => 'required|string',
        ]);

        $servis = ServisHp::with('riwayatStatus.user')
            ->where('nomor_tiket', strtoupper(trim($request->nomor_tiket)))
            ->first();

        if (!$servis) {
            return back()->withErrors(['nomor_tiket' => 'Nomor tiket tidak ditemukan.'])->withInput();
        }

        return view('public.tracking', compact('servis'));
    }
}

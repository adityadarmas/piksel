<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;
use Illuminate\Http\Request;

class TrackingController extends Controller
{
    public function index(Request $request)
    {
        $servis = null;
        // Support auto-fill dari query string ?tiket=SHP...
        if ($request->has('tiket')) {
            $servis = ServisHp::with('riwayatStatus.user')
                ->where('nomor_tiket', strtoupper(trim($request->tiket)))
                ->first();
        }
        return view('public.tracking', compact('servis'));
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

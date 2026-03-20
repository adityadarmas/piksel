<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LayananController extends Controller
{
    public function dashboard()
    {
        $data = ServisHp::with('userTeknisi')
            ->orderBy('created_at', 'desc')
            ->paginate(10);

        return view('layanan.dashboard', compact('data'));
    }

    public function create()
    {
        return view('layanan.create');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'   => 'required|string|max:100',
            'no_hp_pelanggan'  => 'required|string|max:20',
            'merk_hp'          => 'required|string|max:50',
            'model_hp'         => 'required|string|max:50',
            'warna_hp'         => 'nullable|string|max:30',
            'keluhan'          => 'required|string',
            'estimasi_biaya'   => 'nullable|numeric|min:0',
        ]);

        $validated['nomor_tiket']    = ServisHp::generateNomorTiket();
        $validated['user_layanan_id'] = Auth::id();
        $validated['status']         = 'diterima';
        $validated['tanggal_masuk']  = now();

        $servis = ServisHp::create($validated);

        // Catat riwayat awal
        RiwayatStatus::create([
            'servis_hp_id' => $servis->id,
            'status'       => 'diterima',
            'keterangan'   => 'HP diterima di counter layanan.',
            'user_id'      => Auth::id(),
        ]);

        return redirect()->route('layanan.dashboard')
            ->with('success', "HP berhasil didaftarkan! Nomor Tiket: {$servis->nomor_tiket}");
    }

    public function show(ServisHp $servis)
    {
        $servis->load('riwayatStatus.user', 'userLayanan', 'userTeknisi');
        return view('layanan.show', compact('servis'));
    }

    public function destroy(ServisHp $servis)
    {
        $servis->delete();
        return redirect()->route('layanan.dashboard')->with('success', 'Data berhasil dihapus.');
    }
}

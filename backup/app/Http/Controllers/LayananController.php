<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;
use App\Models\RiwayatStatus;
use App\Models\User;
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
        $teknisiList = User::where('role', 'teknisi')->get();
        return view('layanan.create', compact('teknisiList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'       => 'required|string|max:100',
            'no_hp_pelanggan'      => 'required|string|max:20',
            'alamat'               => 'nullable|string|max:255',
            'merk_hp'              => 'required|string|max:50',
            'model_hp'             => 'required|string|max:50',
            'imei_sn'              => 'nullable|string|max:50',
            'warna_hp'             => 'nullable|string|max:30',
            'keluhan'              => 'required|string',
            'riwayat_kerusakan_lain' => 'nullable|string|max:200',
            'kelengkapan_lain'     => 'nullable|string|max:200',
            'sandi_layar'          => 'nullable|string|max:50',
            'estimasi_biaya'       => 'nullable|numeric|min:0',
            'garansi'              => 'nullable|string|max:100',
            'catatan'              => 'nullable|string',
            'teknisi_ids'          => 'nullable|array',
            'teknisi_ids.*'        => 'exists:users,id',
            'kondisi_hp'           => 'nullable|array',
        ]);

        // Proses kelengkapan (checkbox array)
        $validated['kelengkapan']       = $request->input('kelengkapan', []);
        $validated['riwayat_kerusakan'] = $request->input('riwayat_kerusakan', []);
        $validated['kondisi_hp']        = $request->input('kondisi_hp', []);
        $validated['teknisi_ids']       = $request->input('teknisi_ids', []);

        $validated['nomor_tiket']     = ServisHp::generateNomorTiket();
        $validated['user_layanan_id'] = Auth::id();
        $validated['status']          = 'diterima';
        $validated['tanggal_masuk']   = now();

        // Set primary teknisi jika ada
        if (!empty($validated['teknisi_ids'])) {
            $validated['user_teknisi_id'] = $validated['teknisi_ids'][0];
        }

        $servis = ServisHp::create($validated);

        RiwayatStatus::create([
            'servis_hp_id' => $servis->id,
            'status'       => 'diterima',
            'keterangan'   => 'HP diterima di counter layanan.',
            'user_id'      => Auth::id(),
        ]);

        return redirect()->route('layanan.nota-order', $servis)->with('show_wa', true);
    }

    public function show(ServisHp $servis)
    {
        $servis->load('riwayatStatus.user', 'userLayanan', 'userTeknisi');
        return view('layanan.show', compact('servis'));
    }

    public function notaOrder(ServisHp $servis)
    {
        return view('layanan.nota-order', compact('servis'));
    }

    public function notaHarga(ServisHp $servis)
    {
        return view('layanan.nota-harga', compact('servis'));
    }

    public function batalOrder(Request $request, ServisHp $servis)
    {
        if ($servis->dibatalkan || $servis->status === 'selesai') {
            return back()->with('error', 'Order ini tidak dapat dibatalkan.');
        }
        $request->validate(['alasan_batal' => 'required|string|max:255']);
        $servis->update([
            'dibatalkan'    => true,
            'alasan_batal'  => $request->alasan_batal,
            'tanggal_batal' => now(),
        ]);
        RiwayatStatus::create([
            'servis_hp_id' => $servis->id,
            'status'       => 'diterima',
            'keterangan'   => 'ORDER DIBATALKAN. Alasan: ' . $request->alasan_batal,
            'user_id'      => Auth::id(),
        ]);
        return redirect()->route('layanan.dashboard')
            ->with('success', "Order #{$servis->nomor_tiket} berhasil dibatalkan.");
    }

    public function destroy(ServisHp $servis)
    {
        $servis->delete();
        return redirect()->route('layanan.dashboard')->with('success', 'Data berhasil dihapus.');
    }
}

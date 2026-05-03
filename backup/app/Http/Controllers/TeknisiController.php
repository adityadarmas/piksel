<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeknisiController extends Controller
{
    public function dashboard()
    {
        $data = ServisHp::with('userLayanan')
            ->where('dibatalkan', false)
            ->orderByRaw("FIELD(status, 'proses', 'diterima', 'selesai')")
            ->orderBy('created_at', 'asc')
            ->paginate(10);

        return view('teknisi.dashboard', compact('data'));
    }

    public function show(ServisHp $servis)
    {
        $servis->load('riwayatStatus.user', 'userLayanan', 'userTeknisi');
        return view('teknisi.show', compact('servis'));
    }

    public function updateStatus(Request $request, ServisHp $servis)
    {
        $validated = $request->validate([
            'status'          => 'required|in:diterima,proses,selesai,antri,proses_cek,proses_perbaikan,selesai_ambil,selesai_belum_ambil,cancel_ambil,cancel_belum_ambil',
            'keterangan'      => 'nullable|string|max:500',
            'catatan_teknisi' => 'nullable|string',
            'biaya_final'     => 'nullable|numeric|min:0',
        ]);

        $servis->status          = $validated['status'];
        $servis->user_teknisi_id = Auth::id();

        if (!empty($validated['catatan_teknisi'])) {
            $servis->catatan_teknisi = $validated['catatan_teknisi'];
        }
        if (!empty($validated['biaya_final'])) {
            $servis->biaya_final = $validated['biaya_final'];
        }
        if ($validated['status'] === 'selesai') {
            $servis->tanggal_selesai = now();
        }

        $servis->save();

        RiwayatStatus::create([
            'servis_hp_id' => $servis->id,
            'status'       => $validated['status'],
            'keterangan'   => $validated['keterangan'] ?? $this->defaultKeterangan($validated['status']),
            'user_id'      => Auth::id(),
        ]);

        // Jika selesai, redirect ke halaman nota harga
        if ($validated['status'] === 'selesai') {
            return redirect()->route('teknisi.nota-harga', $servis)
                ->with('show_wa', true);
        }

        return redirect()->route('teknisi.dashboard')
            ->with('success', "Status HP #{$servis->nomor_tiket} berhasil diperbarui.");
    }

    public function notaHarga(ServisHp $servis)
    {
        $servis->load('userLayanan', 'userTeknisi');
        return view('teknisi.nota-harga', compact('servis'));
    }

    private function defaultKeterangan(string $status): string
    {
        return match ($status) {
            'diterima' => 'HP diterima dan siap diperiksa.',
            'proses'   => 'HP sedang dalam proses perbaikan.',
            'selesai'  => 'Perbaikan selesai. HP siap diambil.',
            default    => '',
        };
    }
}

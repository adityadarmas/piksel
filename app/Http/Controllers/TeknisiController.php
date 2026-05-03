<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;
use App\Models\RiwayatStatus;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class TeknisiController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = ServisHp::with('userLayanan')
            ->where('dibatalkan', false);

        // Search
        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('nomor_tiket', 'like', "%{$cari}%")
                  ->orWhere('nama_pelanggan', 'like', "%{$cari}%")
                  ->orWhere('no_hp_pelanggan', 'like', "%{$cari}%")
                  ->orWhere('merk_hp', 'like', "%{$cari}%")
                  ->orWhere('model_hp', 'like', "%{$cari}%");
            });
        }

        // Filter waktu
        if ($request->filled('filter_waktu')) {
            match ($request->filter_waktu) {
                'hari_ini'   => $query->whereDate('tanggal_masuk', today()),
                'minggu_ini' => $query->whereBetween('tanggal_masuk', [
                                    now()->startOfWeek(), now()->endOfWeek()
                                ]),
                'bulan_ini'  => $query->whereMonth('tanggal_masuk', now()->month)
                                      ->whereYear('tanggal_masuk', now()->year),
                default      => null,
            };
        }

        // Hitung total per status dari seluruh data (sebelum filter status & paginasi)
        $statusCounts = (clone $query)
            ->selectRaw('status, count(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        // Filter status
        if ($request->filled('filter_status')) {
            $query->where('status', $request->filter_status);
        } else {
            // Default ordering by priority
            $query->orderByRaw("FIELD(status,'proses','proses_perbaikan','proses_cek','antri','diterima','selesai','selesai_belum_ambil','selesai_ambil','cancel_belum_ambil','cancel_ambil')");
        }

        $query->orderBy('created_at', 'asc');
        $data = $query->paginate(15)->withQueryString();
        return view('teknisi.dashboard', compact('data', 'statusCounts'));
    }

    public function show(ServisHp $servis)
    {
        $servis->load('riwayatStatus.user', 'userLayanan', 'userTeknisi');
        return view('teknisi.show', compact('servis'));
    }

    public function updateInfo(Request $request, ServisHp $servis)
    {
        $validated = $request->validate([
            'nama_pelanggan'   => 'required|string|max:255',
            'no_hp_pelanggan'  => 'required|string|max:20',
            'alamat'           => 'nullable|string|max:500',
            'merk_hp'          => 'required|string|max:100',
            'model_hp'         => 'required|string|max:100',
            'warna_hp'         => 'nullable|string|max:50',
            'imei_sn'          => 'nullable|string|max:100',
            'keluhan'          => 'required|string',
            'sandi_layar'      => 'nullable|string|max:50',
            'estimasi_biaya'   => 'nullable|numeric|min:0',
            'catatan'          => 'nullable|string',
        ]);

        $servis->fill($validated);
        $servis->save();

        return redirect()->back()->with('success', "Data servis #{$servis->nomor_tiket} berhasil diperbarui.");
    }

    public function updateStatus(Request $request, ServisHp $servis)
    {
        $validated = $request->validate([
            'status'          => 'required|in:diterima,antri,proses_cek,proses_perbaikan,proses,selesai,selesai_ambil,selesai_belum_ambil,cancel_ambil,cancel_belum_ambil',
            'keterangan'      => 'nullable|string|max:500',
            'catatan_teknisi' => 'nullable|string',
            'biaya_final'     => 'nullable|numeric|min:0',
            'garansi'         => 'nullable|string|max:100',
        ]);

        $servis->status          = $validated['status'];
        $servis->user_teknisi_id = Auth::id();

        if (!empty($validated['catatan_teknisi'])) {
            $servis->catatan_teknisi = $validated['catatan_teknisi'];
        }
        if (isset($validated['biaya_final']) && $validated['biaya_final'] !== null) {
            $servis->biaya_final = $validated['biaya_final'];
        }
        if (!empty($validated['garansi'])) {
            $servis->garansi = $validated['garansi'];
        }
        if (in_array($validated['status'], ['selesai', 'selesai_ambil', 'selesai_belum_ambil'])) {
            $servis->tanggal_selesai = $servis->tanggal_selesai ?? now();
        }

        $servis->save();

        RiwayatStatus::create([
            'servis_hp_id' => $servis->id,
            'status'       => $validated['status'],
            'keterangan'   => $validated['keterangan'] ?? '',
            'user_id'      => Auth::id(),
        ]);

        return redirect()->back()->with('success', "Status #{$servis->nomor_tiket} diperbarui.");
    }
}

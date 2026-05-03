<?php

namespace App\Http\Controllers;

use App\Models\ServisHp;
use App\Models\RiwayatStatus;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LayananController extends Controller
{
    public function dashboard(Request $request)
    {
        $query = ServisHp::with('userTeknisi');

        // Search: nomor tiket, nama, HP, no. HP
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
        }

        $query->orderBy('created_at', 'desc');
        $data = $query->paginate(10)->withQueryString();
        return view('layanan.dashboard', compact('data', 'statusCounts'));
    }

    public function create()
    {
        $teknisiList = User::where('role', 'teknisi')->get();
        return view('layanan.create', compact('teknisiList'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_pelanggan'         => 'required|string|max:100',
            'no_hp_pelanggan'        => 'required|string|max:20',
            'alamat'                 => 'nullable|string|max:255',
            'merk_hp'                => 'required|string|max:50',
            'model_hp'               => 'required|string|max:50',
            'imei_sn'                => 'nullable|string|max:50',
            'warna_hp'               => 'nullable|string|max:30',
            'keluhan'                => 'required|string',
            'riwayat_kerusakan_lain' => 'nullable|string|max:200',
            'kelengkapan_lain'       => 'nullable|string|max:200',
            'tipe_sandi'             => 'nullable|string|in:pin,password,pola',
            'sandi_layar'            => 'nullable|string|max:200',
            'estimasi_biaya'         => 'nullable|numeric|min:0',
            'garansi'                => 'nullable|string|max:100',
            'catatan'                => 'nullable|string',
            'teknisi_ids'            => 'nullable|array',
            'teknisi_ids.*'          => 'exists:users,id',
            'kondisi_hp'             => 'nullable|array',
        ]);

        $validated['kelengkapan']       = $request->input('kelengkapan', []);
        $validated['riwayat_kerusakan'] = $request->input('riwayat_kerusakan', []);
        $validated['kondisi_hp']        = $request->input('kondisi_hp', []);
        $validated['teknisi_ids']       = $request->input('teknisi_ids', []);
        $validated['nomor_tiket']       = ServisHp::generateNomorTiket();
        $validated['user_layanan_id']   = Auth::id();
        $validated['status']            = 'diterima';
        $validated['tanggal_masuk']     = now();

        // Gabungkan tipe_sandi ke dalam sandi_layar (tidak butuh kolom baru)
        $tipeSandi   = $request->input('tipe_sandi', '');
        $sandiNilai  = $request->input('sandi_layar', '');
        $tikeLabel   = match($tipeSandi) {
            'pin'      => 'PIN',
            'password' => 'Password',
            'pola'     => 'Pola',
            default    => '',
        };
        if ($tikeLabel && $sandiNilai) {
            $validated['sandi_layar'] = "[{$tikeLabel}] {$sandiNilai}";
        } elseif ($tikeLabel) {
            $validated['sandi_layar'] = "[{$tikeLabel}]";
        } else {
            $validated['sandi_layar'] = null;
        }
        unset($validated['tipe_sandi']);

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

        return redirect()->route('nota.show', $servis)->with('show_wa', true);
    }

    public function show(ServisHp $servis)
    {
        $servis->load('riwayatStatus.user', 'userLayanan', 'userTeknisi');
        return view('layanan.show', compact('servis'));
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
            'status'       => $servis->status,
            'keterangan'   => 'ORDER DIBATALKAN. Alasan: ' . $request->alasan_batal,
            'user_id'      => Auth::id(),
        ]);
        return redirect()->route('layanan.dashboard')
            ->with('success', "Order #{$servis->nomor_tiket} berhasil dibatalkan.");
    }

    public function destroy(ServisHp $servis)
    {
        $nomorTiket = $servis->nomor_tiket;
        $servis->riwayatStatus()->delete();
        $servis->delete();
        return redirect()->route('layanan.dashboard')
            ->with('success', "Data #{$nomorTiket} berhasil dihapus permanen.");
    }
}
